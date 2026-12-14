<?php

namespace App\Support\SsmServiceDesk;

use App\Models\SsmServiceDesk\Activity;
use App\Models\SsmServiceDesk\Attachment;
use App\Models\SsmServiceDesk\Ticket;
use App\Support\SsmRequest\SsmRequestCatalog;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Validates an SSM Request Form submission and creates the ticket. Used by the public form
 * (SsmServiceDeskFormController) and the officers' API (SsmServiceDeskController@store), so both apply the same rules.
 *
 * Input: request_type, subcategory, audience (myself | team, Performance Appraisal only), requester_* fields, channel,
 * priority (officers only), details[<field key>], files[].
 * Request types, subcategories and their fields come from SsmRequestCatalog; a field's key is its label in
 * snake_case ("Approver IC number" → approver_ic_number).
 */
class TicketIntake
{
    public const FILE_RULE = 'file|max:10240|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx';

    /** Brunei IC: two digits, optional dash, six digits (01-234567 or 01234567). */
    public const IC_RULE = 'regex:/^\d{2}-?\d{6}$/';

    public static function create(Request $request, bool $allowPriority = false): Ticket
    {
        $catalog = SsmRequestCatalog::types();

        $base = $request->validate([
            'request_type' => ['required', Rule::in(array_keys($catalog))],
            'subcategory' => 'required|string',
            'audience' => 'nullable|in:myself,team',
            'requester_name' => 'required|string|max:150',
            'requester_ic' => ['required', 'string', 'max:20', self::IC_RULE],
            // Chosen from the MESH lists (see MeshLists), like a MESH account
            'requester_position' => ['required', 'string', 'max:150', Rule::in(MeshLists::positions())],
            'requester_unit' => ['required', 'string', 'max:200', Rule::in(MeshLists::departments())],
            'requester_email' => 'required|email|max:150',
            'requester_phone' => 'required|string|max:30',
            'channel' => ['required', Rule::in(SsmRequestCatalog::channels())],
            'priority' => ['nullable', Rule::in(Ticket::PRIORITIES)],
            'details' => 'nullable|array',
            'files' => 'nullable|array|max:10',
            'files.*' => self::FILE_RULE,
        ], [
            'requester_ic.regex' => 'Enter the IC number as XX-XXXXXX.',
            'requester_position.in' => 'Select a position from the list.',
            'requester_unit.in' => 'Select a department / unit / school from the list.',
        ], self::attributeNames());

        $sub = $catalog[$base['request_type']]['subcategories'][$base['subcategory']] ?? null;
        if (!$sub) {
            throw ValidationException::withMessages(['subcategory' => 'Select a subcategory of the selected request type.']);
        }
        if (isset($sub['outside_scope'])) {
            throw ValidationException::withMessages([
                'subcategory' => 'This request is outside our service scope. Please contact ' . $sub['outside_scope']['unit'] . '.',
            ]);
        }

        // Performance Appraisal: "Who is this request for?" picks the field set
        $audience = null;
        if (isset($sub['audience'])) {
            $audience = $base['audience'] ?? null;
            if (!isset($sub['audience'][$audience])) {
                throw ValidationException::withMessages(['audience' => 'Select who this request is for.']);
            }
            $set = $sub['audience'][$audience];
        } else {
            $set = $sub;
        }

        $fields = self::withKeys($set['fields'] ?? []);
        $upload = $set['upload'] ?? null;

        $rules = [];
        $names = [];
        foreach ($fields as $f) {
            $rules['details.' . $f['key']] = array_merge(
                [($f['required'] ?? true) ? 'required' : 'nullable'],
                ($f['type'] ?? 'text') === 'date' ? ['date'] : ['string', 'max:2000']
            );
            $names['details.' . $f['key']] = $f['label'];
        }
        if ($upload && !empty($upload['required'])) {
            $rules['files'] = 'required|array|min:1|max:10';
        }
        if ($upload && !empty($upload['excel'])) {
            $rules['files.*'] = 'file|max:10240|mimes:xls,xlsx';
        }
        $names['files'] = $upload['label'] ?? 'supporting documents';
        $names['files.*'] = $upload['label'] ?? 'supporting documents';
        $request->validate($rules, [], $names);

        $details = array_map(function ($f) use ($request) {
            return ['key' => $f['key'], 'label' => $f['label'], 'value' => $request->input('details.' . $f['key'])];
        }, $fields);

        $calendar = TporCalendar::fromSettings();
        $received = now();
        $userId = Auth::id();
        $kind = !empty($upload['excel']) ? 'excel' : 'supporting';

        $ticket = DB::transaction(function () use ($base, $audience, $details, $calendar, $received, $userId, $request, $kind, $allowPriority) {
            $ticket = Ticket::create([
                'request_type' => $base['request_type'],
                'subcategory' => $base['subcategory'],
                'audience' => $audience,
                'requester_name' => $base['requester_name'],
                'requester_ic' => $base['requester_ic'],
                'requester_position' => $base['requester_position'],
                'requester_unit' => $base['requester_unit'],
                'requester_email' => $base['requester_email'],
                'requester_phone' => $base['requester_phone'],
                'channel' => $base['channel'],
                'details' => $details,
                'priority' => $allowPriority ? ($base['priority'] ?? 'Normal') : 'Normal',
                'status' => 'Open',
                'received_at' => $received,
                'tpor_duration' => $calendar->duration(),
                'tpor_deadline' => $calendar->deadline($received),
                'created_by' => $userId,
            ]);
            $ticket->ticket_no = 'SSM-' . (1000 + $ticket->id);
            $ticket->save();

            foreach ($request->file('files', []) as $file) {
                self::saveAttachment($ticket, $file, $kind);
            }

            Activity::create([
                'ticket_id' => $ticket->id,
                'event' => 'Ticket received',
                'description' => $base['channel'] === 'Submitted via this form'
                    ? $base['requester_name'] . ' submitted a request through the online form.'
                    : $base['requester_name'] . "'s request was received by " . Str::lower($base['channel']) . '.',
                'user_id' => $userId,
                'actor_name' => $base['requester_name'],
            ]);

            return $ticket;
        });

        // After the commit, so an email is only sent for a ticket that was saved: the Ticket ID to the requester,
        // and a heads-up to the SSM team. A mail failure is recorded on the ticket and does not undo it.
        Notifier::ticketReceived($ticket);

        return $ticket;
    }

    public static function saveAttachment(Ticket $ticket, UploadedFile $file, string $kind): Attachment
    {
        $path = $file->store('ssm-service-desk/' . $ticket->id, 'local');

        return Attachment::create([
            'ticket_id' => $ticket->id,
            'kind' => $kind,
            'original_name' => Str::limit($file->getClientOriginalName(), 250, ''),
            'path' => $path,
            'mime' => $file->getClientMimeType(),
            'size' => $file->getSize(),
            'uploaded_by' => Auth::id(),
        ]);
    }

    /** Adds a "key" (label in snake_case) to each catalog field. */
    public static function withKeys(array $fields): array
    {
        return array_map(function ($f) {
            return $f + ['key' => Str::slug($f['label'], '_')];
        }, $fields);
    }

    /** The catalog with field keys added, for building the form. */
    public static function catalogWithKeys(): array
    {
        $types = [];
        foreach (SsmRequestCatalog::types() as $typeKey => $type) {
            foreach ($type['subcategories'] as $subKey => $sub) {
                if (isset($sub['fields'])) {
                    $sub['fields'] = self::withKeys($sub['fields']);
                }
                foreach ($sub['audience'] ?? [] as $who => $set) {
                    $sub['audience'][$who]['fields'] = self::withKeys($set['fields']);
                }
                $type['subcategories'][$subKey] = $sub;
            }
            $types[$typeKey] = $type;
        }

        return $types;
    }

    private static function attributeNames(): array
    {
        return [
            'request_type' => 'request type',
            'requester_name' => 'full name',
            'requester_ic' => 'IC number',
            'requester_position' => 'position / designation',
            'requester_unit' => 'department / unit / school',
            'requester_email' => 'government email',
            'requester_phone' => 'contact number',
            'channel' => 'communication channel',
        ];
    }
}
