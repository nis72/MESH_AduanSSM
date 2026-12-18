<?php

namespace App\Http\Controllers;

use App\Models\SsmServiceDesk\Activity;
use App\Models\SsmServiceDesk\Attachment;
use App\Models\SsmServiceDesk\Comment;
use App\Models\SsmServiceDesk\Holiday;
use App\Models\SsmServiceDesk\Member;
use App\Models\SsmServiceDesk\Setting;
use App\Models\SsmServiceDesk\Template;
use App\Models\SsmServiceDesk\Ticket;
use App\Mail\SsmServiceDeskMail;
use Illuminate\Support\Facades\Mail;
use App\Support\SsmRequest\SsmRequestCatalog;
use App\Support\SsmServiceDesk\MeshLists;
use App\Support\SsmServiceDesk\Notifier;
use App\Support\SsmServiceDesk\TicketIntake;
use App\Support\SsmServiceDesk\TporCalendar;
use App\Support\SsmServiceDesk\WhatsApp;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * SSM Service Desk backend: JSON for resources/views/ssm-service-desk/index.blade.php.
 * Spec: "SSM Request UI Copy" (Figma), sections 1–5. Routes: routes/web.php, "SSM Service Desk API".
 *
 * Who may do what (spec section 5):
 *   Admin  (ROLE_SUPERADMIN, or a member with role "admin"): everything, including assigning and Settings.
 *   Member (an active ssm_desk_members row): view tickets, change the status of tickets assigned to them (priority is admin only),
 *          comment, resolve.
 *
 * Request types, subcategories and their "03 Request details" fields come from SsmRequestCatalog, so the form and
 * this validation stay in step. A field's key is its label in snake_case, e.g. "Approver IC number" → approver_ic_number.
 *
 * Not built yet: sending the notification emails (templates are stored), Export report, the .xlsx template download.
 */
class SsmServiceDeskController extends Controller
{
    public function __construct()
    {
        // "View as" (Super Admin): while the page is shown as someone else it sends X-SSM-View-As, and nothing is saved
        $this->middleware(function ($request, $next) {
            abort_if($request->hasHeader('X-SSM-View-As') && !$request->isMethodSafe(), 403,
                'You are viewing the page as someone else, so nothing is saved.');

            return $next($request);
        });
    }

    /* ------------------------------------------------------------------ catalog */

    /** Everything the New ticket form needs: types, subcategories, fields, channels, units, statuses. */
    public function catalog()
    {
        return response()->json([
            'types' => TicketIntake::catalogWithKeys(),
            'channels' => SsmRequestCatalog::channels(),
            'positions' => MeshLists::positions(),
            'departments' => MeshLists::departments(),
            'statuses' => Ticket::STATUSES,
            'priorities' => Ticket::PRIORITIES,
        ]);
    }

    /* ------------------------------------------------------------------ tickets */

    /**
     * All Tickets. Query: q, status, priority, type, assignee[] (member ids, "me", "unassigned"),
     * show_resolved (0/1, default 0), sort (newest | deadline | priority | received), from, to (Y-m-d).
     */
    public function index(Request $request)
    {
        $query = Ticket::query()->with('assignee:id,name');

        if (!$request->boolean('show_resolved')) {
            $query->where('status', '!=', 'Resolved');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->input('priority'));
        }
        if ($request->filled('type')) {
            $query->where('request_type', $request->input('type'));
        }
        if ($request->filled('from')) {
            $query->whereDate('received_at', '>=', $request->input('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('received_at', '<=', $request->input('to'));
        }
        $this->applyAssigneeFilter($query, (array) $request->input('assignee', []));

        if ($request->filled('q')) {
            // Typed % and _ match literally: [%] and [_] on SQL Server, \% and \_ on MySQL
            $raw = (string) $request->input('q');
            $q = '%' . (DB::getDriverName() === 'sqlsrv'
                ? str_replace(['[', '%', '_'], ['[[]', '[%]', '[_]'], $raw)
                : str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $raw)) . '%';
            $query->where(function ($w) use ($q) {
                $w->where('ticket_no', 'like', $q)
                    ->orWhere('requester_name', 'like', $q)
                    ->orWhere('requester_unit', 'like', $q)
                    ->orWhere('request_type', 'like', $q)
                    ->orWhere('channel', 'like', $q)
                    ->orWhereHas('assignee', function ($m) use ($q) { $m->where('name', 'like', $q); });
            });
        }

        switch ($request->input('sort')) {
            case 'deadline':
                $query->orderBy('tpor_deadline')->orderBy('id');
                break;
            case 'priority':
                // CASE works on SQL Server and MySQL alike (FIELD() is MySQL only)
                $query->orderByRaw("CASE priority WHEN 'Urgent' THEN 0 WHEN 'High' THEN 1 WHEN 'Normal' THEN 2 ELSE 3 END")->orderByDesc('id');
                break;
            case 'received':
                $query->orderBy('received_at')->orderBy('id');
                break;
            default:
                $query->orderByDesc('id');
        }

        $calendar = TporCalendar::fromSettings();
        $tickets = $query->get()->map(function (Ticket $t) use ($calendar) { return $this->present($t, $calendar); });

        return response()->json(['tickets' => $tickets, 'count' => $tickets->count()]);
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['assignee:id,name', 'attachments', 'comments', 'activity']);

        return response()->json($this->present($ticket, TporCalendar::fromSettings(), true));
    }

    /** Officers logging a request (e.g. one received by phone or WhatsApp). Same rules as the public form; may set priority. */
    public function store(Request $request)
    {
        $ticket = TicketIntake::create($request, true);

        return response()->json($this->present($ticket->fresh(['assignee', 'attachments', 'comments', 'activity']), TporCalendar::fromSettings(), true), 201);
    }

    /** Change status, priority, assignee or resolution notes. Body: any of those four keys. */
    public function update(Request $request, Ticket $ticket)
    {
        $data = $request->validate([
            'status' => ['sometimes', Rule::in(Ticket::STATUSES)],
            'priority' => ['sometimes', Rule::in(Ticket::PRIORITIES)],
            'assigned_member_id' => ['sometimes', 'nullable', Rule::exists('ssm_desk_members', 'id')->where('is_active', true)],
            'resolution_notes' => 'sometimes|nullable|string|max:5000',
        ]);

        $admin = $this->isAdmin();
        $me = $this->currentMember();
        $mine = $me && (int) $ticket->assigned_member_id === (int) $me->id;

        if (array_key_exists('assigned_member_id', $data) && !$admin) {
            abort(403, 'Only administrators can assign tickets.');
        }
        if (array_key_exists('priority', $data) && !$admin && $data['priority'] !== $ticket->priority) {
            abort(403, 'Only administrators can change the priority.');
        }
        if (!$admin && !$mine) {
            abort(403, 'You can only update tickets assigned to you.');
        }

        $notes = array_key_exists('resolution_notes', $data) ? $data['resolution_notes'] : $ticket->resolution_notes;
        if (($data['status'] ?? null) === 'Resolved' && $ticket->status !== 'Resolved' && !trim((string) $notes)) {
            throw ValidationException::withMessages(['resolution_notes' => 'Record the action taken before resolving this ticket.']);
        }

        $statusBefore = $ticket->status;
        DB::transaction(function () use ($ticket, $data) {
            if (array_key_exists('assigned_member_id', $data) && $data['assigned_member_id'] != $ticket->assigned_member_id) {
                $to = $data['assigned_member_id'] ? Member::find($data['assigned_member_id']) : null;
                $ticket->assigned_member_id = $to->id ?? null;
                $this->log($ticket, 'Ticket assigned', $to ? $this->actorName() . ' assigned this ticket to ' . $to->name . '.' : $this->actorName() . ' unassigned this ticket.',
                    ['to' => $to->name ?? null]);
            }
            if (isset($data['priority']) && $data['priority'] !== $ticket->priority) {
                $this->log($ticket, 'Priority updated', $this->actorName() . ' changed ' . $ticket->priority . ' → ' . $data['priority'] . '.',
                    ['from' => $ticket->priority, 'to' => $data['priority']]);
                $ticket->priority = $data['priority'];
            }
            if (array_key_exists('resolution_notes', $data)) {
                $ticket->resolution_notes = $data['resolution_notes'];
            }
            if (isset($data['status']) && $data['status'] !== $ticket->status) {
                $from = $ticket->status;
                $ticket->status = $data['status'];
                // "Resolution records the time and notifies the requester." Reopening clears it.
                $ticket->resolved_at = $data['status'] === 'Resolved' ? now() : null;
                $this->log($ticket, $data['status'] === 'Resolved' ? 'Ticket resolved' : 'Status updated',
                    $this->actorName() . ' changed ' . $from . ' → ' . $data['status'] . '.', ['from' => $from, 'to' => $data['status']]);
            }
            $ticket->save();
        });

        // Status emails to the requester (In Progress, Escalated, Resolved), after the change is saved
        if (isset($data['status']) && $data['status'] !== $statusBefore) {
            Notifier::statusChanged($ticket, $data['status']);
        }

        return response()->json($this->present($ticket->fresh(['assignee', 'attachments', 'comments', 'activity']), TporCalendar::fromSettings(), true));
    }

    public function comment(Request $request, Ticket $ticket)
    {
        $data = $request->validate(['body' => 'required|string|max:5000']);

        $comment = DB::transaction(function () use ($ticket, $data) {
            $comment = Comment::create([
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id(),
                'author_name' => $this->actorName(),
                'body' => $data['body'],
            ]);
            $this->log($ticket, 'Internal comment added', Str::limit($data['body'], 200));

            return $comment;
        });

        return response()->json($comment, 201);
    }

    public function attach(Request $request, Ticket $ticket)
    {
        $request->validate(['files' => 'required|array|min:1|max:10', 'files.*' => TicketIntake::FILE_RULE]);

        $saved = DB::transaction(function () use ($request, $ticket) {
            $saved = [];
            foreach ($request->file('files') as $file) {
                $saved[] = TicketIntake::saveAttachment($ticket, $file, 'supporting');
            }
            $this->log($ticket, 'Document uploaded', $this->actorName() . ' uploaded ' . implode(', ', array_column($saved, 'original_name')) . '.');

            return $saved;
        });

        return response()->json($saved, 201);
    }

    public function download(Ticket $ticket, Attachment $attachment)
    {
        abort_unless((int) $attachment->ticket_id === (int) $ticket->id, 404);
        abort_unless(Storage::disk('local')->exists($attachment->path), 404);

        return Storage::disk('local')->download($attachment->path, $attachment->original_name);
    }

    /* ------------------------------------------------------------------ overview */

    /** SSM Overview. Query: from, to (Y-m-d), type, assignee, status. */
    public function overview(Request $request)
    {
        $query = Ticket::query()->with('assignee:id,name');
        if ($request->filled('from')) {
            $query->whereDate('received_at', '>=', $request->input('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('received_at', '<=', $request->input('to'));
        }
        if ($request->filled('type')) {
            $query->where('request_type', $request->input('type'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        $this->applyAssigneeFilter($query, (array) $request->input('assignee', []));

        $calendar = TporCalendar::fromSettings();
        $rows = $query->get()->map(function (Ticket $t) use ($calendar) {
            return ['t' => $t, 'tpor' => $calendar->evaluate($t)];
        });

        $resolved = $rows->filter(function ($r) { return $r['t']->status === 'Resolved'; });
        $active = $rows->filter(function ($r) { return $r['t']->isActive(); });
        $within = $resolved->filter(function ($r) { return $r['tpor']['tpor_status'] === 'Within TPOR'; })->count();
        $count = function ($set, $fn) { return $set->filter($fn)->count(); };

        $types = SsmRequestCatalog::types();
        $byType = [];
        foreach ($types as $key => $type) {
            $set = $rows->filter(function ($r) use ($key) { return $r['t']->request_type === $key; });
            $byType[] = ['type' => $key, 'label' => $type['label'], 'total' => $set->count()]
                + array_combine(
                    array_map(function ($s) { return Str::snake(Str::lower($s)); }, Ticket::STATUSES),
                    array_map(function ($s) use ($set) { return $set->filter(function ($r) use ($s) { return $r['t']->status === $s; })->count(); }, Ticket::STATUSES)
                );
        }

        // Team workload: active tickets per officer (spec: Active = Open + In Progress + Escalated)
        $workload = Member::query()->where('is_active', true)->orderBy('name')->get()->map(function (Member $m) use ($active, $resolved) {
            $mine = $active->filter(function ($r) use ($m) { return (int) $r['t']->assigned_member_id === (int) $m->id; });
            $done = $resolved->filter(function ($r) use ($m) { return (int) $r['t']->assigned_member_id === (int) $m->id; });

            return [
                'member_id' => $m->id,
                'name' => $m->name,
                'role' => $m->role,
                'active' => $mine->count(),
                'high' => $mine->filter(function ($r) { return $r['t']->priority === 'High'; })->count(),
                'urgent' => $mine->filter(function ($r) { return $r['t']->priority === 'Urgent'; })->count(),
                'overdue' => $mine->filter(function ($r) { return $r['tpor']['tpor_status'] === 'Overdue'; })->count(),
                'resolved' => $done->count(),
                'avg_days' => $done->count() ? round($done->avg(function ($r) { return $r['tpor']['days']; }), 1) : null,
                'within_pct' => $done->count() ? round($done->filter(function ($r) { return $r['tpor']['tpor_status'] === 'Within TPOR'; })->count() / $done->count() * 100, 1) : null,
            ];
        })->values();
        $unassigned = $active->filter(function ($r) { return !$r['t']->assigned_member_id; });

        // Monthly trends: received and resolved per month of the year of the "to" date (default this year)
        $year = $request->filled('to') ? Carbon::parse($request->input('to'))->year : now()->year;
        $months = [];
        for ($m = 1; $m <= 12; $m++) {
            $months[] = [
                'month' => $m,
                'received' => Ticket::query()->whereYear('received_at', $year)->whereMonth('received_at', $m)->count(),
                'resolved' => Ticket::query()->whereYear('resolved_at', $year)->whereMonth('resolved_at', $m)->count(),
            ];
        }

        return response()->json([
            'kpi' => [
                'total' => $rows->count(),
                'open' => $count($rows, function ($r) { return $r['t']->status === 'Open'; }),
                'in_progress' => $count($rows, function ($r) { return $r['t']->status === 'In Progress'; }),
                'escalated' => $count($rows, function ($r) { return $r['t']->status === 'Escalated'; }),
                'resolved' => $resolved->count(),
                'within_tpor' => $within,
                'within_tpor_pct' => $resolved->count() ? round($within / $resolved->count() * 100, 1) : 0,
                'avg_turnaround' => $resolved->count() ? round($resolved->avg(function ($r) { return $r['tpor']['days']; }), 1) : 0,
            ],
            'attention' => [
                'high' => $count($active, function ($r) { return $r['t']->priority === 'High'; }),
                'urgent' => $count($active, function ($r) { return $r['t']->priority === 'Urgent'; }),
                'overdue' => $count($active, function ($r) { return $r['tpor']['tpor_status'] === 'Overdue'; }),
            ],
            'by_type' => $byType,
            'by_channel' => $rows->groupBy(function ($r) { return $r['t']->channel; })->map->count(),
            'workload' => $workload,
            'unassigned' => $unassigned->count(),
            'monthly' => ['year' => $year, 'months' => $months],
        ]);
    }

    /* ------------------------------------------------------------------ settings */

    public function settings()
    {
        $setting = Setting::current();

        return response()->json([
            'is_admin' => $this->isAdmin(),
            'me' => $this->currentMember(),
            // "View as" a member (the page only changes what it shows): Super Admins only
            'can_view_as' => $this->isSuperAdmin(),
            'tpor_duration' => $setting->tpor_duration,
            'working_days' => $setting->working_days,
            'holidays' => Holiday::query()->orderBy('date')->get(['id', 'date', 'name']),
            'members' => Member::query()->orderByDesc('role')->orderBy('name')->get(),
            'templates' => Template::query()->orderBy('id')->get(),
            // WhatsApp through MNS: the admin switch, and whether this server can really send
            'whatsapp' => [
                'enabled' => (bool) ($setting->whatsapp_enabled ?? true),
                'configured' => WhatsApp::configured(),
                'live' => WhatsApp::live(),
            ],
        ]);
    }

    /**
     * Admin only. Body: tpor_duration, working_days[] (0 Sun ... 6 Sat), holidays[] {date, name} (replaces the list).
     * A change applies to tickets received from now on; existing tickets keep the deadline they were given.
     */
    public function updateSettings(Request $request)
    {
        $this->requireAdmin();

        // Any of: the TPOR settings (duration and working days together), holidays, the WhatsApp switch
        $data = $request->validate([
            'tpor_duration' => 'required_with:working_days|integer|min:1|max:60',
            'working_days' => 'required_with:tpor_duration|array|min:1|max:7',
            'working_days.*' => 'integer|between:0,6|distinct',
            'holidays' => 'sometimes|array',
            'holidays.*.date' => 'required|date|distinct',
            'holidays.*.name' => 'required|string|max:150',
            'whatsapp_enabled' => 'sometimes|boolean',
        ], [], ['tpor_duration' => 'TPOR duration']);

        DB::transaction(function () use ($data) {
            $setting = Setting::current();
            $changes = ['updated_by' => Auth::id()];
            if (isset($data['tpor_duration'])) {
                $changes['tpor_duration'] = $data['tpor_duration'];
                $changes['working_days'] = array_values(array_map('intval', $data['working_days']));
            }
            if (array_key_exists('whatsapp_enabled', $data)) {
                $changes['whatsapp_enabled'] = (bool) $data['whatsapp_enabled'];
            }
            $setting->update($changes);
            if (array_key_exists('holidays', $data)) {
                Holiday::query()->delete();
                foreach ($data['holidays'] as $h) {
                    Holiday::create(['date' => Carbon::parse($h['date'])->toDateString(), 'name' => $h['name']]);
                }
            }
        });

        return $this->settings();
    }

    /**
     * Admin only. Settings > Members & roles, "Add member": find MESH accounts by name or email (at least 2 characters).
     * Up to 10, with whether each is already a member.
     */
    public function accounts(Request $request)
    {
        $this->requireAdmin();
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json(['accounts' => []]);
        }
        // SQL Server LIKE: [ % _ typed by the user are matched as themselves
        $safe = str_replace(['[', '%', '_'], ['[[]', '[%]', '[_]'], $q);
        $users = \App\User::query()
            ->where(function ($w) use ($safe) { $w->where('name', 'like', '%'.$safe.'%')->orWhere('email', 'like', '%'.$safe.'%'); })
            ->orderByRaw('CASE WHEN name LIKE ? THEN 0 ELSE 1 END', [$safe.'%'])   // names that start with it first
            ->orderBy('name')->limit(10)->get(['id', 'name', 'email']);
        $members = Member::query()->whereIn('user_id', $users->pluck('id'))->pluck('user_id')->all();

        return response()->json(['accounts' => $users->map(function ($u) use ($members) {
            return ['id' => $u->id, 'name' => $u->name, 'email' => $u->email, 'is_member' => in_array($u->id, $members)];
        })->values()]);
    }

    /**
     * Admin only. Body: user_id (a MESH account, from accounts() above) and role. The member's name and email are
     * taken from that account. Without user_id, name and email are used as given (older members were added that way).
     */
    public function storeMember(Request $request)
    {
        $this->requireAdmin();

        $data = $request->validate([
            'name' => 'required_without:user_id|nullable|string|max:150',
            'email' => 'nullable|email|max:150',
            'role' => 'required|in:admin,member',
            'user_id' => 'nullable|integer|exists:users,id|unique:ssm_desk_members,user_id',
        ], [
            'user_id.unique' => 'This person is already a member.',
            'user_id.exists' => 'That MESH account was not found.',
        ]);

        if (!empty($data['user_id'])) {
            $user = \App\User::query()->find($data['user_id'], ['id', 'name', 'email']);
            $data['name'] = Str::limit((string) $user->name, 150, '');
            $data['email'] = $user->email;
        }

        // Link the member to their MESH account by email, so "Me" and the member permissions work for them
        if (empty($data['user_id']) && !empty($data['email'])) {
            $userId = \App\User::query()->where('email', $data['email'])->value('id');
            if ($userId && !Member::query()->where('user_id', $userId)->exists()) {
                $data['user_id'] = $userId;
            }
        }

        return response()->json(Member::create($data + ['is_active' => true]), 201);
    }

    /** Admin only. Body: any of name, email, role, is_active. */
    public function updateMember(Request $request, Member $member)
    {
        $this->requireAdmin();

        $data = $request->validate([
            'name' => 'sometimes|string|max:150',
            'email' => 'sometimes|nullable|email|max:150',
            'role' => 'sometimes|in:admin,member',
            'is_active' => 'sometimes|boolean',
        ]);
        $member->update($data);

        return response()->json($member);
    }

    /** Admin only. Body: any of subject, body, is_active. */
    public function updateTemplate(Request $request, Template $template)
    {
        $this->requireAdmin();

        $template->update($request->validate([
            'subject' => 'sometimes|string|max:255',
            'body' => 'sometimes|string|max:10000',
            'is_active' => 'sometimes|boolean',
        ]));

        return response()->json($template);
    }

    /**
     * Admin only. "Send me a test" in Settings > Templates: emails the subject and message being edited (not yet saved)
     * to the signed-in person, filled in from the ticket picked for the preview (or the newest ticket), marked [TEST].
     * Body: subject, body, ticket_id (optional).
     */
    public function testTemplate(Request $request, Template $template)
    {
        $this->requireAdmin();
        $data = $request->validate([
            'subject' => 'required|string|max:255',
            'body' => 'required|string|max:10000',
            'ticket_id' => 'nullable|integer',
        ]);
        $to = optional(Auth::user())->email;
        if (!$to) {
            throw ValidationException::withMessages(['subject' => 'Your MESH account has no email address to send the test to.']);
        }

        $ticket = (!empty($data['ticket_id']) ? Ticket::find($data['ticket_id']) : null) ?: Ticket::query()->latest('id')->first();
        $vars = $ticket ? Notifier::placeholders($ticket) : [
            '{{ticket_id}}' => 'SSM-0000', '{{requester_name}}' => 'Sample Requester', '{{request_type}}' => 'Password / Email',
            '{{received_date}}' => now()->format('j F Y, g:i A'), '{{tpor_deadline}}' => now()->addDays(3)->format('j F Y'),
        ];
        // The status the message is sent with
        $statusByEvent = ['received' => 'Open', 'in_progress' => 'In Progress', 'escalated' => 'Escalated', 'resolved' => 'Resolved'];
        $vars['{{status}}'] = $statusByEvent[$template->event] ?? 'Open';
        $no = $vars['{{ticket_id}}'];

        Mail::to($to)->send(new SsmServiceDeskMail('[TEST] ' . strtr($data['subject'], $vars), strtr($data['body'], $vars), $no,
            route('ssm-service-desk.form') . '?check=' . rawurlencode($no), 'CHECK REQUEST STATUS', $vars['{{requester_name}}']));

        return response()->json(['sent_to' => $to]);
    }

    /* ------------------------------------------------------------------ helpers */

    /** The ticket as the pages use it, with its TPOR figures. */
    private function present(Ticket $t, TporCalendar $calendar, bool $full = false): array
    {
        $types = SsmRequestCatalog::types();
        $type = $types[$t->request_type] ?? null;

        $row = [
            'id' => $t->id,
            'ticket_no' => $t->ticket_no,
            'request_type' => $t->request_type,
            'request_type_label' => $type['label'] ?? $t->request_type,
            'subcategory' => $t->subcategory,
            'subcategory_label' => $type['subcategories'][$t->subcategory]['label'] ?? null,
            'audience' => $t->audience,
            'requester_name' => $t->requester_name,
            'requester_unit' => $t->requester_unit,
            'channel' => $t->channel,
            'priority' => $t->priority,
            'status' => $t->status,
            'assignee' => $t->assignee ? ['id' => $t->assignee->id, 'name' => $t->assignee->name] : null,
            'received_at' => optional($t->received_at)->toIso8601String(),
            'resolved_at' => optional($t->resolved_at)->toIso8601String(),
        ] + $calendar->evaluate($t);

        if ($full) {
            $row += [
                'requester_ic' => $t->requester_ic,
                'requester_position' => $t->requester_position,
                'requester_email' => $t->requester_email,
                'requester_phone' => $t->requester_phone,
                'details' => $t->details,
                'resolution_notes' => $t->resolution_notes,
                'tpor_duration' => $t->tpor_duration,
                'attachments' => $t->attachments,
                'comments' => $t->comments,
                'activity' => $t->activity,
            ];
        }

        return $row;
    }

    /** "assignee" filter values: member ids, "me" and "unassigned". Empty means everyone. */
    private function applyAssigneeFilter($query, array $values): void
    {
        $values = array_filter($values, function ($v) { return $v !== '' && $v !== null; });
        if (!$values) {
            return;
        }

        $ids = [];
        $unassigned = false;
        foreach ($values as $v) {
            if ($v === 'unassigned') {
                $unassigned = true;
            } elseif ($v === 'me') {
                $ids[] = optional($this->currentMember())->id ?? 0;
            } else {
                $ids[] = (int) $v;
            }
        }

        $query->where(function ($w) use ($ids, $unassigned) {
            if ($ids) {
                $w->whereIn('assigned_member_id', $ids);
            }
            if ($unassigned) {
                $w->orWhereNull('assigned_member_id');
            }
        });
    }

    private function log(Ticket $ticket, string $event, ?string $description = null, ?array $meta = null): void
    {
        Activity::create([
            'ticket_id' => $ticket->id,
            'event' => $event,
            'description' => $description ? Str::limit($description, 1000, '') : null,
            'user_id' => Auth::id(),
            'actor_name' => $this->actorName(),
            'meta' => $meta,
        ]);
    }

    private function currentMember(): ?Member
    {
        static $cache = [];
        $id = Auth::id();
        if (!$id) {
            return null;
        }
        if (!array_key_exists($id, $cache)) {
            $cache[$id] = Member::query()->where('user_id', $id)->where('is_active', true)->first();
        }

        return $cache[$id];
    }

    private function isSuperAdmin(): bool
    {
        $user = Auth::user();

        return $user && method_exists($user, 'hasRole') && $user->hasRole('ROLE_SUPERADMIN');
    }

    private function isAdmin(): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return (bool) optional($this->currentMember())->isAdmin();
    }

    private function requireAdmin(): void
    {
        abort_unless($this->isAdmin(), 403, 'Only administrators can change these settings.');
    }

    private function actorName(): string
    {
        $member = $this->currentMember();
        if ($member) {
            return $member->name;
        }
        $user = Auth::user();

        return $user->name ?? 'System';
    }
}
