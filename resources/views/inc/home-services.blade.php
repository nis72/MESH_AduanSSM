{{-- =============== NISAH =============== --}}
{{-- Homepage services (search + all categories, cards and popups), moved out of home.blade.php (29 Sept 2026) so --}}
{{-- MESH Home and PDMS Home share one copy. Needs $totalEmemoTindakan from the controller (HomeController::ememoActionCount). --}}
{{-- Styles are in inc/home-greeting.blade.php, so include that first. --}}
{{-- =============================================== --}}
    {{-- #========== NEWLY ADDED ============ --}}
    {{-- Popup design (5 Nov 2026, same "Design A: Row list" as the Super Admin popups). Kept here so the home page only needs this file. --}}
    <style>
  /* #========== NEWLY ADDED ============ */
  /* Modernised submenu modals (5 Nov 2026, "Design A: Row list"): Attendance Data (dkModal), Student & Pengawas
     (studentPengawasModal) and CMS (inventoryModal). D Flow (eminitModal) is not changed.
     Hover: light mode = pale blue row + blue left bar, black bold text; dark mode = purple row + gold left bar, gold text. */
  .svc-modal .modal-content{ border:1px solid #e6e9f2; border-radius:16px; overflow:hidden; box-shadow:0 24px 60px rgba(28,25,52,.28); }
  .svc-modal .modal-header{ display:flex; align-items:center; gap:12px; padding:18px 20px; border-bottom:1px solid #eef0f6; }
  .svc-modal .svc-mh-icon{ width:42px; height:42px; border-radius:11px; flex-shrink:0; background:var(--svc-accent,#4154f1); color:#fff; display:flex; align-items:center; justify-content:center; font-size:19px; }
  .svc-modal .svc-mh-text{ flex:1; min-width:0; }
  .svc-modal .modal-title{ margin:0; font-size:17px; font-weight:700; color:#1c1934; line-height:1.25; }
  .svc-modal .svc-mh-sub{ font-size:12.5px; color:#5b6188; margin-top:2px; }
  .svc-modal .btn-close.svc-close{ width:34px; height:34px; border-radius:10px; border:0; background:transparent none; color:#5b6188; display:grid; place-items:center; opacity:1; padding:0; margin:0; font-size:15px; box-shadow:none; filter:none; }
  .svc-modal .btn-close.svc-close:hover{ background:#f1f2f8; color:#1c1934; }
  .svc-modal .modal-body{ padding:14px; display:flex; flex-direction:column; gap:8px; }
  .svc-opt{ display:flex; align-items:center; gap:14px; padding:12px 14px; border:1px solid #e6e9f2; border-radius:12px; background:#fff; color:inherit; text-decoration:none; transition:border-color .15s ease, box-shadow .15s ease, background-color .15s ease; }
  .svc-opt:hover{ border-color:#cdd8fb; background:#eaf0ff; box-shadow:inset 4px 0 0 #4154f1; color:inherit; text-decoration:none; }
  .svc-opt-icon{ width:38px; height:38px; border-radius:10px; flex-shrink:0; background:var(--svc-tint,#eef0fb); color:var(--svc-accent,#4154f1); display:flex; align-items:center; justify-content:center; font-size:17px; }
  .svc-opt:hover .svc-opt-icon{ background:transparent; color:#4154f1; }
  .svc-opt-text{ flex:1; min-width:0; }
  .svc-opt-title{ display:block; font-size:14.5px; font-weight:600; color:#1c1934; line-height:1.3; }
  .svc-opt:hover .svc-opt-title{ font-weight:700; color:#1c1934; }
  .svc-opt-desc{ display:block; font-size:12.5px; color:#5b6188; margin-top:1px; }
  .svc-opt-go{ color:#9aa0bd; font-size:15px; flex-shrink:0; transition:transform .15s ease, color .15s ease; }
  .svc-opt:hover .svc-opt-go{ color:#4154f1; transform:translateX(2px); }

  /* dark mode (Home page theme, purple/gold) */
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-modal .modal-content{ background:#1c1340; border-color:#3a2768; box-shadow:0 24px 60px rgba(0,0,0,.55); }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-modal .modal-header{ border-color:#3a2768; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-modal .svc-mh-icon{ background:#6d4bc4; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-modal .modal-title{ color:#f3c35f; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-modal .svc-mh-sub{ color:#9aa2bd; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-modal .btn-close.svc-close{ color:#9aa2bd; filter:none; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-modal .btn-close.svc-close:hover{ background:#2a1d57; color:#f5f3ff; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt{ background:#140d30; border-color:#3a2768; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt:hover{ background:#3a2f5c; border-color:#3a2f5c; box-shadow:inset 4px 0 0 #f3c35f; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt-icon{ background:#2a2050; color:#c4b5fd; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt:hover .svc-opt-icon{ background:transparent; color:#fff; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt-title{ color:#e8eaf4; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt:hover .svc-opt-title{ color:#f3c35f; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt-desc{ color:#9aa2bd; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt-go{ color:#6f6a95; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt:hover .svc-opt-go{ color:#f3c35f; }
  /* #================================ */
  /* #========== NEWLY ADDED ============ */
  /* D Flow modal (eminitModal) added to the same design, 5 Nov 2026: gold count pill for "Assigned of D Flow" */
  .svc-opt-badge{ min-width:28px; height:24px; padding:0 9px; border-radius:999px; background:#f0b429; color:#1c1934; font-size:12.5px; font-weight:700; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt-badge{ background:#f3c35f; color:#1c1340; }
  /* #================================ */
  /* #========== NEWLY ADDED ============ */
  /* D Flow: "Create D Flow" and "Assigned of D Flow" keep their original always-on blue highlight
     (light blue #EAF1FB, border #1F4E78, navy left bar #012970). Hovering still shows the new hover look. */
  .svc-opt.svc-opt-mark{ background:#EAF1FB; border-color:#1F4E78; box-shadow:inset 4px 0 0 #012970; }
  .svc-opt.svc-opt-mark .svc-opt-icon{ background:#EAF1FB; }
  .svc-opt.svc-opt-mark:hover{ background:#eaf0ff; border-color:#cdd8fb; box-shadow:inset 4px 0 0 #4154f1; }
  .svc-opt.svc-opt-mark:hover .svc-opt-icon{ background:transparent; }
  /* dark mode: the same highlight in a deep blue that sits on the purple card */
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt.svc-opt-mark{ background:#182457; border-color:#2f4c9a; box-shadow:inset 4px 0 0 #6f9bff; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt.svc-opt-mark .svc-opt-icon{ background:#22306a; color:#c4d3ff; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt.svc-opt-mark:hover{ background:#3a2f5c; border-color:#3a2f5c; box-shadow:inset 4px 0 0 #f3c35f; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt.svc-opt-mark:hover .svc-opt-icon{ background:transparent; color:#fff; }
  /* #================================ */
  /* #========== NEWLY ADDED ============ */
  /* Home page extras: "Coming soon" rows (not clickable, no hover) and the Back row in the Facility Booking popup */
  .svc-opt.svc-opt-disabled{ opacity:.55; cursor:not-allowed; position:relative; }
  .svc-opt.svc-opt-disabled:hover{ border-color:#e6e9f2; background:#fff; box-shadow:none; }
  .svc-opt.svc-opt-disabled:hover .svc-opt-title{ font-weight:600; color:#1c1934; }
  .svc-opt.svc-opt-disabled:hover .svc-opt-icon{ background:var(--svc-tint,#eef0fb); color:var(--svc-accent,#4154f1); }
  .svc-opt-soon{ font-size:11px; font-weight:700; letter-spacing:.04em; text-transform:uppercase; color:#8a90ad; flex-shrink:0; }
  .svc-opt.svc-opt-back{ background:transparent; border-style:dashed; }
  .svc-opt, .svc-opt:hover{ text-decoration:none; }
  button.svc-opt{ width:100%; text-align:left; font:inherit; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt.svc-opt-disabled:hover{ background:#140d30; border-color:#3a2768; box-shadow:none; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt.svc-opt-disabled:hover .svc-opt-title{ color:#e8eaf4; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt.svc-opt-disabled:hover .svc-opt-icon{ background:#2a2050; color:#c4b5fd; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt-soon{ color:#8b83b8; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt.svc-opt-back{ background:transparent; }
  /* #================================ */
    </style>
    {{-- #================================ --}}
    {{-- ================= Services (same sections, cards and popups as servicesdashboard.blade.php) ================= --}}
    <div class="home-svc-head">
      <h2 class="home-svc-title">Services</h2>
      <div class="svc-search-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        <input id="svcSearchInput" type="text" autocomplete="off" placeholder="Search services" aria-label="Search services">
      </div>
    </div>

    <section class="svc-dashboard" id="svcAllServicesList">

      {{-- Category: Human Resource --}}
      <div class="svc-category">
        <div class="svc-cat-head" style="--svc-accent:#6656A3;">
          <i class="bi bi-person-badge"></i>
          <span class="svc-cat-title">Human Resource</span>
        </div>
        <div class="svc-grid">

          <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#ssmModal" style="--svc-accent:#6656A3;--svc-tint:#EFEBF8;">
            <div class="svc-card-icon"><i class="bi bi-briefcase"></i></div>
            <div class="svc-card-title">My SSM</div>
            <div class="svc-card-sub">Human Resource System</div>
            <div class="svc-card-desc">Manage and activate SSM accounts, update personal information and documents, and submit enquiries related to SSM services.</div>
            <span class="svc-cta">View options</span>
          </div>
          {{-- #============= ORI CODE ============== --}}
          {{-- <!-- My SSM Modal --> --}}
          {{-- <div class="modal fade" id="ssmModal" tabindex="-1"> --}}
          {{-- <div class="modal-dialog"> --}}
          {{-- <div class="modal-content"> --}}
          {{-- <div class="modal-header"> --}}
          {{-- <h5 class="modal-title">My SSM</h5> --}}
          {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
          {{-- </div> --}}
          {{-- <div class="modal-body"> --}}
          {{-- <a href="{{ route('ssms.ssm.index') }}"> --}}
          {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
          {{-- <div class="card-body" style="padding: 10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-briefcase"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size: 22px;">Activate SSM Account</h6> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </a> --}}

          {{-- <a href="https://mesh.moe.gov.bn/borangaduanssm"> --}}
          {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
          {{-- <div class="card-body" style="padding: 10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-chat-right-dots-fill"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size: 22px;">SSM Enquiries</h6> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </a> --}}
          {{-- <!-- Cuti - Non-clickable, Coming Soon --> --}}
          {{-- <div class="card info-card sales-card coming-soon-card" style="padding: 0px; border: 1px solid grey; margin-bottom: 20px; opacity: 0.6; cursor: not-allowed; position: relative;"> --}}
          {{-- <div class="card-body" style="padding: 10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-calendar-week"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size: 22px;">Leave</h6> --}}
          {{-- <span>Coming Soon</span> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- <span class="custom-tooltip">Coming soon!</span> --}}
          {{-- </div> --}}

          {{-- <!-- Memangku - Non-clickable, Coming Soon --> --}}
          {{-- <div class="card info-card sales-card coming-soon-card" style="padding: 0px; border: 1px solid grey; margin-bottom: 20px; opacity: 0.6; cursor: not-allowed; position: relative;"> --}}
          {{-- <div class="card-body" style="padding: 10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-diagram-2"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size: 22px;">Acting</h6> --}}
          {{-- <span>Coming Soon</span> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- <span class="custom-tooltip">Coming soon!</span> --}}
          {{-- </div> --}}

          {{-- <!-- Bersara - Non-clickable, Coming Soon --> --}}
          {{-- <div class="card info-card sales-card coming-soon-card" style="padding: 0px; border: 1px solid grey; margin-bottom: 20px; opacity: 0.6; cursor: not-allowed; position: relative;"> --}}
          {{-- <div class="card-body" style="padding: 10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-calendar-event"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size: 22px;">Retirement</h6> --}}
          {{-- <span>Coming Soon</span> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- <span class="custom-tooltip">Coming soon!</span> --}}
          {{-- </div> --}}

          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div><!-- End My SSM Modal--> --}}
          {{-- #================================ --}}
          {{-- Modernised My SSM popup (5 Nov 2026): same links and "Coming soon" items as before. --}}
          <!-- My SSM Modal -->
          <div class="modal fade svc-modal" id="ssmModal" tabindex="-1" style="--svc-accent:#6656A3;--svc-tint:#EFEBF8;">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <div class="svc-mh-icon"><i class="bi bi-briefcase-fill"></i></div>
                  <div class="svc-mh-text">
                    <h5 class="modal-title">My SSM</h5>
                    <div class="svc-mh-sub">Human Resource System</div>
                  </div>
                  <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
                </div>
                <div class="modal-body">
                  <a class="svc-opt" href="{{ route('ssms.ssm.index') }}"><span class="svc-opt-icon"><i class="bi bi-briefcase"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Activate SSM Account</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                  <a class="svc-opt" href="https://mesh.moe.gov.bn/borangaduanssm"><span class="svc-opt-icon"><i class="bi bi-chat-right-dots-fill"></i></span><span class="svc-opt-text"><span class="svc-opt-title">SSM Enquiries</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                  <div class="svc-opt svc-opt-disabled coming-soon-card" aria-disabled="true"><span class="svc-opt-icon"><i class="bi bi-calendar-week"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Leave</span><span class="svc-opt-desc">Coming Soon</span></span><span class="svc-opt-soon">Soon</span><span class="custom-tooltip">Coming soon!</span></div>
                  <div class="svc-opt svc-opt-disabled coming-soon-card" aria-disabled="true"><span class="svc-opt-icon"><i class="bi bi-diagram-2"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Acting</span><span class="svc-opt-desc">Coming Soon</span></span><span class="svc-opt-soon">Soon</span><span class="custom-tooltip">Coming soon!</span></div>
                  <div class="svc-opt svc-opt-disabled coming-soon-card" aria-disabled="true"><span class="svc-opt-icon"><i class="bi bi-calendar-event"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Retirement</span><span class="svc-opt-desc">Coming Soon</span></span><span class="svc-opt-soon">Soon</span><span class="custom-tooltip">Coming soon!</span></div>
                </div>
              </div>
            </div>
          </div><!-- End My SSM Modal-->
          {{-- #================================ --}}

        </div>
      </div>

      {{-- Category: Communication & Notifications --}}
      <div class="svc-category">
        <div class="svc-cat-head" style="--svc-accent:#1F7A8C;">
          <i class="bi bi-megaphone"></i>
          <span class="svc-cat-title">Communication & Notifications</span>
        </div>
        <div class="svc-grid">

          @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ONS_USER')))
            <a class="svc-card" href="{{ route('onlinenotifications.onlinenotification.indexuser') }}" style="--svc-accent:#1F7A8C;--svc-tint:#E7F4F5;">
              <div class="svc-card-icon"><i class="bi bi-phone-vibrate"></i></div>
              <div class="svc-card-title">MNS</div>
              <div class="svc-card-sub">MESH Notification Service</div>
              <div class="svc-card-desc">Broadcast official messages and documents to multiple recipients simultaneously via WhatsApp using the WhatsApp API.</div>
              <span class="svc-cta">Open</span>
            </a>
          @else
            <div class="svc-card svc-card--disabled" style="--svc-accent:#1F7A8C;--svc-tint:#E7F4F5;">
              <div class="svc-card-icon"><i class="bi bi-phone-vibrate"></i></div>
              <div class="svc-card-title">MNS</div>
              <div class="svc-card-sub">MESH Notification Service</div>
              <div class="svc-card-desc">Broadcast official messages and documents to multiple recipients simultaneously via WhatsApp using the WhatsApp API.</div>
              <span class="svc-cta">Open</span>
              <span class="svc-card-tooltip">Access required</span>
            </div>
          @endif

          <a class="svc-card" href="{{ route('linkup.index') }}" style="--svc-accent:#1F7A8C;--svc-tint:#E7F4F5;">
            <div class="svc-card-icon"><i class="bi bi-link-45deg"></i></div>
            <div class="svc-card-title">MLS</div>
            <div class="svc-card-sub">MESH Link Sharing</div>
            <div class="svc-card-desc">Generate shortened links and QR codes for easy sharing and reference.</div>
            <span class="svc-cta">Open</span>
          </a>
          {{-- =============== NISAH =============== --}}
          {{-- FSD (File Sharing Drive = F.S.M), same card as on the live server: moved from the sidebar to Services (Sept 2026) --}}
          <a class="svc-card" href="{{ route('fsm.fsm.index') }}" style="--svc-accent:#1F7A8C;--svc-tint:#E7F4F5;">
            <div class="svc-card-icon"><i class="bi bi-link-45deg"></i></div>
            <div class="svc-card-title">FSD</div>
            <div class="svc-card-sub">File Sharing Drive</div>
            <div class="svc-card-desc">Upload, organize and share files and folders.</div>
            <span class="svc-cta">Open</span>
          </a>
          {{-- =============================================== --}}

        </div>
      </div>

      {{-- Category: Attendance & Events --}}
      <div class="svc-category">
        <div class="svc-cat-head" style="--svc-accent:#B9762E;">
          <i class="bi bi-calendar-check"></i>
          <span class="svc-cat-title">Attendance & Events</span>
        </div>
        <div class="svc-grid">

          <a class="svc-card" href="https://mesh.moe.gov.bn/moeevent" style="--svc-accent:#B9762E;--svc-tint:#F8EEE1;">
            <div class="svc-card-icon"><i class="bi bi-calendar-event-fill"></i></div>
            <div class="svc-card-title">MEA</div>
            <div class="svc-card-sub">MESH Event Attendance</div>
            <div class="svc-card-desc">Manage attendance for Ministry activities, including participant check-in and attendance records for meetings, discussions, training sessions, and other official activities.</div>
            <span class="svc-cta">Open</span>
          </a>

          <a class="svc-card" href="{{ route('slipkehadiran') }}" style="--svc-accent:#B9762E;--svc-tint:#F8EEE1;">
            <div class="svc-card-icon"><i class="bi bi-people-fill"></i></div>
            <div class="svc-card-title">MAS</div>
            <div class="svc-card-sub">MESH Attendance Slip</div>
            <div class="svc-card-desc">Attendance slips for Ministry events and training sessions.</div>
            <span class="svc-cta">Open</span>
          </a>

          <a class="svc-card" href="https://mesh.moe.gov.bn/Q&A" style="--svc-accent:#B9762E;--svc-tint:#F8EEE1;">
            <div class="svc-card-icon"><i class="bi bi-file-text"></i></div>
            <div class="svc-card-title">Q&A</div>
            <div class="svc-card-sub">Q&A Service</div>
            <div class="svc-card-desc">Submit questions anonymously for training or event purposes.</div>
            <span class="svc-cta">Open</span>
          </a>

        </div>
      </div>

      {{-- Category: Operations --}}
      <div class="svc-category">
        <div class="svc-cat-head" style="--svc-accent:#3B7A55;">
          <i class="bi bi-mortarboard"></i>
          <span class="svc-cat-title">Operations</span>
        </div>
        <div class="svc-grid">

          <a class="svc-card" href="{{ route('cddinventory.cddinventory.index') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
            <div class="svc-card-icon"><i class="bi bi-bookmark-star-fill"></i></div>
            <div class="svc-card-title">CMS</div>
            <div class="svc-card-sub">Curriculum Materials Service</div>
            <div class="svc-card-desc">Manage applications and services related to curriculum materials.</div>
            <span class="svc-cta">Open</span>
          </a>

          <a class="svc-card" href="{{ route('cca.cca.index') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
            <div class="svc-card-icon"><i class="bi bi-trophy"></i></div>
            <div class="svc-card-title">CCAM</div>
            <div class="svc-card-sub">Co-Curriculum Activities Management</div>
            <div class="svc-card-desc">Manage and coordinate co-curricular activities.</div>
            <span class="svc-cta">Open</span>
          </a>

          <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#emaModal" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
            @if (($totalEmemoTindakan ?? 0) > 0)
              <span class="home-svc-badge" title="D Flow waiting for your action">{{ $totalEmemoTindakan }} to act</span>
            @endif
            <div class="svc-card-icon"><i class="bi bi-envelope-paper"></i></div>
            <div class="svc-card-title">
              D Flow
              @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_EMINITADMIN')))
              <span class="badge rounded-pill" style="background-color:#1F4E78; color:#fff; font-size:11px; padding:3px 9px; vertical-align:middle;">
                <i class="bi bi-shield-lock-fill me-1"></i>Admin
              </span>
              @endif
            </div>
            <div class="svc-card-sub">Documentation Flow</div>
            <div class="svc-card-desc">Create, track, and action official e-memos routed to your department.</div>
            <span class="svc-cta">View options</span>
          </div>
          {{-- #============= ORI CODE ============== --}}
          {{-- <!-- EMA Modal --> --}}
          {{-- <div class="modal fade" id="emaModal" tabindex="-1"> --}}
          {{-- <div class="modal-dialog"> --}}
          {{-- <div class="modal-content"> --}}
          {{-- <div class="modal-header"> --}}
          {{-- <h5 class="modal-title">D Flow Action</h5> --}}{{-- NISAH: renamed from "EMA - E-Memo Action" to match live --}}
          {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
          {{-- </div> --}}
          {{-- <div class="modal-body"> --}}
          {{-- @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_EMINITADMIN'))) --}}
          {{-- <div class="card info-card sales-card" style="padding:0; border:1px solid blue; margin-bottom:20px; cursor:pointer;" onclick="window.location.href='{{ route('eminit.eminit.indexeminitadmin') }}'"> --}}
          {{-- <div class="card-body" style="padding:10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-card-heading"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size:22px;">List of D Flow</h6> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}

          {{-- <div class="card info-card sales-card" style="padding:0; border:1px solid #1F4E78; border-left:4px solid #012970; margin-bottom:20px; background-color:#EAF1FB;" onclick="window.location.href='{{ route('eminit.eminit.indexeminit') }}'"> --}}
          {{-- <div class="card-body" style="padding:10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-journal-text"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size:22px;">Create D Flow</h6> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}

          {{-- <div class="card info-card sales-card" style="padding:0; border:1px solid #1F4E78; border-left:4px solid #012970; margin-bottom:20px; background-color:#EAF1FB;" onclick="window.location.href='{{ route('eminit.eminit.indexeminitaction') }}'"> --}}
          {{-- <div class="card-body" style="padding:10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-check-circle"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <div style="display:flex; align-items:center; gap:10px;"> --}}
          {{-- <h6 style="font-size:22px; margin:0;">D Flow (Action)</h6> --}}
          {{-- <h6 style=" --}}
          {{-- font-size:26px; --}}
          {{-- display:inline-block; --}}
          {{-- background-color:#FFD700; --}}
          {{-- color:white; --}}
          {{-- width:50px; --}}
          {{-- height:50px; --}}
          {{-- line-height:50px; --}}
          {{-- text-align:center; --}}
          {{-- border-radius:50%; --}}
          {{-- font-weight:bold; --}}
          {{-- margin:0; --}}
          {{-- "> --}}
          {{-- {{ $totalEmemoTindakan ?? 0 }} --}}
          {{-- </h6> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}

          {{-- <div class="card info-card sales-card" style="padding:0; border:1px solid blue; margin-bottom:20px; cursor:pointer;" onclick="window.location.href='{{ route('adminsettings.adminsettingsdashboard') }}'"> --}}
          {{-- <div class="card-body" style="padding:10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-gear-fill"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size:22px;">Settings</h6> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- @else --}}
          {{-- @if (Auth::check() && Auth::user()->hasRole('ROLE_CREATE_EMEMO')) --}}
          {{-- <div class="card info-card sales-card" style="padding:0; border:1px solid blue; margin-bottom:20px; cursor:pointer;" onclick="window.location.href='{{ route('eminit.eminit.indexeminit') }}'"> --}}
          {{-- <div class="card-body" style="padding:10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-journal-text"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size:22px;">Create D Flow</h6> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- @endif --}}
          {{-- <div class="card info-card sales-card" style="padding:0; border:1px solid blue; margin-bottom:20px; cursor:pointer;" onclick="window.location.href='{{ route('eminit.eminit.indexeminitaction') }}'"> --}}
          {{-- <div class="card-body" style="padding:10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-check-circle"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size:22px;">D Flow Action</h6> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- @endif --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div><!-- End EMA Modal --> --}}
          {{-- #================================ --}}
          {{-- Modernised D Flow popup (5 Nov 2026): same role checks and links as before (the old cards used onclick; these are links). --}}
          {{-- "Create D Flow" and "D Flow (Action)" keep their original always-on blue highlight (svc-opt-mark) in the admin view. --}}
          <!-- EMA Modal -->
          <div class="modal fade svc-modal" id="emaModal" tabindex="-1" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <div class="svc-mh-icon"><i class="bi bi-envelope-paper-fill"></i></div>
                  <div class="svc-mh-text">
                    <h5 class="modal-title">D Flow Action</h5>
                    <div class="svc-mh-sub">Documentation Flow: create, track, and action official e-memos.</div>
                  </div>
                  <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
                </div>
                <div class="modal-body">
                  @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_EMINITADMIN')))
                  <a class="svc-opt" href="{{ route('eminit.eminit.indexeminitadmin') }}"><span class="svc-opt-icon"><i class="bi bi-card-heading"></i></span><span class="svc-opt-text"><span class="svc-opt-title">List of D Flow</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                  <a class="svc-opt svc-opt-mark" href="{{ route('eminit.eminit.indexeminit') }}"><span class="svc-opt-icon"><i class="bi bi-journal-text"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Create D Flow</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                  <a class="svc-opt svc-opt-mark" href="{{ route('eminit.eminit.indexeminitaction') }}"><span class="svc-opt-icon"><i class="bi bi-check-circle"></i></span><span class="svc-opt-text"><span class="svc-opt-title">D Flow (Action)</span></span><span class="svc-opt-badge" title="Waiting for your action">{{ $totalEmemoTindakan ?? 0 }}</span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                  <a class="svc-opt" href="{{ route('adminsettings.adminsettingsdashboard') }}"><span class="svc-opt-icon"><i class="bi bi-gear-fill"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Settings</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                  @else
                  @if (Auth::check() && Auth::user()->hasRole('ROLE_CREATE_EMEMO'))
                  <a class="svc-opt" href="{{ route('eminit.eminit.indexeminit') }}"><span class="svc-opt-icon"><i class="bi bi-journal-text"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Create D Flow</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                  @endif
                  <a class="svc-opt" href="{{ route('eminit.eminit.indexeminitaction') }}"><span class="svc-opt-icon"><i class="bi bi-check-circle"></i></span><span class="svc-opt-text"><span class="svc-opt-title">D Flow Action</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                  @endif
                </div>
              </div>
            </div>
          </div><!-- End EMA Modal -->
          {{-- #================================ --}}

          <!-- Deep-link support: ?open=EMT opens the EMA modal directly -->
          <script>
          document.addEventListener('DOMContentLoaded', function () {
              const params = new URLSearchParams(window.location.search);
              const open = params.get('open');

              if (open === 'EMT') {
                  const modalElement = document.getElementById('emaModal');
                  const modal = new bootstrap.Modal(modalElement);
                  modal.show();
              }
          });
          </script>

        </div>
      </div>

      {{-- Category: Facilities & Support --}}
      <div class="svc-category">
        <div class="svc-cat-head" style="--svc-accent:#A24638;">
          <i class="bi bi-tools"></i>
          <span class="svc-cat-title">Facilities & Support</span>
        </div>
        <div class="svc-grid">

          <div class="svc-card" type="button" onclick="openFasilitasMain()" style="--svc-accent:#A24638;--svc-tint:#F7E9E6;">
            <div class="svc-card-icon"><i class="bi bi-door-open"></i></div>
            <div class="svc-card-title">Facility Booking Management</div>
            <div class="svc-card-desc">Reserve meeting and syndicate rooms within the Ministry of Education for internal meetings and activities.</div>
            <span class="svc-cta">View options</span>
          </div>

          {{-- #============= ORI CODE ============== --}}
          {{-- <!-- MODAL --> --}}
          {{-- <div class="modal fade" id="fasilitasModal" tabindex="-1"> --}}
          {{-- <div class="modal-dialog"> --}}
          {{-- <div class="modal-content"> --}}

          {{-- <div class="modal-header"> --}}
          {{-- <h5 class="modal-title" id="fasilitasTitle"> --}}
          {{-- Facility Booking Management --}}
          {{-- </h5> --}}
          {{-- <button type="button" class="btn-close" data-bs-dismiss="modal"></button> --}}
          {{-- </div> --}}

          {{-- <div class="modal-body" id="fasilitasBody"> --}}
          {{-- <!-- Dynamic --> --}}
          {{-- </div> --}}

          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}

          {{-- <!-- SCRIPT --> --}}
          {{-- <script> --}}
          {{-- function openFasilitasMain() { --}}

          {{-- document.getElementById('fasilitasTitle').innerText = --}}
          {{-- 'Facility Booking Management'; --}}

          {{-- document.getElementById('fasilitasBody').innerHTML = ` --}}
          {{-- <div class="card info-card sales-card mb-3" --}}
          {{-- style="padding:0; border:1px solid blue; cursor:pointer;" --}}
          {{-- onclick="openTBM()"> --}}
          {{-- <div class="card-body" style="padding:10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-door-open"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size:22px;">MRB</h6> --}}
          {{-- <span>Meeting Room Booking</span> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}

          {{-- <a href="{{ route('bookings.booking.home') }}" style="text-decoration:none;"> --}}
          {{-- <div class="card info-card sales-card" --}}
          {{-- style="padding:0; border:1px solid blue;"> --}}
          {{-- <div class="card-body" style="padding:10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-door-closed"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size:22px;">SRB</h6> --}}
          {{-- <span>Syndicate Room Booking</span> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </a> --}}
          {{-- `; --}}

          {{-- new bootstrap.Modal(document.getElementById('fasilitasModal')).show(); --}}
          {{-- } --}}

          {{-- function openTBM() { --}}

          {{-- document.getElementById('fasilitasTitle').innerText = --}}
          {{-- 'MRB - Meeting Room Booking'; --}}

          {{-- document.getElementById('fasilitasBody').innerHTML = ` --}}
          {{-- <a href="{{ route('adminbooking.searchroomadmin') }}" style="text-decoration:none;"> --}}
          {{-- ${fasilitasItem('bi-search','Search Room Availability')} --}}
          {{-- </a> --}}

          {{-- <a href="{{ route('adminbooking.systemcalendaradmin') }}" style="text-decoration:none;"> --}}
          {{-- ${fasilitasItem('bi-calendar','Calendar')} --}}
          {{-- </a> --}}

          {{-- <a href="{{ route('adminbooking.booking.indexadmin') }}" style="text-decoration:none;"> --}}
          {{-- ${fasilitasItem('bi-calendar-check','Booking')} --}}
          {{-- </a> --}}

          {{-- <a href="{{ route('adminbooking.rooms.index') }}" style="text-decoration:none;"> --}}
          {{-- ${fasilitasItem('bi-door-open','Room')} --}}
          {{-- </a> --}}

          {{-- <button class="btn btn-secondary mt-2" onclick="openFasilitasMain()"> --}}
          {{-- Back --}}
          {{-- </button> --}}
          {{-- `; --}}
          {{-- } --}}

          {{-- function fasilitasItem(icon, text) { --}}
          {{-- return ` --}}
          {{-- <div class="card info-card sales-card mb-3" --}}
          {{-- style="padding:0; border:1px solid blue;"> --}}
          {{-- <div class="card-body" style="padding:10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi ${icon}"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size:18px;">${text}</h6> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- `; --}}
          {{-- } --}}
          {{-- </script> --}}
          {{-- #================================ --}}
          {{-- Modernised Facility Booking popup (5 Nov 2026): same two screens (main -> MRB) and links as before, drawn as rows. --}}
          <!-- MODAL -->
          <div class="modal fade svc-modal" id="fasilitasModal" tabindex="-1" style="--svc-accent:#A24638;--svc-tint:#F7E9E6;">
          <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                  <div class="svc-mh-icon"><i class="bi bi-door-open-fill"></i></div>
                  <div class="svc-mh-text">
                    <h5 class="modal-title" id="fasilitasTitle">Facility Booking Management</h5>
                    <div class="svc-mh-sub">Meeting and syndicate room booking.</div>
                  </div>
                  <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
                </div>

              <div class="modal-body" id="fasilitasBody">
                <!-- Dynamic -->
              </div>

            </div>
          </div>
          </div>

          <!-- SCRIPT -->
          <script>
          function fasilitasRow(icon, title, desc, extra) {
          return `<span class="svc-opt-icon"><i class="bi ${icon}"></i></span><span class="svc-opt-text"><span class="svc-opt-title">${title}</span>`
            + (desc ? `<span class="svc-opt-desc">${desc}</span>` : '') + `</span>${extra || ''}<i class="bi bi-chevron-right svc-opt-go"></i>`;
          }

          function openFasilitasMain() {

          document.getElementById('fasilitasTitle').innerText =
            'Facility Booking Management';

          document.getElementById('fasilitasBody').innerHTML = `
            <div class="svc-opt" role="button" tabindex="0" style="cursor:pointer;" onclick="openTBM()">${fasilitasRow('bi-door-open', 'MRB', 'Meeting Room Booking')}</div>
            <a class="svc-opt" href="{{ route('bookings.booking.home') }}">${fasilitasRow('bi-door-closed', 'SRB', 'Syndicate Room Booking')}</a>
          `;

          // #============= ORI CODE ==============
          // bootstrap.Modal.getOrCreateInstance(document.getElementById('fasilitasModal')).show();
          // #================================
          // (5 Nov 2026) the page's last Bootstrap is 4.1.1, which has no getOrCreateInstance (the popup did not open):
          // use it when it exists, otherwise the original "new bootstrap.Modal(...)"
          var fasilitasEl = document.getElementById('fasilitasModal');
          (bootstrap.Modal.getOrCreateInstance ? bootstrap.Modal.getOrCreateInstance(fasilitasEl) : new bootstrap.Modal(fasilitasEl)).show();
          // #================================
          }

          function openTBM() {

          document.getElementById('fasilitasTitle').innerText =
            'MRB - Meeting Room Booking';

          document.getElementById('fasilitasBody').innerHTML = `
            <a class="svc-opt" href="{{ route('adminbooking.searchroomadmin') }}">${fasilitasItem('bi-search','Search Room Availability')}</a>
            <a class="svc-opt" href="{{ route('adminbooking.systemcalendaradmin') }}">${fasilitasItem('bi-calendar','Calendar')}</a>
            <a class="svc-opt" href="{{ route('adminbooking.booking.indexadmin') }}">${fasilitasItem('bi-calendar-check','Booking')}</a>
            <a class="svc-opt" href="{{ route('adminbooking.rooms.index') }}">${fasilitasItem('bi-door-open','Room')}</a>
            <button type="button" class="svc-opt svc-opt-back" onclick="openFasilitasMain()"><span class="svc-opt-icon"><i class="bi bi-arrow-left"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Back</span></span></button>
          `;
          }

          function fasilitasItem(icon, text) {
          return fasilitasRow(icon, text, '');
          }
          </script>
          {{-- #================================ --}}

          <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#permohonanModal" style="--svc-accent:#A24638;--svc-tint:#F7E9E6;">
            <div class="svc-card-icon"><i class="bi bi-file-code"></i></div>
            <div class="svc-card-title">Support Request</div>
            <div class="svc-card-desc">Get technical support and assistance from the DevOps Support Desk.</div>
            <span class="svc-cta">View options</span>
          </div>
          {{-- #============= ORI CODE ============== --}}
          {{-- <!-- Permohonan Sokongan Modal --> --}}
          {{-- <div class="modal fade" id="permohonanModal" tabindex="-1"> --}}
          {{-- <div class="modal-dialog"> --}}
          {{-- <div class="modal-content"> --}}
          {{-- <div class="modal-header"> --}}
          {{-- <h5 class="modal-title">Support Request</h5> --}}
          {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
          {{-- </div> --}}
          {{-- <div class="modal-body"> --}}
          {{-- <!-- DSD - DevOps Service Desk --> --}}
          {{-- <a href="https://mesh.moe.gov.bn/dsd"> --}}
          {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
          {{-- <div class="card-body" style="padding: 10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-headset"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size: 22px;">DSS</h6> --}}
          {{-- <span>DevOps Support Service</span> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </a> --}}

          {{-- <!-- DRF - DevOps Request Form --> --}}
          {{-- <a href="https://mesh.moe.gov.bn/drf"> --}}
          {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
          {{-- <div class="card-body" style="padding: 10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-gear-wide-connected"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size: 22px;">DRF</h6> --}}
          {{-- <span>DevOps Request Form</span> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </a> --}}

          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div><!-- End Permohonan Sokongan Modal--> --}}
          {{-- #================================ --}}
          {{-- Modernised Support Request popup (5 Nov 2026): same two links as before. --}}
          <!-- Permohonan Sokongan Modal -->
          <div class="modal fade svc-modal" id="permohonanModal" tabindex="-1" style="--svc-accent:#A24638;--svc-tint:#F7E9E6;">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <div class="svc-mh-icon"><i class="bi bi-file-code-fill"></i></div>
                  <div class="svc-mh-text">
                    <h5 class="modal-title">Support Request</h5>
                    <div class="svc-mh-sub">Technical support from the DevOps Support Desk.</div>
                  </div>
                  <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
                </div>
                <div class="modal-body">
                  <!-- DSD - DevOps Service Desk -->
                  <a class="svc-opt" href="https://mesh.moe.gov.bn/dsd"><span class="svc-opt-icon"><i class="bi bi-headset"></i></span><span class="svc-opt-text"><span class="svc-opt-title">DSS</span><span class="svc-opt-desc">DevOps Support Service</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                  <!-- DRF - DevOps Request Form -->
                  <a class="svc-opt" href="https://mesh.moe.gov.bn/drf"><span class="svc-opt-icon"><i class="bi bi-gear-wide-connected"></i></span><span class="svc-opt-text"><span class="svc-opt-title">DRF</span><span class="svc-opt-desc">DevOps Request Form</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                </div>
              </div>
            </div>
          </div><!-- End Permohonan Sokongan Modal-->
          {{-- #================================ --}}

          <!--Permohonan Peranan Akses -->
          <a class="svc-card" href="https://mesh.moe.gov.bn/borangpermohonanperanan" style="--svc-accent:#A24638;--svc-tint:#F7E9E6;">
            <div class="svc-card-icon"><i class="bi bi-person-square"></i></div>
            <div class="svc-card-title">Role Access</div>
            <div class="svc-card-desc">Request or review the MESH roles and permission levels assigned to your account.</div>
            <span class="svc-cta">Open</span>
          </a>

        </div>
      </div>

    </section>

    <script>
    // Services search — same behaviour as servicesdashboard.blade.php
    (function(){
      var cats = Array.from(document.querySelectorAll('#svcAllServicesList .svc-category'));
      var input = document.getElementById('svcSearchInput');
      if (input) {
        input.addEventListener('input', function(){
          var q = input.value.trim().toUpperCase();
          cats.forEach(function(cat){
            var any = false;
            Array.from(cat.querySelectorAll('.svc-card')).forEach(function(card){
              var match = !q || card.innerText.toUpperCase().includes(q);
              card.hidden = !match;
              if (match) any = true;
            });
            cat.hidden = !any;
          });
        });
      }
    })();

    </script>

{{-- live code below --}}


{{-- =============== NISAH =============== --}}
{{-- Homepage services (search + all categories, cards and popups), moved out of home.blade.php (29 Sept 2026) so --}}
{{-- MESH Home and PDMS Home share one copy. Needs $totalEmemoTindakan from the controller (HomeController::ememoActionCount). --}}
{{-- Styles are in inc/home-greeting.blade.php, so include that first. --}}
{{-- =============================================== --}}
    {{-- #========== NEWLY ADDED ============ --}}
    {{-- Popup design (5 Nov 2026, same "Design A: Row list" as the Super Admin popups). Kept here so the home page only needs this file. --}}
    <style>
  /* #========== NEWLY ADDED ============ */
  /* Modernised submenu modals (5 Nov 2026, "Design A: Row list"): Attendance Data (dkModal), Student & Pengawas
     (studentPengawasModal) and CMS (inventoryModal). D Flow (eminitModal) is not changed.
     Hover: light mode = pale blue row + blue left bar, black bold text; dark mode = purple row + gold left bar, gold text. */
  .svc-modal .modal-content{ border:1px solid #e6e9f2; border-radius:16px; overflow:hidden; box-shadow:0 24px 60px rgba(28,25,52,.28); }
  .svc-modal .modal-header{ display:flex; align-items:center; gap:12px; padding:18px 20px; border-bottom:1px solid #eef0f6; }
  .svc-modal .svc-mh-icon{ width:42px; height:42px; border-radius:11px; flex-shrink:0; background:var(--svc-accent,#4154f1); color:#fff; display:flex; align-items:center; justify-content:center; font-size:19px; }
  .svc-modal .svc-mh-text{ flex:1; min-width:0; }
  .svc-modal .modal-title{ margin:0; font-size:17px; font-weight:700; color:#1c1934; line-height:1.25; }
  .svc-modal .svc-mh-sub{ font-size:12.5px; color:#5b6188; margin-top:2px; }
  .svc-modal .btn-close.svc-close{ width:34px; height:34px; border-radius:10px; border:0; background:transparent none; color:#5b6188; display:grid; place-items:center; opacity:1; padding:0; margin:0; font-size:15px; box-shadow:none; filter:none; }
  .svc-modal .btn-close.svc-close:hover{ background:#f1f2f8; color:#1c1934; }
  .svc-modal .modal-body{ padding:14px; display:flex; flex-direction:column; gap:8px; }
  .svc-opt{ display:flex; align-items:center; gap:14px; padding:12px 14px; border:1px solid #e6e9f2; border-radius:12px; background:#fff; color:inherit; text-decoration:none; transition:border-color .15s ease, box-shadow .15s ease, background-color .15s ease; }
  .svc-opt:hover{ border-color:#cdd8fb; background:#eaf0ff; box-shadow:inset 4px 0 0 #4154f1; color:inherit; text-decoration:none; }
  .svc-opt-icon{ width:38px; height:38px; border-radius:10px; flex-shrink:0; background:var(--svc-tint,#eef0fb); color:var(--svc-accent,#4154f1); display:flex; align-items:center; justify-content:center; font-size:17px; }
  .svc-opt:hover .svc-opt-icon{ background:transparent; color:#4154f1; }
  .svc-opt-text{ flex:1; min-width:0; }
  .svc-opt-title{ display:block; font-size:14.5px; font-weight:600; color:#1c1934; line-height:1.3; }
  .svc-opt:hover .svc-opt-title{ font-weight:700; color:#1c1934; }
  .svc-opt-desc{ display:block; font-size:12.5px; color:#5b6188; margin-top:1px; }
  .svc-opt-go{ color:#9aa0bd; font-size:15px; flex-shrink:0; transition:transform .15s ease, color .15s ease; }
  .svc-opt:hover .svc-opt-go{ color:#4154f1; transform:translateX(2px); }

  /* dark mode (Home page theme, purple/gold) */
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-modal .modal-content{ background:#1c1340; border-color:#3a2768; box-shadow:0 24px 60px rgba(0,0,0,.55); }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-modal .modal-header{ border-color:#3a2768; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-modal .svc-mh-icon{ background:#6d4bc4; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-modal .modal-title{ color:#f3c35f; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-modal .svc-mh-sub{ color:#9aa2bd; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-modal .btn-close.svc-close{ color:#9aa2bd; filter:none; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-modal .btn-close.svc-close:hover{ background:#2a1d57; color:#f5f3ff; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt{ background:#140d30; border-color:#3a2768; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt:hover{ background:#3a2f5c; border-color:#3a2f5c; box-shadow:inset 4px 0 0 #f3c35f; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt-icon{ background:#2a2050; color:#c4b5fd; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt:hover .svc-opt-icon{ background:transparent; color:#fff; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt-title{ color:#e8eaf4; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt:hover .svc-opt-title{ color:#f3c35f; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt-desc{ color:#9aa2bd; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt-go{ color:#6f6a95; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt:hover .svc-opt-go{ color:#f3c35f; }
  /* #================================ */
  /* #========== NEWLY ADDED ============ */
  /* D Flow modal (eminitModal) added to the same design, 5 Nov 2026: gold count pill for "Assigned of D Flow" */
  .svc-opt-badge{ min-width:28px; height:24px; padding:0 9px; border-radius:999px; background:#f0b429; color:#1c1934; font-size:12.5px; font-weight:700; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt-badge{ background:#f3c35f; color:#1c1340; }
  /* #================================ */
  /* #========== NEWLY ADDED ============ */
  /* D Flow: "Create D Flow" and "Assigned of D Flow" keep their original always-on blue highlight
     (light blue #EAF1FB, border #1F4E78, navy left bar #012970). Hovering still shows the new hover look. */
  .svc-opt.svc-opt-mark{ background:#EAF1FB; border-color:#1F4E78; box-shadow:inset 4px 0 0 #012970; }
  .svc-opt.svc-opt-mark .svc-opt-icon{ background:#EAF1FB; }
  .svc-opt.svc-opt-mark:hover{ background:#eaf0ff; border-color:#cdd8fb; box-shadow:inset 4px 0 0 #4154f1; }
  .svc-opt.svc-opt-mark:hover .svc-opt-icon{ background:transparent; }
  /* dark mode: the same highlight in a deep blue that sits on the purple card */
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt.svc-opt-mark{ background:#182457; border-color:#2f4c9a; box-shadow:inset 4px 0 0 #6f9bff; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt.svc-opt-mark .svc-opt-icon{ background:#22306a; color:#c4d3ff; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt.svc-opt-mark:hover{ background:#3a2f5c; border-color:#3a2f5c; box-shadow:inset 4px 0 0 #f3c35f; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt.svc-opt-mark:hover .svc-opt-icon{ background:transparent; color:#fff; }
  /* #================================ */
  /* #========== NEWLY ADDED ============ */
  /* Home page extras: "Coming soon" rows (not clickable, no hover) and the Back row in the Facility Booking popup */
  .svc-opt.svc-opt-disabled{ opacity:.55; cursor:not-allowed; position:relative; }
  .svc-opt.svc-opt-disabled:hover{ border-color:#e6e9f2; background:#fff; box-shadow:none; }
  .svc-opt.svc-opt-disabled:hover .svc-opt-title{ font-weight:600; color:#1c1934; }
  .svc-opt.svc-opt-disabled:hover .svc-opt-icon{ background:var(--svc-tint,#eef0fb); color:var(--svc-accent,#4154f1); }
  .svc-opt-soon{ font-size:11px; font-weight:700; letter-spacing:.04em; text-transform:uppercase; color:#8a90ad; flex-shrink:0; }
  .svc-opt.svc-opt-back{ background:transparent; border-style:dashed; }
  .svc-opt, .svc-opt:hover{ text-decoration:none; }
  button.svc-opt{ width:100%; text-align:left; font:inherit; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt.svc-opt-disabled:hover{ background:#140d30; border-color:#3a2768; box-shadow:none; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt.svc-opt-disabled:hover .svc-opt-title{ color:#e8eaf4; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt.svc-opt-disabled:hover .svc-opt-icon{ background:#2a2050; color:#c4b5fd; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt-soon{ color:#8b83b8; }
  html[data-mesh-theme="dark"] body.mesh-dark-ready .svc-opt.svc-opt-back{ background:transparent; }
  /* #================================ */
    </style>
    {{-- #================================ --}}
    {{-- ================= Services (same sections, cards and popups as servicesdashboard.blade.php) ================= --}}
    <div class="home-svc-head">
      <h2 class="home-svc-title">Services</h2>
      <div class="svc-search-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        <input id="svcSearchInput" type="text" autocomplete="off" placeholder="Search services" aria-label="Search services">
      </div>
    </div>

    <section class="svc-dashboard" id="svcAllServicesList">

      {{-- Category: Human Resource --}}
      <div class="svc-category">
        <div class="svc-cat-head" style="--svc-accent:#6656A3;">
          <i class="bi bi-person-badge"></i>
          <span class="svc-cat-title">Human Resource</span>
        </div>
        <div class="svc-grid">

          <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#ssmModal" style="--svc-accent:#6656A3;--svc-tint:#EFEBF8;">
            <div class="svc-card-icon"><i class="bi bi-briefcase"></i></div>
            <div class="svc-card-title">My SSM</div>
            <div class="svc-card-sub">Human Resource System</div>
            <div class="svc-card-desc">Manage and activate SSM accounts, update personal information and documents, and submit enquiries related to SSM services.</div>
            <span class="svc-cta">View options</span>
          </div>
          {{-- #============= ORI CODE ============== --}}
          {{-- <!-- My SSM Modal --> --}}
          {{-- <div class="modal fade" id="ssmModal" tabindex="-1"> --}}
          {{-- <div class="modal-dialog"> --}}
          {{-- <div class="modal-content"> --}}
          {{-- <div class="modal-header"> --}}
          {{-- <h5 class="modal-title">My SSM</h5> --}}
          {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
          {{-- </div> --}}
          {{-- <div class="modal-body"> --}}
          {{-- <a href="{{ route('ssms.ssm.index') }}"> --}}
          {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
          {{-- <div class="card-body" style="padding: 10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-briefcase"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size: 22px;">Activate SSM Account</h6> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </a> --}}

          {{-- <a href="https://mesh.moe.gov.bn/borangaduanssm"> --}}
          {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
          {{-- <div class="card-body" style="padding: 10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-chat-right-dots-fill"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size: 22px;">SSM Enquiries</h6> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </a> --}}
          {{-- <!-- Cuti - Non-clickable, Coming Soon --> --}}
          {{-- <div class="card info-card sales-card coming-soon-card" style="padding: 0px; border: 1px solid grey; margin-bottom: 20px; opacity: 0.6; cursor: not-allowed; position: relative;"> --}}
          {{-- <div class="card-body" style="padding: 10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-calendar-week"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size: 22px;">Leave</h6> --}}
          {{-- <span>Coming Soon</span> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- <span class="custom-tooltip">Coming soon!</span> --}}
          {{-- </div> --}}

          {{-- <!-- Memangku - Non-clickable, Coming Soon --> --}}
          {{-- <div class="card info-card sales-card coming-soon-card" style="padding: 0px; border: 1px solid grey; margin-bottom: 20px; opacity: 0.6; cursor: not-allowed; position: relative;"> --}}
          {{-- <div class="card-body" style="padding: 10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-diagram-2"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size: 22px;">Acting</h6> --}}
          {{-- <span>Coming Soon</span> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- <span class="custom-tooltip">Coming soon!</span> --}}
          {{-- </div> --}}

          {{-- <!-- Bersara - Non-clickable, Coming Soon --> --}}
          {{-- <div class="card info-card sales-card coming-soon-card" style="padding: 0px; border: 1px solid grey; margin-bottom: 20px; opacity: 0.6; cursor: not-allowed; position: relative;"> --}}
          {{-- <div class="card-body" style="padding: 10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-calendar-event"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size: 22px;">Retirement</h6> --}}
          {{-- <span>Coming Soon</span> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- <span class="custom-tooltip">Coming soon!</span> --}}
          {{-- </div> --}}

          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div><!-- End My SSM Modal--> --}}
          {{-- #================================ --}}
          {{-- Modernised My SSM popup (5 Nov 2026): same links and "Coming soon" items as before. --}}
          <!-- My SSM Modal -->
          <div class="modal fade svc-modal" id="ssmModal" tabindex="-1" style="--svc-accent:#6656A3;--svc-tint:#EFEBF8;">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <div class="svc-mh-icon"><i class="bi bi-briefcase-fill"></i></div>
                  <div class="svc-mh-text">
                    <h5 class="modal-title">My SSM</h5>
                    <div class="svc-mh-sub">Human Resource System</div>
                  </div>
                  <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
                </div>
                <div class="modal-body">
                  <a class="svc-opt" href="{{ route('ssms.ssm.index') }}"><span class="svc-opt-icon"><i class="bi bi-briefcase"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Activate SSM Account</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                  <a class="svc-opt" href="https://mesh.moe.gov.bn/borangaduanssm"><span class="svc-opt-icon"><i class="bi bi-chat-right-dots-fill"></i></span><span class="svc-opt-text"><span class="svc-opt-title">SSM Enquiries</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                  <div class="svc-opt svc-opt-disabled coming-soon-card" aria-disabled="true"><span class="svc-opt-icon"><i class="bi bi-calendar-week"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Leave</span><span class="svc-opt-desc">Coming Soon</span></span><span class="svc-opt-soon">Soon</span><span class="custom-tooltip">Coming soon!</span></div>
                  <div class="svc-opt svc-opt-disabled coming-soon-card" aria-disabled="true"><span class="svc-opt-icon"><i class="bi bi-diagram-2"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Acting</span><span class="svc-opt-desc">Coming Soon</span></span><span class="svc-opt-soon">Soon</span><span class="custom-tooltip">Coming soon!</span></div>
                  <div class="svc-opt svc-opt-disabled coming-soon-card" aria-disabled="true"><span class="svc-opt-icon"><i class="bi bi-calendar-event"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Retirement</span><span class="svc-opt-desc">Coming Soon</span></span><span class="svc-opt-soon">Soon</span><span class="custom-tooltip">Coming soon!</span></div>
                </div>
              </div>
            </div>
          </div><!-- End My SSM Modal-->
          {{-- #================================ --}}

        </div>
      </div>

      {{-- Category: Communication & Notifications --}}
      <div class="svc-category">
        <div class="svc-cat-head" style="--svc-accent:#1F7A8C;">
          <i class="bi bi-megaphone"></i>
          <span class="svc-cat-title">Communication & Notifications</span>
        </div>
        <div class="svc-grid">

          @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ONS_USER')))
            <a class="svc-card" href="{{ route('onlinenotifications.onlinenotification.indexuser') }}" style="--svc-accent:#1F7A8C;--svc-tint:#E7F4F5;">
              <div class="svc-card-icon"><i class="bi bi-phone-vibrate"></i></div>
              <div class="svc-card-title">MNS</div>
              <div class="svc-card-sub">MESH Notification Service</div>
              <div class="svc-card-desc">Broadcast official messages and documents to multiple recipients simultaneously via WhatsApp using the WhatsApp API.</div>
              <span class="svc-cta">Open</span>
            </a>
          @else
            <div class="svc-card svc-card--disabled" style="--svc-accent:#1F7A8C;--svc-tint:#E7F4F5;">
              <div class="svc-card-icon"><i class="bi bi-phone-vibrate"></i></div>
              <div class="svc-card-title">MNS</div>
              <div class="svc-card-sub">MESH Notification Service</div>
              <div class="svc-card-desc">Broadcast official messages and documents to multiple recipients simultaneously via WhatsApp using the WhatsApp API.</div>
              <span class="svc-cta">Open</span>
              <span class="svc-card-tooltip">Access required</span>
            </div>
          @endif

          <a class="svc-card" href="{{ route('linkup.index') }}" style="--svc-accent:#1F7A8C;--svc-tint:#E7F4F5;">
            <div class="svc-card-icon"><i class="bi bi-link-45deg"></i></div>
            <div class="svc-card-title">MLS</div>
            <div class="svc-card-sub">MESH Link Sharing</div>
            <div class="svc-card-desc">Generate shortened links and QR codes for easy sharing and reference.</div>
            <span class="svc-cta">Open</span>
          </a>
          {{-- =============== NISAH =============== --}}
          {{-- FSD (File Sharing Drive = F.S.M), same card as on the live server: moved from the sidebar to Services (Sept 2026) --}}
          <a class="svc-card" href="{{ route('fsm.fsm.index') }}" style="--svc-accent:#1F7A8C;--svc-tint:#E7F4F5;">
            <div class="svc-card-icon"><i class="bi bi-link-45deg"></i></div>
            <div class="svc-card-title">FSD</div>
            <div class="svc-card-sub">File Sharing Drive</div>
            <div class="svc-card-desc">Upload, organize and share files and folders.</div>
            <span class="svc-cta">Open</span>
          </a>
          {{-- =============================================== --}}

        </div>
      </div>

      {{-- Category: Attendance & Events --}}
      <div class="svc-category">
        <div class="svc-cat-head" style="--svc-accent:#B9762E;">
          <i class="bi bi-calendar-check"></i>
          <span class="svc-cat-title">Attendance & Events</span>
        </div>
        <div class="svc-grid">

          <a class="svc-card" href="https://mesh.moe.gov.bn/moeevent" style="--svc-accent:#B9762E;--svc-tint:#F8EEE1;">
            <div class="svc-card-icon"><i class="bi bi-calendar-event-fill"></i></div>
            <div class="svc-card-title">MEA</div>
            <div class="svc-card-sub">MESH Event Attendance</div>
            <div class="svc-card-desc">Manage attendance for Ministry activities, including participant check-in and attendance records for meetings, discussions, training sessions, and other official activities.</div>
            <span class="svc-cta">Open</span>
          </a>

          <a class="svc-card" href="{{ route('slipkehadiran') }}" style="--svc-accent:#B9762E;--svc-tint:#F8EEE1;">
            <div class="svc-card-icon"><i class="bi bi-people-fill"></i></div>
            <div class="svc-card-title">MAS</div>
            <div class="svc-card-sub">MESH Attendance Slip</div>
            <div class="svc-card-desc">Attendance slips for Ministry events and training sessions.</div>
            <span class="svc-cta">Open</span>
          </a>

          <a class="svc-card" href="https://mesh.moe.gov.bn/Q&A" style="--svc-accent:#B9762E;--svc-tint:#F8EEE1;">
            <div class="svc-card-icon"><i class="bi bi-file-text"></i></div>
            <div class="svc-card-title">Q&A</div>
            <div class="svc-card-sub">Q&A Service</div>
            <div class="svc-card-desc">Submit questions anonymously for training or event purposes.</div>
            <span class="svc-cta">Open</span>
          </a>

        </div>
      </div>

      {{-- Category: Operations --}}
      <div class="svc-category">
        <div class="svc-cat-head" style="--svc-accent:#3B7A55;">
          <i class="bi bi-mortarboard"></i>
          <span class="svc-cat-title">Operations</span>
        </div>
        <div class="svc-grid">

          <a class="svc-card" href="{{ route('cddinventory.cddinventory.index') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
            <div class="svc-card-icon"><i class="bi bi-bookmark-star-fill"></i></div>
            <div class="svc-card-title">CMS</div>
            <div class="svc-card-sub">Curriculum Materials Service</div>
            <div class="svc-card-desc">Manage applications and services related to curriculum materials.</div>
            <span class="svc-cta">Open</span>
          </a>

          <a class="svc-card" href="{{ route('cca.cca.index') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
            <div class="svc-card-icon"><i class="bi bi-trophy"></i></div>
            <div class="svc-card-title">CCAM</div>
            <div class="svc-card-sub">Co-Curriculum Activities Management</div>
            <div class="svc-card-desc">Manage and coordinate co-curricular activities.</div>
            <span class="svc-cta">Open</span>
          </a>

          <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#emaModal" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
            @if (($totalEmemoTindakan ?? 0) > 0)
              <span class="home-svc-badge" title="D Flow waiting for your action">{{ $totalEmemoTindakan }} to act</span>
            @endif
            <div class="svc-card-icon"><i class="bi bi-envelope-paper"></i></div>
            <div class="svc-card-title">
              D Flow
              @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_EMINITADMIN')))
              <span class="badge rounded-pill" style="background-color:#1F4E78; color:#fff; font-size:11px; padding:3px 9px; vertical-align:middle;">
                <i class="bi bi-shield-lock-fill me-1"></i>Admin
              </span>
              @endif
            </div>
            <div class="svc-card-sub">Documentation Flow</div>
            <div class="svc-card-desc">Create, track, and action official e-memos routed to your department.</div>
            <span class="svc-cta">View options</span>
          </div>
          {{-- #============= ORI CODE ============== --}}
          {{-- <!-- EMA Modal --> --}}
          {{-- <div class="modal fade" id="emaModal" tabindex="-1"> --}}
          {{-- <div class="modal-dialog"> --}}
          {{-- <div class="modal-content"> --}}
          {{-- <div class="modal-header"> --}}
          {{-- <h5 class="modal-title">D Flow Action</h5> --}}{{-- NISAH: renamed from "EMA - E-Memo Action" to match live --}}
          {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
          {{-- </div> --}}
          {{-- <div class="modal-body"> --}}
          {{-- @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_EMINITADMIN'))) --}}
          {{-- <div class="card info-card sales-card" style="padding:0; border:1px solid blue; margin-bottom:20px; cursor:pointer;" onclick="window.location.href='{{ route('eminit.eminit.indexeminitadmin') }}'"> --}}
          {{-- <div class="card-body" style="padding:10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-card-heading"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size:22px;">List of D Flow</h6> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}

          {{-- <div class="card info-card sales-card" style="padding:0; border:1px solid #1F4E78; border-left:4px solid #012970; margin-bottom:20px; background-color:#EAF1FB;" onclick="window.location.href='{{ route('eminit.eminit.indexeminit') }}'"> --}}
          {{-- <div class="card-body" style="padding:10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-journal-text"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size:22px;">Create D Flow</h6> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}

          {{-- <div class="card info-card sales-card" style="padding:0; border:1px solid #1F4E78; border-left:4px solid #012970; margin-bottom:20px; background-color:#EAF1FB;" onclick="window.location.href='{{ route('eminit.eminit.indexeminitaction') }}'"> --}}
          {{-- <div class="card-body" style="padding:10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-check-circle"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <div style="display:flex; align-items:center; gap:10px;"> --}}
          {{-- <h6 style="font-size:22px; margin:0;">D Flow (Action)</h6> --}}
          {{-- <h6 style=" --}}
          {{-- font-size:26px; --}}
          {{-- display:inline-block; --}}
          {{-- background-color:#FFD700; --}}
          {{-- color:white; --}}
          {{-- width:50px; --}}
          {{-- height:50px; --}}
          {{-- line-height:50px; --}}
          {{-- text-align:center; --}}
          {{-- border-radius:50%; --}}
          {{-- font-weight:bold; --}}
          {{-- margin:0; --}}
          {{-- "> --}}
          {{-- {{ $totalEmemoTindakan ?? 0 }} --}}
          {{-- </h6> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}

          {{-- <div class="card info-card sales-card" style="padding:0; border:1px solid blue; margin-bottom:20px; cursor:pointer;" onclick="window.location.href='{{ route('adminsettings.adminsettingsdashboard') }}'"> --}}
          {{-- <div class="card-body" style="padding:10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-gear-fill"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size:22px;">Settings</h6> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- @else --}}
          {{-- @if (Auth::check() && Auth::user()->hasRole('ROLE_CREATE_EMEMO')) --}}
          {{-- <div class="card info-card sales-card" style="padding:0; border:1px solid blue; margin-bottom:20px; cursor:pointer;" onclick="window.location.href='{{ route('eminit.eminit.indexeminit') }}'"> --}}
          {{-- <div class="card-body" style="padding:10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-journal-text"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size:22px;">Create D Flow</h6> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- @endif --}}
          {{-- <div class="card info-card sales-card" style="padding:0; border:1px solid blue; margin-bottom:20px; cursor:pointer;" onclick="window.location.href='{{ route('eminit.eminit.indexeminitaction') }}'"> --}}
          {{-- <div class="card-body" style="padding:10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-check-circle"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size:22px;">D Flow Action</h6> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- @endif --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div><!-- End EMA Modal --> --}}
          {{-- #================================ --}}
          {{-- Modernised D Flow popup (5 Nov 2026): same role checks and links as before (the old cards used onclick; these are links). --}}
          {{-- "Create D Flow" and "D Flow (Action)" keep their original always-on blue highlight (svc-opt-mark) in the admin view. --}}
          <!-- EMA Modal -->
          <div class="modal fade svc-modal" id="emaModal" tabindex="-1" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <div class="svc-mh-icon"><i class="bi bi-envelope-paper-fill"></i></div>
                  <div class="svc-mh-text">
                    <h5 class="modal-title">D Flow Action</h5>
                    <div class="svc-mh-sub">Documentation Flow: create, track, and action official e-memos.</div>
                  </div>
                  <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
                </div>
                <div class="modal-body">
                  @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_EMINITADMIN')))
                  <a class="svc-opt" href="{{ route('eminit.eminit.indexeminitadmin') }}"><span class="svc-opt-icon"><i class="bi bi-card-heading"></i></span><span class="svc-opt-text"><span class="svc-opt-title">List of D Flow</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                  <a class="svc-opt svc-opt-mark" href="{{ route('eminit.eminit.indexeminit') }}"><span class="svc-opt-icon"><i class="bi bi-journal-text"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Create D Flow</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                  <a class="svc-opt svc-opt-mark" href="{{ route('eminit.eminit.indexeminitaction') }}"><span class="svc-opt-icon"><i class="bi bi-check-circle"></i></span><span class="svc-opt-text"><span class="svc-opt-title">D Flow (Action)</span></span><span class="svc-opt-badge" title="Waiting for your action">{{ $totalEmemoTindakan ?? 0 }}</span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                  <a class="svc-opt" href="{{ route('adminsettings.adminsettingsdashboard') }}"><span class="svc-opt-icon"><i class="bi bi-gear-fill"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Settings</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                  @else
                  @if (Auth::check() && Auth::user()->hasRole('ROLE_CREATE_EMEMO'))
                  <a class="svc-opt" href="{{ route('eminit.eminit.indexeminit') }}"><span class="svc-opt-icon"><i class="bi bi-journal-text"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Create D Flow</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                  @endif
                  <a class="svc-opt" href="{{ route('eminit.eminit.indexeminitaction') }}"><span class="svc-opt-icon"><i class="bi bi-check-circle"></i></span><span class="svc-opt-text"><span class="svc-opt-title">D Flow Action</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                  @endif
                </div>
              </div>
            </div>
          </div><!-- End EMA Modal -->
          {{-- #================================ --}}

          <!-- Deep-link support: ?open=EMT opens the EMA modal directly -->
          <script>
          document.addEventListener('DOMContentLoaded', function () {
              const params = new URLSearchParams(window.location.search);
              const open = params.get('open');

              if (open === 'EMT') {
                  const modalElement = document.getElementById('emaModal');
                  const modal = new bootstrap.Modal(modalElement);
                  modal.show();
              }
          });
          </script>

        </div>
      </div>

      {{-- Category: Facilities & Support --}}
      <div class="svc-category">
        <div class="svc-cat-head" style="--svc-accent:#A24638;">
          <i class="bi bi-tools"></i>
          <span class="svc-cat-title">Facilities & Support</span>
        </div>
        <div class="svc-grid">

          <div class="svc-card" type="button" onclick="openFasilitasMain()" style="--svc-accent:#A24638;--svc-tint:#F7E9E6;">
            <div class="svc-card-icon"><i class="bi bi-door-open"></i></div>
            <div class="svc-card-title">Facility Booking Management</div>
            <div class="svc-card-desc">Reserve meeting and syndicate rooms within the Ministry of Education for internal meetings and activities.</div>
            <span class="svc-cta">View options</span>
          </div>

          {{-- #============= ORI CODE ============== --}}
          {{-- <!-- MODAL --> --}}
          {{-- <div class="modal fade" id="fasilitasModal" tabindex="-1"> --}}
          {{-- <div class="modal-dialog"> --}}
          {{-- <div class="modal-content"> --}}

          {{-- <div class="modal-header"> --}}
          {{-- <h5 class="modal-title" id="fasilitasTitle"> --}}
          {{-- Facility Booking Management --}}
          {{-- </h5> --}}
          {{-- <button type="button" class="btn-close" data-bs-dismiss="modal"></button> --}}
          {{-- </div> --}}

          {{-- <div class="modal-body" id="fasilitasBody"> --}}
          {{-- <!-- Dynamic --> --}}
          {{-- </div> --}}

          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}

          {{-- <!-- SCRIPT --> --}}
          {{-- <script> --}}
          {{-- function openFasilitasMain() { --}}

          {{-- document.getElementById('fasilitasTitle').innerText = --}}
          {{-- 'Facility Booking Management'; --}}

          {{-- document.getElementById('fasilitasBody').innerHTML = ` --}}
          {{-- <div class="card info-card sales-card mb-3" --}}
          {{-- style="padding:0; border:1px solid blue; cursor:pointer;" --}}
          {{-- onclick="openTBM()"> --}}
          {{-- <div class="card-body" style="padding:10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-door-open"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size:22px;">MRB</h6> --}}
          {{-- <span>Meeting Room Booking</span> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}

          {{-- <a href="{{ route('bookings.booking.home') }}" style="text-decoration:none;"> --}}
          {{-- <div class="card info-card sales-card" --}}
          {{-- style="padding:0; border:1px solid blue;"> --}}
          {{-- <div class="card-body" style="padding:10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-door-closed"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size:22px;">SRB</h6> --}}
          {{-- <span>Syndicate Room Booking</span> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </a> --}}
          {{-- `; --}}

          {{-- new bootstrap.Modal(document.getElementById('fasilitasModal')).show(); --}}
          {{-- } --}}

          {{-- function openTBM() { --}}

          {{-- document.getElementById('fasilitasTitle').innerText = --}}
          {{-- 'MRB - Meeting Room Booking'; --}}

          {{-- document.getElementById('fasilitasBody').innerHTML = ` --}}
          {{-- <a href="{{ route('adminbooking.searchroomadmin') }}" style="text-decoration:none;"> --}}
          {{-- ${fasilitasItem('bi-search','Search Room Availability')} --}}
          {{-- </a> --}}

          {{-- <a href="{{ route('adminbooking.systemcalendaradmin') }}" style="text-decoration:none;"> --}}
          {{-- ${fasilitasItem('bi-calendar','Calendar')} --}}
          {{-- </a> --}}

          {{-- <a href="{{ route('adminbooking.booking.indexadmin') }}" style="text-decoration:none;"> --}}
          {{-- ${fasilitasItem('bi-calendar-check','Booking')} --}}
          {{-- </a> --}}

          {{-- <a href="{{ route('adminbooking.rooms.index') }}" style="text-decoration:none;"> --}}
          {{-- ${fasilitasItem('bi-door-open','Room')} --}}
          {{-- </a> --}}

          {{-- <button class="btn btn-secondary mt-2" onclick="openFasilitasMain()"> --}}
          {{-- Back --}}
          {{-- </button> --}}
          {{-- `; --}}
          {{-- } --}}

          {{-- function fasilitasItem(icon, text) { --}}
          {{-- return ` --}}
          {{-- <div class="card info-card sales-card mb-3" --}}
          {{-- style="padding:0; border:1px solid blue;"> --}}
          {{-- <div class="card-body" style="padding:10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi ${icon}"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size:18px;">${text}</h6> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- `; --}}
          {{-- } --}}
          {{-- </script> --}}
          {{-- #================================ --}}
          {{-- Modernised Facility Booking popup (5 Nov 2026): same two screens (main -> MRB) and links as before, drawn as rows. --}}
          <!-- MODAL -->
          <div class="modal fade svc-modal" id="fasilitasModal" tabindex="-1" style="--svc-accent:#A24638;--svc-tint:#F7E9E6;">
          <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                  <div class="svc-mh-icon"><i class="bi bi-door-open-fill"></i></div>
                  <div class="svc-mh-text">
                    <h5 class="modal-title" id="fasilitasTitle">Facility Booking Management</h5>
                    <div class="svc-mh-sub">Meeting and syndicate room booking.</div>
                  </div>
                  <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
                </div>

              <div class="modal-body" id="fasilitasBody">
                <!-- Dynamic -->
              </div>

            </div>
          </div>
          </div>

          <!-- SCRIPT -->
          <script>
          function fasilitasRow(icon, title, desc, extra) {
          return `<span class="svc-opt-icon"><i class="bi ${icon}"></i></span><span class="svc-opt-text"><span class="svc-opt-title">${title}</span>`
            + (desc ? `<span class="svc-opt-desc">${desc}</span>` : '') + `</span>${extra || ''}<i class="bi bi-chevron-right svc-opt-go"></i>`;
          }

          function openFasilitasMain() {

          document.getElementById('fasilitasTitle').innerText =
            'Facility Booking Management';

          document.getElementById('fasilitasBody').innerHTML = `
            <div class="svc-opt" role="button" tabindex="0" style="cursor:pointer;" onclick="openTBM()">${fasilitasRow('bi-door-open', 'MRB', 'Meeting Room Booking')}</div>
            <a class="svc-opt" href="{{ route('bookings.booking.home') }}">${fasilitasRow('bi-door-closed', 'SRB', 'Syndicate Room Booking')}</a>
          `;

          // #============= ORI CODE ==============
          // bootstrap.Modal.getOrCreateInstance(document.getElementById('fasilitasModal')).show();
          // #================================
          // (5 Nov 2026) the page's last Bootstrap is 4.1.1, which has no getOrCreateInstance (the popup did not open):
          // use it when it exists, otherwise the original "new bootstrap.Modal(...)"
          var fasilitasEl = document.getElementById('fasilitasModal');
          (bootstrap.Modal.getOrCreateInstance ? bootstrap.Modal.getOrCreateInstance(fasilitasEl) : new bootstrap.Modal(fasilitasEl)).show();
          // #================================
          }

          function openTBM() {

          document.getElementById('fasilitasTitle').innerText =
            'MRB - Meeting Room Booking';

          document.getElementById('fasilitasBody').innerHTML = `
            <a class="svc-opt" href="{{ route('adminbooking.searchroomadmin') }}">${fasilitasItem('bi-search','Search Room Availability')}</a>
            <a class="svc-opt" href="{{ route('adminbooking.systemcalendaradmin') }}">${fasilitasItem('bi-calendar','Calendar')}</a>
            <a class="svc-opt" href="{{ route('adminbooking.booking.indexadmin') }}">${fasilitasItem('bi-calendar-check','Booking')}</a>
            <a class="svc-opt" href="{{ route('adminbooking.rooms.index') }}">${fasilitasItem('bi-door-open','Room')}</a>
            <button type="button" class="svc-opt svc-opt-back" onclick="openFasilitasMain()"><span class="svc-opt-icon"><i class="bi bi-arrow-left"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Back</span></span></button>
          `;
          }

          function fasilitasItem(icon, text) {
          return fasilitasRow(icon, text, '');
          }
          </script>
          {{-- #================================ --}}

          <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#permohonanModal" style="--svc-accent:#A24638;--svc-tint:#F7E9E6;">
            <div class="svc-card-icon"><i class="bi bi-file-code"></i></div>
            <div class="svc-card-title">Support Request</div>
            <div class="svc-card-desc">Get technical support and assistance from the DevOps Support Desk.</div>
            <span class="svc-cta">View options</span>
          </div>
          {{-- #============= ORI CODE ============== --}}
          {{-- <!-- Permohonan Sokongan Modal --> --}}
          {{-- <div class="modal fade" id="permohonanModal" tabindex="-1"> --}}
          {{-- <div class="modal-dialog"> --}}
          {{-- <div class="modal-content"> --}}
          {{-- <div class="modal-header"> --}}
          {{-- <h5 class="modal-title">Support Request</h5> --}}
          {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
          {{-- </div> --}}
          {{-- <div class="modal-body"> --}}
          {{-- <!-- DSD - DevOps Service Desk --> --}}
          {{-- <a href="https://mesh.moe.gov.bn/dsd"> --}}
          {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
          {{-- <div class="card-body" style="padding: 10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-headset"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size: 22px;">DSS</h6> --}}
          {{-- <span>DevOps Support Service</span> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </a> --}}

          {{-- <!-- DRF - DevOps Request Form --> --}}
          {{-- <a href="https://mesh.moe.gov.bn/drf"> --}}
          {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
          {{-- <div class="card-body" style="padding: 10px;"> --}}
          {{-- <div class="d-flex align-items-center"> --}}
          {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
          {{-- <i class="bi bi-gear-wide-connected"></i> --}}
          {{-- </div> --}}
          {{-- <div class="ps-3"> --}}
          {{-- <h6 style="font-size: 22px;">DRF</h6> --}}
          {{-- <span>DevOps Request Form</span> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </a> --}}

          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div> --}}
          {{-- </div><!-- End Permohonan Sokongan Modal--> --}}
          {{-- #================================ --}}
          {{-- Modernised Support Request popup (5 Nov 2026): same two links as before. --}}
          <!-- Permohonan Sokongan Modal -->
          <div class="modal fade svc-modal" id="permohonanModal" tabindex="-1" style="--svc-accent:#A24638;--svc-tint:#F7E9E6;">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <div class="svc-mh-icon"><i class="bi bi-file-code-fill"></i></div>
                  <div class="svc-mh-text">
                    <h5 class="modal-title">Support Request</h5>
                    <div class="svc-mh-sub">Technical support from the DevOps Support Desk.</div>
                  </div>
                  <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
                </div>
                <div class="modal-body">
                  <!-- DSD - DevOps Service Desk -->
                  <a class="svc-opt" href="https://mesh.moe.gov.bn/dsd"><span class="svc-opt-icon"><i class="bi bi-headset"></i></span><span class="svc-opt-text"><span class="svc-opt-title">DSS</span><span class="svc-opt-desc">DevOps Support Service</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                  <!-- DRF - DevOps Request Form -->
                  <a class="svc-opt" href="https://mesh.moe.gov.bn/drf"><span class="svc-opt-icon"><i class="bi bi-gear-wide-connected"></i></span><span class="svc-opt-text"><span class="svc-opt-title">DRF</span><span class="svc-opt-desc">DevOps Request Form</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                </div>
              </div>
            </div>
          </div><!-- End Permohonan Sokongan Modal-->
          {{-- #================================ --}}

          <!--Permohonan Peranan Akses -->
          <a class="svc-card" href="https://mesh.moe.gov.bn/borangpermohonanperanan" style="--svc-accent:#A24638;--svc-tint:#F7E9E6;">
            <div class="svc-card-icon"><i class="bi bi-person-square"></i></div>
            <div class="svc-card-title">Role Access</div>
            <div class="svc-card-desc">Request or review the MESH roles and permission levels assigned to your account.</div>
            <span class="svc-cta">Open</span>
          </a>

        </div>
      </div>

    </section>

    <script>
    // Services search — same behaviour as servicesdashboard.blade.php
    (function(){
      var cats = Array.from(document.querySelectorAll('#svcAllServicesList .svc-category'));
      var input = document.getElementById('svcSearchInput');
      if (input) {
        input.addEventListener('input', function(){
          var q = input.value.trim().toUpperCase();
          cats.forEach(function(cat){
            var any = false;
            Array.from(cat.querySelectorAll('.svc-card')).forEach(function(card){
              var match = !q || card.innerText.toUpperCase().includes(q);
              card.hidden = !match;
              if (match) any = true;
            });
            cat.hidden = !any;
          });
        });
      }
    })();

    </script>

{{-- #============= ORI CODE ============== --}}
{{-- {{ -- }} --}}
{{-- #================================ --}}
{{-- (5 Nov 2026) the line above was broken Blade (crashed the page with "unexpected token )"), so it is commented out; nothing replaces it --}}
{{-- #================================ --}}

