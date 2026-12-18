{{-- =============== NISAH =============== --}}
{{-- Header bell: announcements dropdown. Included by layouts/app-all.blade.php on EVERY page (Sept 2026). --}}
{{-- Needs $meshBellAnnouncements (set in the layout just before this include). --}}
{{-- The popups these items open, and the script that drives this dropdown, are in inc/announcement-bell-modals.blade.php --}}
{{-- (they have to sit at <body> level, outside the fixed header, or the popup ends up behind its own dark backdrop). --}}
{{-- =============================================== --}}
@php
  $meshBellBadges = [
    'info'        => ['class' => 'mesh-badge-info',        'label' => 'Information'],
    'maintenance' => ['class' => 'mesh-badge-maintenance', 'label' => 'Maintenance'],
    'update'      => ['class' => 'mesh-badge-update',      'label' => 'Update'],
    'urgent'      => ['class' => 'mesh-badge-urgent',      'label' => 'Urgent'],
  ];
  $meshBellSubscription = \App\Models\Announcementnotification::where('email', Auth::user()->email)
      ->where('ic_no', Auth::user()->ic_no)
      ->first();

  // SPIS / Project Register activity shares this bell (it used to have its own, on SPIS pages only).
  // Only for users SEPaDU has given SPIS access; same data as the old inc/spisNotificationBell.
  $spisBell = class_exists(\App\Support\SpisAccess::class) && \App\Support\SpisAccess::has(Auth::user());
  $spisUnread = 0; $spisIncomplete = 0; $spisItems = collect();
  if ($spisBell) {
      $spisUser = Auth::user();
      $spisBase = \App\Models\SpisNotification::visibleTo($spisUser);
      $spisUnread = (clone $spisBase)->unreadBy($spisUser)->count();
      $spisItems = (clone $spisBase)->with(['reads' => fn ($q) => $q->where('user_id', $spisUser->id)])
          ->latest('created_at')->latest('id')->limit(8)->get();
      // Heads of Department get a standing alert while any of their department's projects is missing key details
      if (\App\Models\SpisNotification::isHod($spisUser) && ($spisDept = $spisUser->departmentLabel())) {
          $spisIncomplete = \App\Models\Project::with(['milestones', 'budgets'])->where('department', $spisDept)->get()
              ->filter(fn ($p) => !empty($p->missingDetails()))->count();
      }
  }
  $spisBadge = $spisUnread + ($spisIncomplete ? 1 : 0);
  $spisText = fn ($n, $lang) => __('spis_notifications.types.' . $n->type, [
      'subject' => $n->subject,
      'actor' => $n->actor_name ?: '-',
      'dept' => $n->department_label ?: ($n->actor_name ?: '-'),
  ], $lang);
  $spisT = fn ($key, $lang) => __('spis_notifications.' . $key, [], $lang);

  // TPA's forms submitted / returned / approved share this bell too, the same way as SPIS. Only for users with TPA
  // access; text in TPA's EN / BM choice (session 'locale', set by TPA's language switch).
  $tpaBell = class_exists(\App\Models\TPAWSENotification::class) && Auth::user()->hasTpawseAccess();
  $tpaUnread = 0; $tpaItems = collect();
  $tpaLang = in_array(session('locale'), ['en', 'ms'], true) ? session('locale') : 'en';
  if ($tpaBell) {
      $tpaBase = \App\Models\TPAWSENotification::query()->for(Auth::user());
      $tpaUnread = (clone $tpaBase)->unread()->count();
      $tpaItems = (clone $tpaBase)->latest('created_at')->latest('id')->limit(8)->get();
  }
  // SSM Service Desk: tickets that need attention (Escalated, Due Today, Overdue, or new and assigned to the reader).
  // Only for users who can open the desk; these used to sit in the desk's own bell. See App\Support\SsmServiceDesk\BellAlerts.
  $ssmBell = class_exists(\App\Support\SsmServiceDesk\BellAlerts::class)
      ? \App\Support\SsmServiceDesk\BellAlerts::for(Auth::user())
      : ['show' => false, 'count' => 0, 'items' => collect()];
  $tpaIcons = ['submitted' => 'bi-inbox', 'returned' => 'bi-arrow-return-left', 'approved' => 'bi-check2-circle', 'transfer_request' => 'bi-arrow-left-right', 'transfer_approved' => 'bi-arrow-left-right', 'transfer_declined' => 'bi-x-circle', 'access_given' => 'bi-person-check', 'approve_changed' => 'bi-shield-check', 'school_role' => 'bi-person-gear', 'outside_staff' => 'bi-person-exclamation'];
@endphp

<style>
  .mesh-annbell{ position:relative; }
  .mesh-annbell .mesh-bell-btn{ font:inherit; }
  .mesh-annbell-count{
    position:absolute; top:-5px; right:-5px; min-width:19px; height:19px; padding:0 5px; box-sizing:border-box;
    border-radius:99px; background:#d4372c; color:#fff; font-size:11px; font-weight:700; line-height:16px; text-align:center;
    border:1.5px solid #fff;
  }
  .mesh-annbell-panel{
    position:absolute; top:calc(100% + 10px); right:0; width:400px; max-height:70vh; overflow-y:auto;
    background:#fff; border:1px solid #e3e4f0; border-radius:14px; box-shadow:0 18px 44px rgba(28,25,52,.2);
    z-index:1100; text-align:left; font-family:'Figtree', Helvetica, sans-serif;
  }
  .mesh-annbell-panel[hidden]{ display:none; }
  .mesh-annbell-head{ display:flex; align-items:center; gap:10px; padding:14px 18px; border-bottom:1px solid #e9ecf5; }
  .mesh-annbell-title{ font-size:15.5px; font-weight:700; color:#1c1934; }
  .mesh-annbell-new{ padding:2px 9px; border-radius:99px; background:#d4372c; color:#fff; font-size:11.5px; font-weight:700; }
  .mesh-annbell-markall{ margin-left:auto; border:0; background:none; padding:6px 0; font-size:12.5px; font-weight:600; color:var(--mesh-accent,#3730a3); cursor:pointer; }
  .mesh-annbell-item{
    display:flex; gap:12px; align-items:flex-start; width:100%; padding:13px 18px; border:0;
    border-bottom:1px solid #f0f2f8; background:#fff; text-align:left; font:inherit; color:#1c1934; cursor:pointer;
  }
  .mesh-annbell-item[hidden]{ display:none; }
  .mesh-annbell-item:hover{ background:#f5f7fd; }
  .mesh-annbell-item.is-unread{ background:#f5f8fe; }
  .mesh-annbell-dot{ width:8px; height:8px; flex-shrink:0; margin-top:7px; border-radius:50%; background:transparent; }
  .mesh-annbell-item.is-unread .mesh-annbell-dot{ background:#d4372c; }
  .mesh-annbell-text{ flex:1; min-width:0; display:flex; flex-direction:column; gap:4px; }
  .mesh-annbell-meta{ display:flex; align-items:center; gap:6px; flex-wrap:wrap; }
  .mesh-annbell-meta .mesh-badge{ padding:3px 8px; font-size:10px; }
  .mesh-annbell-date{ font-size:11.5px; color:var(--mesh-faint,#949dbc); }
  .mesh-annbell-item-title{ font-size:14px; font-weight:500; line-height:1.35; }
  .mesh-annbell-item.is-unread .mesh-annbell-item-title{ font-weight:700; }
  .mesh-annbell-preview{ font-size:12.5px; color:var(--mesh-muted,#5b6188); line-height:1.45; }
  .mesh-annbell-thumb{ width:56px; height:56px; flex-shrink:0; border-radius:8px; object-fit:cover; background:#eef1f8; }
  .mesh-annbell-empty{ padding:24px 18px; font-size:13.5px; color:var(--mesh-muted,#5b6188); text-align:center; }
  .mesh-annbell-foot{ display:flex; align-items:center; gap:12px; padding:12px 18px; }
  .mesh-annbell-foot form{ margin:0; }
  .mesh-annbell-link{ border:0; background:none; padding:6px 0; font-size:12.5px; font-weight:600; color:var(--mesh-muted,#5b6188); cursor:pointer; }
  .mesh-annbell-link:hover{ color:var(--mesh-accent,#3730a3); }
  .mesh-annbell-foot .mesh-view-all{ margin-left:auto; }
  .mesh-annbell-section{ display:flex; align-items:center; gap:8px; padding:10px 18px 6px; background:#fafbfe; border-bottom:1px solid #f0f2f8;
    font-size:11.5px; font-weight:700; letter-spacing:.04em; text-transform:uppercase; color:var(--mesh-muted,#5b6188); }
  .mesh-annbell-section form{ margin:0 0 0 auto; }
  .mesh-annbell-section .mesh-annbell-markall{ margin-left:auto; text-transform:none; letter-spacing:0; padding:0; }
  .mesh-annbell-spis-icon{ width:32px; height:32px; flex-shrink:0; border-radius:50%; display:flex; align-items:center; justify-content:center; background:#eef2ff; color:#2f5bd3; }
  a.mesh-annbell-item{ text-decoration:none; }
  .mesh-annbell-item.is-unread .mesh-annbell-dot.is-spis{ background:#2f5bd3; }
  .mesh-annbell-spis-icon.is-tpa{ background:#fff1e8; color:#c2410c; }
  .mesh-annbell-spis-icon.is-tpa-returned{ background:#fdecea; color:#d4372c; }
  .mesh-annbell-item.is-unread .mesh-annbell-dot.is-tpa{ background:#c2410c; }
  .mesh-annbell-spis-icon.is-ssm{ background:#eeedf9; color:#3730a3; }
  .mesh-annbell-ssm-tag{ display:inline-block; padding:1px 7px; border-radius:99px; font-size:10.5px; font-weight:700; }
  .mesh-annbell-ssm-tag.is-red{ background:#fbe4e1; color:#9c2b15; }
  .mesh-annbell-ssm-tag.is-amber{ background:#fdf3d8; color:#7a5c00; }
  .mesh-annbell-ssm-tag.is-indigo{ background:#eeedf9; color:#3730a3; }
  .mesh-annbell-section .mesh-annbell-sectionlink{ margin-left:auto; text-transform:none; letter-spacing:0; font-size:12.5px; font-weight:600; color:var(--mesh-accent,#3730a3); text-decoration:none; }
  @media (max-width: 576px){
    .mesh-annbell-panel{ position:fixed; top:100px; left:12px; right:12px; width:auto; }
  }
</style>

{{-- data-spis-count / data-tpa-count / data-ssm-count: unread SPIS / TPA items and SSM tickets needing attention, added to the announcement count by the script in inc/announcement-bell-modals --}}
<div class="mesh-annbell" id="meshAnnBell" data-spis-count="{{ $spisBadge }}" data-tpa-count="{{ $tpaUnread }}" data-ssm-count="{{ $ssmBell['count'] }}">
  <button type="button" class="mesh-bell-btn" id="meshAnnBellBtn" aria-label="Notifications" aria-expanded="false" aria-controls="meshAnnBellPanel">
    <i class="bi bi-bell"></i>
    <span class="mesh-annbell-count" id="meshAnnBellCount" hidden>0</span>
  </button>

  <div class="mesh-annbell-panel" id="meshAnnBellPanel" hidden>
    <div class="mesh-annbell-head">
      <span class="mesh-annbell-title">Notifications</span>
      <span class="mesh-annbell-new" id="meshAnnBellNew" hidden></span>
    </div>

    <div class="mesh-annbell-section">
      <i class="bi bi-megaphone"></i> Announcements
      <button type="button" class="mesh-annbell-markall" id="meshAnnBellMarkAll" hidden>Mark all as read</button>
    </div>

    @if ($meshBellAnnouncements->count())
      <div>
        @foreach ($meshBellAnnouncements as $announcement)
          @php $icons = json_decode($announcement->announcement_icon, true) ?: []; @endphp
          <button type="button" class="mesh-annbell-item"
                  data-ann-id="{{ $announcement->id }}"
                  data-ann-created="{{ optional($announcement->created_at)->timestamp ?? 0 }}"
                  data-bs-toggle="modal" data-bs-target="#meshBellAnnModal{{ $announcement->id }}">
            <span class="mesh-annbell-dot" aria-hidden="true"></span>
            <span class="mesh-annbell-text">
              <span class="mesh-annbell-meta">
                @foreach ($icons as $icon)
                  @if (isset($meshBellBadges[$icon]))
                    <span class="mesh-badge {{ $meshBellBadges[$icon]['class'] }}">{{ $meshBellBadges[$icon]['label'] }}</span>
                  @endif
                @endforeach
                <span class="mesh-annbell-date">{{ $announcement->announcement_date }}</span>
              </span>
              <span class="mesh-annbell-item-title">{{ $announcement->announcement_title }}</span>
              @if (!empty($announcement->announcement_content))
                <span class="mesh-annbell-preview">{{ \Illuminate\Support\Str::limit(strip_tags($announcement->announcement_content), 90) }}</span>
              @endif
            </span>
            @if ($announcement->announcement_file_path)
              <img class="mesh-annbell-thumb" src="{{ asset($announcement->announcement_file_path) }}" alt="">
            @endif
          </button>
        @endforeach
      </div>
      {{-- Read announcements drop out of the bell; they stay listed on Home (inc/home-announcements) and the Announcements page --}}
      <div class="mesh-annbell-empty" id="meshAnnBellCaughtUp" hidden>
        <i class="bi bi-check2-circle"></i> No new announcements.
        <a href="{{ route('announcement.announcementindex') }}">See past announcements</a>
      </div>
    @else
      <div class="mesh-annbell-empty">There are currently no announcements.</div>
    @endif

    @if ($ssmBell['show'])
      {{-- SSM Service Desk: standing alerts, no read/unread. Each opens the ticket in the desk (?ticket= opens its drawer). --}}
      <div class="mesh-annbell-ssm">
        <div class="mesh-annbell-section">
          <i class="bi bi-life-preserver"></i> Tiket Aduan SSM · SSM Helpdesk
          <a href="{{ route('ssm-service-desk.index') }}#tickets" class="mesh-annbell-sectionlink">Open desk</a>
        </div>

        @forelse ($ssmBell['items'] as $a)
          <a href="{{ route('ssm-service-desk.index', ['ticket' => $a['ticket_no']]) }}#tickets" class="mesh-annbell-item is-unread">
            <span class="mesh-annbell-spis-icon is-ssm"><i class="bi bi-ticket-detailed"></i></span>
            <span class="mesh-annbell-text">
              <span class="mesh-annbell-meta">
                <span class="mesh-annbell-ssm-tag is-{{ $a['tone'] }}">{{ $a['label'] }}</span>
                <span class="mesh-annbell-date">{{ $a['ticket_no'] }} · due {{ $a['deadline'] }}</span>
              </span>
              <span class="mesh-annbell-item-title">{{ $a['requester'] }}</span>
              <span class="mesh-annbell-preview">Officer: {{ $a['officer'] }}</span>
            </span>
          </a>
        @empty
          <div class="mesh-annbell-empty"><i class="bi bi-check2-circle"></i> No SSM tickets need attention.</div>
        @endforelse

        @if ($ssmBell['count'] > count($ssmBell['items']))
          <div class="mesh-annbell-empty" style="padding:10px 18px">
            <a href="{{ route('ssm-service-desk.index') }}#tickets">{{ $ssmBell['count'] - count($ssmBell['items']) }} more in All Tickets</a>
          </div>
        @endif
      </div>
    @endif

    @if ($tpaBell)
      {{-- TPA: forms submitted for the reader's review, and the reader's own forms returned or approved --}}
      <div class="mesh-annbell-tpa">
        <div class="mesh-annbell-section">
          <i class="bi bi-clipboard-check"></i> {{ __('tpawse_notifications.section', [], $tpaLang) }}
          @if ($tpaUnread)
            <form method="POST" action="{{ route('tpawse.notifications.read_all') }}">
              @csrf
              <button type="submit" class="mesh-annbell-markall">{{ __('tpawse_notifications.mark_all', [], $tpaLang) }}</button>
            </form>
          @endif
        </div>

        @forelse ($tpaItems as $n)
          <a href="{{ route('tpawse.notifications.open', $n->id) }}" class="mesh-annbell-item {{ $n->read_at ? '' : 'is-unread' }}">
            <span class="mesh-annbell-spis-icon is-tpa {{ in_array($n->type, ['returned', 'transfer_declined'], true) ? 'is-tpa-returned' : '' }}"><i class="bi {{ $tpaIcons[$n->type] ?? 'bi-clipboard-check' }}"></i></span>
            <span class="mesh-annbell-text">
              <span class="mesh-annbell-item-title">{{ $n->text($tpaLang) }}</span>
              {{-- A real reason only (returned / declined): role changes keep their role or on / off in comments, which isn't a reason --}}
              @if ($n->comments && ! $n->isRoleChange())
                <span class="mesh-annbell-preview">{{ __('tpawse_notifications.reason', ['comments' => \Illuminate\Support\Str::limit($n->comments, 90)], $tpaLang) }}</span>
              @endif
              <span class="mesh-annbell-date">
                {{ __('tpawse_notifications.module', [], $tpaLang) }} · {{ $n->created_at?->copy()->locale($tpaLang)->diffForHumans() }}
              </span>
            </span>
            <span class="mesh-annbell-dot is-tpa" aria-hidden="true"></span>
          </a>
        @empty
          <div class="mesh-annbell-empty">{{ __('tpawse_notifications.empty', [], $tpaLang) }}</div>
        @endforelse
      </div>
    @endif

    @if ($spisBell)
      {{-- SPIS / Project Register activity. EN/BM text follows the shared spisLang choice (script at the bottom). --}}
      <div class="mesh-annbell-spis">
        <div class="mesh-annbell-section">
          <i class="bi bi-kanban"></i> SPIS / Project Register
          @if ($spisUnread)
            <form method="POST" action="{{ route('spis.notifications.read-all') }}">
              @csrf
              <button type="submit" class="mesh-annbell-markall"
                      data-spis-en="{{ $spisT('mark_all', 'en') }}" data-spis-ms="{{ $spisT('mark_all', 'ms') }}">{{ $spisT('mark_all', 'en') }}</button>
            </form>
          @endif
        </div>

        @if ($spisIncomplete)
          @php
            $incEn = __('spis_notifications.incomplete', ['n' => $spisIncomplete], 'en');
            $incMs = __('spis_notifications.incomplete', ['n' => $spisIncomplete], 'ms');
          @endphp
          <a href="{{ route('project-register.index', ['incomplete' => 1]) }}" class="mesh-annbell-item is-unread">
            <span class="mesh-annbell-spis-icon" style="background:#fff3cd; color:#a3720a;"><i class="bi bi-exclamation-triangle"></i></span>
            <span class="mesh-annbell-text">
              <span class="mesh-annbell-item-title" data-spis-en="{{ $incEn }}" data-spis-ms="{{ $incMs }}">{{ $incEn }}</span>
              <span class="mesh-annbell-date">
                <span data-spis-en="{{ $spisT('modules.project_register', 'en') }}" data-spis-ms="{{ $spisT('modules.project_register', 'ms') }}">{{ $spisT('modules.project_register', 'en') }}</span>
                · <span data-spis-en="{{ $spisT('incomplete_tag', 'en') }}" data-spis-ms="{{ $spisT('incomplete_tag', 'ms') }}">{{ $spisT('incomplete_tag', 'en') }}</span>
              </span>
            </span>
            <span class="mesh-annbell-dot" style="background:#ffc107;" aria-hidden="true"></span>
          </a>
        @endif

        @forelse ($spisItems as $n)
          @php $spisIsUnread = $n->reads->isEmpty(); @endphp
          <a href="{{ route('spis.notifications.open', $n->id) }}" class="mesh-annbell-item {{ $spisIsUnread ? 'is-unread' : '' }}">
            <span class="mesh-annbell-spis-icon"><i class="bi {{ $n->module === 'spis' ? 'bi-bullseye' : 'bi-kanban' }}"></i></span>
            <span class="mesh-annbell-text">
              <span class="mesh-annbell-item-title" data-spis-en="{{ $spisText($n, 'en') }}" data-spis-ms="{{ $spisText($n, 'ms') }}">{{ $spisText($n, 'en') }}</span>
              <span class="mesh-annbell-date">
                <span data-spis-en="{{ $spisT('modules.' . $n->module, 'en') }}" data-spis-ms="{{ $spisT('modules.' . $n->module, 'ms') }}">{{ $spisT('modules.' . $n->module, 'en') }}</span>
                · <span data-spis-en="{{ $n->created_at?->copy()->locale('en')->diffForHumans() }}" data-spis-ms="{{ $n->created_at?->copy()->locale('ms')->diffForHumans() }}">{{ $n->created_at?->diffForHumans() }}</span>
                @if ($n->actor_name) · {{ $n->actor_name }} @endif
              </span>
            </span>
            <span class="mesh-annbell-dot is-spis" aria-hidden="true"></span>
          </a>
        @empty
          @if (!$spisIncomplete)
            <div class="mesh-annbell-empty" data-spis-en="{{ $spisT('empty', 'en') }}" data-spis-ms="{{ $spisT('empty', 'ms') }}">{{ $spisT('empty', 'en') }}</div>
          @endif
        @endforelse

        <script>
        (function () {
          // Follow the shared EN/BM choice; the Report Builder toggle fires `spis-lang` when it changes.
          function applySpisLang(lang) {
            document.querySelectorAll('.mesh-annbell-spis [data-spis-en]').forEach(function (el) {
              el.textContent = el.getAttribute('data-spis-' + lang) || el.getAttribute('data-spis-en');
            });
          }
          var lang = 'en';
          try { lang = localStorage.getItem('spisLang') === 'ms' ? 'ms' : 'en'; } catch (e) {}
          applySpisLang(lang);
          document.addEventListener('spis-lang', function (e) { applySpisLang(e.detail); });
        })();
        </script>
      </div>
    @endif

    <div class="mesh-annbell-foot">
      {{-- Same subscribe/unsubscribe form the old homepage had in its Announcements section --}}
      <form method="POST" action="{{ route('subscribeannouncement') }}">
        @csrf
        @if (!$meshBellSubscription || ($meshBellSubscription && !$meshBellSubscription->notification))
          <button type="submit" class="mesh-annbell-link" title="Click to receive notification in email"><i class="bi bi-envelope"></i> Email me new announcements</button>
        @else
          <button type="submit" formaction="{{ route('unsubscribeannouncement') }}" class="mesh-annbell-link" title="Click to disable receiving notification in email"><i class="bi bi-envelope"></i> Stop email notifications</button>
        @endif
      </form>
      <a href="{{ route('announcement.announcementindex') }}" class="mesh-view-all">All announcements <i class="bi bi-arrow-right"></i></a>
    </div>
  </div>
</div>
