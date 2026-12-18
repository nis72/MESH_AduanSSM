@extends('layouts.app-all')

@section('title', 'Super Admin')

@section('content')

<style>
  /* ======= NEW services layout (svc- prefixed so it can't clash with
     admin.css's bare .card/.grid rules used everywhere else in the app) ======= */
  .svc-search-wrap{ position:relative; max-width:420px; margin:0 0 16px auto; }
  .svc-search-wrap input{
    width:100%; padding:11px 14px 11px 40px; border-radius:10px;
    border:1px solid #e6e9f2; background:#fff; font-size:14px; color:#1c1934;
    outline:none; transition:border-color .15s ease, box-shadow .15s ease;
  }
  .svc-search-wrap input:focus{ border-color:#1e40af; box-shadow:0 0 0 3px rgba(30,64,175,.1); }
  .svc-search-wrap svg{ position:absolute; left:13px; top:50%; transform:translateY(-50%); width:16px; height:16px; stroke:#5b6188; pointer-events:none; }

  .svc-dashboard{ margin-top:6px; }
  .svc-category{ margin-bottom:34px; }
  .svc-cat-head{
    display:flex; align-items:center; gap:10px;
    margin-bottom:16px; padding-left:13px; border-left:3px solid var(--svc-accent,#4154f1);
  }
  .svc-cat-head > i{ color:var(--svc-accent,#4154f1); font-size:18px; }
  .svc-cat-title{
    font-size:14px; font-weight:700; letter-spacing:.03em; text-transform:uppercase; color:#1c1934;
  }

  .svc-grid{ display:grid; grid-template-columns:repeat(auto-fill, minmax(260px, 1fr)); gap:14px; }

  .svc-card{
    background:#fff; border:1px solid #e6e9f2; border-radius:13px; padding:16px;
    display:flex; flex-direction:column; gap:10px; text-decoration:none; color:inherit;
    box-shadow:0 1px 3px rgba(30,64,175,.06);
    transition:box-shadow .15s ease, transform .12s ease;
  }
  .svc-card:hover{ box-shadow:0 10px 26px rgba(30,64,175,.18); transform:translateY(-2px); color:inherit; text-decoration:none; }
  .svc-card-icon{
    width:38px; height:38px; border-radius:10px; background:var(--svc-accent,#4154f1); color:#fff;
    display:flex; align-items:center; justify-content:center; font-size:17px;
  }
  .svc-card-title{ font-size:15.5px; font-weight:700; color:#1c1934; }
  .svc-card-sub{ font-size:12.5px; color:#5b6188; margin-top:-6px; }
  .svc-card-desc{ font-size:12.5px; color:#5b6188; line-height:1.55; flex:1; }
  .svc-cta{
    align-self:flex-start; font-size:12.5px; font-weight:600; color:var(--svc-accent,#4154f1);
    background:var(--svc-tint,#eef0fb); padding:6px 14px; border-radius:8px;
  }

  /* filtered-out state used by the search box below */
  .svc-card[hidden], .svc-category[hidden]{ display:none; }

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
</style>


  <?php
    $pagename = "Super_Admin_Dashboard";
  ?>

  <div class="pagetitle">
      <h1>Super Admin</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active">Super Admin</li>
        </ol>
      </nav>
    </div>

<div class="svc-search-wrap">
  <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
  <input id="svcSearchInput" type="text" autocomplete="off" placeholder="Search services">
</div>

  <section class="svc-dashboard" id="svcAllServicesList">

    {{-- Category: Human Resource --}}
    @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_SSM') || Auth::user()->hasRole('ROLE_ACT') || Auth::user()->hasRole('ROLE_PERJAWATAN') || Auth::user()->hasRole('ROLE_BAKI_CUTI')))
    <div class="svc-category">
      <div class="svc-cat-head" style="--svc-accent:#6656A3;">
        <i class="bi bi-person-badge"></i>
        <span class="svc-cat-title">Human Resource</span>
      </div>
      <div class="svc-grid">

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_SSM') || Auth::user()->hasRole('ROLE_ACT') || Auth::user()->hasRole('ROLE_PERJAWATAN') || Auth::user()->hasRole('ROLE_BAKI_CUTI'))
        <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#ssmInternalModal" style="--svc-accent:#6656A3;--svc-tint:#EFEBF8;">
          <div class="svc-card-icon"><i class="bi bi-briefcase-fill"></i></div>
          <div class="svc-card-title">My SSM</div>
          <div class="svc-card-desc">Manage and activate SSM accounts, update personal information and documents, and submit enquiries related to SSM services.</div>
          <span class="svc-cta">Open</span>
        </div>
        <!-- SSM Modal -->
        {{-- #============= ORI CODE ============== --}}
        {{-- <div class="modal fade" id="ssmInternalModal" tabindex="-1"> --}}
        {{-- <div class="modal-dialog"> --}}
        {{-- <div class="modal-content"> --}}
        {{-- <div class="modal-header"> --}}
        {{-- <h5 class="modal-title">My SSM</h5> --}}
        {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
        {{-- </div> --}}
        {{-- <div class="modal-body"> --}}

        {{-- @if (Auth::check()) --}}
        {{-- @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_SSM')) --}}
        {{-- <a href="{{ route('ssms.ssm.indexall') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-person-check"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Activate SSM Account</h6> --}}
        {{-- <span>Sistem Sumber Manusia</span> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="{{ route('ssmrequests.ssmrequest.indexall') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-person-plus"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">SSM Request Admin</h6> --}}
        {{-- <span>Sistem Sumber Manusia</span> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="{{ route('ssmrequests.ssmrequest.indexpermohonan') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-person-plus"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">SSM Application</h6> --}}
        {{-- <span>Sistem Sumber Manusia</span> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}
        {{-- @endif --}}
        {{-- @endif --}}

        {{-- <!-- INFO SUBMENU --> --}}
        {{-- @if (Auth::check()) --}}
        {{-- @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ACT') || Auth::user()->hasRole('ROLE_BAKI_CUTI')) --}}
        {{-- <div type="button" data-bs-toggle="modal" data-bs-target="#infoModal"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px; cursor: pointer;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-info-lg"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Information</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- @endif --}}
        {{-- @endif --}}

        {{-- <!-- EMPLOYEE MOVEMENT --> --}}
        {{-- @if (Auth::check()) --}}
        {{-- @if (Auth::user()->hasRole('ROLE_SUPERADMIN')) --}}
        {{-- <a href="{{ route('emovements.emovement.index') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-person"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Employee Movement</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}
        {{-- @endif --}}
        {{-- @endif --}}

        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div><!-- End SSM Modal--> --}}
        {{-- #================================ --}}
        {{-- Modernised My SSM modal (5 Nov 2026, same "Design A: Row list" as the other Super Admin modals): same links, labels and --}}
        {{-- role checks as before. "Information" still opens the Info submenu modal. Styles: svc-modal / svc-opt block in the <style> at the top. --}}
        <div class="modal fade svc-modal" id="ssmInternalModal" tabindex="-1" style="--svc-accent:#6656A3;--svc-tint:#EFEBF8;">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <div class="svc-mh-icon"><i class="bi bi-briefcase-fill"></i></div>
                <div class="svc-mh-text">
                  <h5 class="modal-title">My SSM</h5>
                  <div class="svc-mh-sub">Sistem Sumber Manusia: SSM accounts, requests, information and employee movement.</div>
                </div>
                <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
              </div>
              <div class="modal-body">

                @if (Auth::check())
                @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_SSM'))
                <a class="svc-opt" href="{{ route('ssms.ssm.indexall') }}"><span class="svc-opt-icon"><i class="bi bi-person-check"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Activate SSM Account</span><span class="svc-opt-desc">Sistem Sumber Manusia</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="{{ route('ssmrequests.ssmrequest.indexall') }}"><span class="svc-opt-icon"><i class="bi bi-person-gear"></i></span><span class="svc-opt-text"><span class="svc-opt-title">SSM Request Admin</span><span class="svc-opt-desc">Sistem Sumber Manusia</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="{{ route('ssmrequests.ssmrequest.indexpermohonan') }}"><span class="svc-opt-icon"><i class="bi bi-person-plus"></i></span><span class="svc-opt-text"><span class="svc-opt-title">SSM Application</span><span class="svc-opt-desc">Sistem Sumber Manusia</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                @endif
                @endif

                <!-- INFO SUBMENU -->
                @if (Auth::check())
                @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ACT') || Auth::user()->hasRole('ROLE_BAKI_CUTI'))
                <div class="svc-opt" role="button" tabindex="0" data-bs-toggle="modal" data-bs-target="#infoModal" style="cursor: pointer;"><span class="svc-opt-icon"><i class="bi bi-info-lg"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Information</span></span><i class="bi bi-chevron-right svc-opt-go"></i></div>
                @endif
                @endif

                <!-- EMPLOYEE MOVEMENT -->
                @if (Auth::check())
                @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
                <a class="svc-opt" href="{{ route('emovements.emovement.index') }}"><span class="svc-opt-icon"><i class="bi bi-arrow-left-right"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Employee Movement</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                @endif
                @endif

              </div>
            </div>
          </div>
        </div><!-- End SSM Modal-->
        {{-- #================================ --}}

        <!-- INFO Submenu Modal -->
{{-- #============= ORI CODE ============== --}}
{{--         <div class="modal fade" id="infoModal" tabindex="-1"> --}}
{{--           <div class="modal-dialog"> --}}
{{--             <div class="modal-content"> --}}
{{--               <div class="modal-header"> --}}
{{--                 <h5 class="modal-title">Info</h5> --}}
{{--                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
{{--               </div> --}}
{{--               <div class="modal-body"> --}}

{{--                 @if (Auth::check()) --}}
{{--                 @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ACT')) --}}
{{--                 <a href="{{ route('cutis.cuti.index') }}"> --}}
{{--                   <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                     <div class="card-body" style="padding: 10px;"> --}}
{{--                           <div class="d-flex align-items-center"> --}}
{{--                             <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                               <i class="bi bi-calendar-week"></i> --}}
{{--                             </div> --}}
{{--                             <div class="ps-3"> --}}
{{--                               <h6 style="font-size: 22px;">Cuti</h6> --}}
{{--                             </div> --}}
{{--                           </div> --}}
{{--                     </div> --}}
{{--                   </div> --}}
{{--                 </a> --}}

{{--                 <a href="{{ route('actings.acting.index') }}"> --}}
{{--                   <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                     <div class="card-body" style="padding: 10px;"> --}}
{{--                           <div class="d-flex align-items-center"> --}}
{{--                             <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                               <i class="bi bi-diagram-2"></i> --}}
{{--                             </div> --}}
{{--                             <div class="ps-3"> --}}
{{--                               <h6 style="font-size: 22px;">Memangku</h6> --}}
{{--                             </div> --}}
{{--                           </div> --}}
{{--                     </div> --}}
{{--                   </div> --}}
{{--                 </a> --}}

{{--                 <a href="{{ route('bersaras.bersara.index') }}"> --}}
{{--                   <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                     <div class="card-body" style="padding: 10px;"> --}}
{{--                           <div class="d-flex align-items-center"> --}}
{{--                             <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                               <i class="bi bi-calendar-event"></i> --}}
{{--                             </div> --}}
{{--                             <div class="ps-3"> --}}
{{--                               <h6 style="font-size: 22px;">Bersara</h6> --}}
{{--                             </div> --}}
{{--                           </div> --}}
{{--                     </div> --}}
{{--                   </div> --}}
{{--                 </a> --}}
{{--                 @endif --}}
{{--                 @endif --}}

{{--                 @if (Auth::check()) --}}
{{--                 @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_BAKI_CUTI')) --}}
{{--                 <a href="{{ route('bakicuti.bakicutis.indexadmin') }}"> --}}
{{--                   <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                     <div class="card-body" style="padding: 10px;"> --}}
{{--                           <div class="d-flex align-items-center"> --}}
{{--                             <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                               <i class="bi bi-calendar-week"></i> --}}
{{--                             </div> --}}
{{--                             <div class="ps-3"> --}}
{{--                               <h6 style="font-size: 22px;">Baki Cuti</h6> --}}
{{--                             </div> --}}
{{--                           </div> --}}
{{--                     </div> --}}
{{--                   </div> --}}
{{--                 </a> --}}
{{--                 @endif --}}
{{--                 @endif --}}

{{--               </div> --}}
{{--             </div> --}}
{{--           </div> --}}
{{--         </div><!-- End INFO Submenu Modal--> --}}
{{-- #================================ --}}
{{-- 25 Nov 2026: new popup design (svc-modal); same links, labels and role checks. --}}
<div class="modal fade svc-modal" id="infoModal" tabindex="-1" style="--svc-accent:#6656A3;--svc-tint:#EFEBF8;">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <div class="svc-mh-icon"><i class="bi bi-info-lg"></i></div>
        <div class="svc-mh-text">
          <h5 class="modal-title">Info</h5>
          <div class="svc-mh-sub">Leave, acting, retirement and leave balance records.</div>
        </div>
        <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
      </div>
      <div class="modal-body">

                @if (Auth::check())
                @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ACT'))
                <a class="svc-opt" href="{{ route('cutis.cuti.index') }}"><span class="svc-opt-icon"><i class="bi bi-calendar-week"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Cuti</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>

                <a class="svc-opt" href="{{ route('actings.acting.index') }}"><span class="svc-opt-icon"><i class="bi bi-diagram-2"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Memangku</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>

                <a class="svc-opt" href="{{ route('bersaras.bersara.index') }}"><span class="svc-opt-icon"><i class="bi bi-calendar-event"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Bersara</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                @endif
                @endif

                @if (Auth::check())
                @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_BAKI_CUTI'))
                <a class="svc-opt" href="{{ route('bakicuti.bakicutis.indexadmin') }}"><span class="svc-opt-icon"><i class="bi bi-calendar-week"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Baki Cuti</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                @endif
                @endif

      </div>
    </div>
  </div>
</div>
{{-- #================================ --}}
        @endif
        @endif

        {{-- Tiket Aduan SSM (SSM Helpdesk), officer side. The page is Super Admin only (routes/web.php), so only Super Admin sees this card --}}
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <a class="svc-card" href="{{ route('ssm-service-desk.index') }}" style="--svc-accent:#6656A3;--svc-tint:#EFEBF8;">
          <div class="svc-card-icon"><i class="bi bi-ticket-detailed"></i></div>
          <div class="svc-card-title">Tiket Aduan SSM</div>
          <div class="svc-card-sub">SSM Helpdesk · request tickets</div>
          <div class="svc-card-desc">Track SSM requests from receipt to resolution: overview dashboard, all tickets, new ticket forms and turnaround (TPOR) settings.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif

      </div>
    </div>
    @endif

    {{-- Category: Communication & Notifications --}}
    @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ONS_ADMIN')))
    <div class="svc-category">
      <div class="svc-cat-head" style="--svc-accent:#1F7A8C;">
        <i class="bi bi-megaphone"></i>
        <span class="svc-cat-title">Communication & Notifications</span>
      </div>
      <div class="svc-grid">

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ONS_ADMIN'))
        <a class="svc-card" href="{{ route('onlinenotifications.onlinenotification.index') }}" style="--svc-accent:#1F7A8C;--svc-tint:#E7F4F5;">
          <div class="svc-card-icon"><i class="bi bi-phone-vibrate"></i></div>
          <div class="svc-card-title">MNS</div>
          <div class="svc-card-sub">MESH Notification Service</div>
          <div class="svc-card-desc">Broadcast official messages and documents to multiple recipients simultaneously via WhatsApp using the WhatsApp API.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <a class="svc-card" href="{{ route('linkup.indexsadmin') }}" style="--svc-accent:#1F7A8C;--svc-tint:#E7F4F5;">
          <div class="svc-card-icon"><i class="bi bi-link-45deg"></i></div>
          <div class="svc-card-title">MLS</div>
          <div class="svc-card-sub">MESH Link Sharing</div>
          <div class="svc-card-desc">Generate shortened links and QR codes for easy sharing and reference.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        {{-- =============== NISAH =============== --}}
        {{-- FSD (File Sharing Drive = F.S.M), same card as the live server: moved from the sidebar to Services (Sept 2026) --}}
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
    @endif

    {{-- Category: Attendance & Events --}}
    @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_QUESTION&ANSWER') || Auth::user()->hasRole('ROLE_MOEEVENT') || Auth::user()->hasRole('ROLE_SLIPKEHADIRAN')))
    <div class="svc-category">
      <div class="svc-cat-head" style="--svc-accent:#B9762E;">
        <i class="bi bi-calendar-check"></i>
        <span class="svc-cat-title">Attendance & Events</span>
      </div>
      <div class="svc-grid">

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_QUESTION&ANSWER'))
        <a class="svc-card" href="{{ route('st.soalantaklimat.indexadmin') }}" style="--svc-accent:#B9762E;--svc-tint:#F8EEE1;">
          <div class="svc-card-icon"><i class="bi bi-file-text"></i></div>
          <div class="svc-card-title">Q&A</div>
          <div class="svc-card-sub">Q&A Service</div>
          <div class="svc-card-desc">Submit and track questions/responses anonymously for training or event purposes </div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_MOEEVENT'))
        <a class="svc-card" href="{{ route('moeevent.moeevent.indexadmin') }}" style="--svc-accent:#B9762E;--svc-tint:#F8EEE1;">
          <div class="svc-card-icon"><i class="bi bi-card-heading"></i></div>
          <div class="svc-card-title">MEA</div>
          <div class="svc-card-sub">MESH Event Attendance</div>
          <div class="svc-card-desc">Manage attendance for Ministry activities, including participant check-in and attendance records for meetings, discussions, training sessions, and other official activities.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_SLIPKEHADIRAN'))
        <a class="svc-card" href="{{ route('sk.slipkedatangan.indexadmin') }}" style="--svc-accent:#B9762E;--svc-tint:#F8EEE1;">
          <div class="svc-card-icon"><i class="bi bi-building"></i></div>
          <div class="svc-card-title">MAS</div>
          <div class="svc-card-sub">MESH Attendance Slip</div>
          <div class="svc-card-desc">Attendance slips for Ministry events and training sessions.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

      </div>
    </div>
    @endif

    {{-- Category: Support Requests --}}
    @if (Auth::check() && Auth::user()->hasRole('ROLE_SUPERADMIN'))
    <div class="svc-category">
      <div class="svc-cat-head" style="--svc-accent:#B33A5B;">
        <i class="bi bi-file-code"></i>
        <span class="svc-cat-title">Support Requests</span>
      </div>
      <div class="svc-grid">

        <a class="svc-card" href="{{ route('devops-request.indexadmin') }}" style="--svc-accent:#B33A5B;--svc-tint:#F9E9EE;">
          <div class="svc-card-icon"><i class="bi bi-gear-wide-connected"></i></div>
          <div class="svc-card-title">DRF</div>
          <div class="svc-card-sub">DevOps Request Form</div>
          <div class="svc-card-desc">Submit requests for technical consultation, system development, enhancements, and other IT-related services based on departmental needs.</div>
          <span class="svc-cta">Open</span>
        </a>

        <a class="svc-card" href="{{ route('support-center.index') }}" style="--svc-accent:#B33A5B;--svc-tint:#F9E9EE;">
          <div class="svc-card-icon"><i class="bi bi-headset"></i></div>
          <div class="svc-card-title">DSS</div>
          <div class="svc-card-sub">DevOps Support Service</div>
          <div class="svc-card-desc">Manage, monitor, and coordinate technical support requests through the DevOps Support Desk.</div>
          <span class="svc-cta">Open</span>
        </a>

        <a class="svc-card" href="{{ route('soalanbiskita.soalanbiskita.indexadmin') }}" style="--svc-accent:#B33A5B;--svc-tint:#F9E9EE;">
          <div class="svc-card-icon"><i class="bi bi-question-square"></i></div>
          <div class="svc-card-title">MOE Enquries</div>
          <div class="svc-card-desc">Send a general enquiry to the Ministry of Education.</div>
          <span class="svc-cta">Open</span>
        </a>

      </div>
    </div>
    @endif

    {{-- Category: Other Services --}}
    @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_BNS') || Auth::user()->hasRole('ROLE_TEGAHAN')))
    <div class="svc-category">
      <div class="svc-cat-head" style="--svc-accent:#52618C;">
        <i class="bi bi-gear"></i>
        <span class="svc-cat-title">Other Services</span>
      </div>
      <div class="svc-grid">

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_BNS'))
        <a class="svc-card" href="{{ route('bn.banner.index') }}" style="--svc-accent:#52618C;--svc-tint:#EBEDF5;">
          <div class="svc-card-icon"><i class="bi bi-view-list"></i></div>
          <div class="svc-card-title">MB</div>
          <div class="svc-card-sub">MESH Banner</div>
          <div class="svc-card-desc">Manage the informational banners shown on the MESH homepage.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <a class="svc-card" href="{{ route('announcement.announcementadmin') }}" style="--svc-accent:#52618C;--svc-tint:#EBEDF5;">
          <div class="svc-card-icon"><i class="bi bi-megaphone"></i></div>
          <div class="svc-card-title">MA</div>
          <div class="svc-card-sub">MESH Announcement</div>
          <div class="svc-card-desc">Manage and Publish announcements to all MESH users.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <a class="svc-card" href="{{ route('news.newsadmin') }}" style="--svc-accent:#52618C;--svc-tint:#EBEDF5;">
          <div class="svc-card-icon"><i class="bi bi-newspaper"></i></div>
          <div class="svc-card-title">MN</div>
          <div class="svc-card-sub">MESH News</div>
          <div class="svc-card-desc">Manage and Publish news articles and updates on MESH.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        {{-- MPC (Prohibited Company) remains disabled — see git history to restore --}}

      </div>
    </div>
    @endif

    {{-- Category: Internal (source comment calls this "Operations") --}}
    @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_CCA_ADMIN') || Auth::user()->hasRole('ROLE_CCA_FOCAL') || Auth::user()->hasRole('ROLE_PERJAWATAN') || Auth::user()->hasRole('ROLE_PRESTASI')))
    <div class="svc-category">
      <div class="svc-cat-head" style="--svc-accent:#3B7A55;">
        <i class="bi bi-building"></i>
        <span class="svc-cat-title">Internal</span>
      </div>
      <div class="svc-grid">

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#eminitModal" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-collection"></i></div>
          <div class="svc-card-title">D Flow</div>
          <div class="svc-card-sub">Documentation Flow</div>
          <div class="svc-card-desc">Create, track, and action official e-memos routed to your department.</div>
          <span class="svc-cta">Open</span>
        </div>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_HRIDS'))
        <a class="svc-card" href="{{ route('pj.landingpage') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-database"></i></div>
          <div class="svc-card-title">HRIDS</div>
          <div class="svc-card-sub">Human Resources Integrated Database System</div>
          <div class="svc-card-desc">Manage and maintain human resources data across the Ministry of Education through an integrated platform</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        {{-- =============== NISAH =============== --}}
        {{-- HRM card, as on the live server. The HRM module (/hrm) is only on live -- this local copy has no hrm route, --}}
        {{-- so it links by URL instead of route() (route() would crash the page here). Role check not visible in the live --}}
        {{-- page source, so it's Super Admin only for now; widen it if other roles should see HRM. --}}
        @if (Auth::check() && Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <a class="svc-card" href="{{ url('/hrm') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-database"></i></div>
          <div class="svc-card-title">HRM</div>
          <div class="svc-card-sub">Human Resources Management</div>
          <div class="svc-card-desc">Manage and maintain human resources data across the Ministry of Education through an integrated platform</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        {{-- =============================================== --}}

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_CCA_ADMIN') || Auth::user()->hasRole('ROLE_CCA_FOCAL') || Auth::user()->hasRole('ROLE_PERJAWATAN') || Auth::user()->hasRole('ROLE_PRESTASI'))
        <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#inventoryModal" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-file-earmark-arrow-up-fill"></i></div>
          <div class="svc-card-title">CMS</div>
          <div class="svc-card-sub">Curriculum Materials Service</div>
          <div class="svc-card-desc">Manage applications and services related to curriculum materials.</div>
          <span class="svc-cta">Open</span>
        </div>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_CCA_ADMIN') || Auth::user()->hasRole('ROLE_CCA_FOCAL'))
        <a class="svc-card" href="{{ route('cca.cca.indexAll') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bx bx-bus-school"></i></div>
          <div class="svc-card-title">CCAM</div>
          <div class="svc-card-sub">Co-Curriculum Activities Management</div>
          <div class="svc-card-desc">Manage and coordinate co-curriculum activities.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#perumahandaModal" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-bank2"></i></div>
          <div class="svc-card-title">Housing</div>
          <div class="svc-card-sub">Housing Management</div>
          <div class="svc-card-desc">Administer housing allocations for Ministry staff.</div>
          <span class="svc-cta">Open</span>
        </div>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <a class="svc-card" href="{{ route('personnelid.personnelids.index') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-file-medical"></i></div>
          <div class="svc-card-title">Personnel ID</div>
          <div class="svc-card-desc">Manage and issue staff identification records.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#studentPengawasModal" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-flag"></i></div>
          <div class="svc-card-title">Students & School Staff</div>
          <div class="svc-card-sub">Attendance Event</div>
          <div class="svc-card-desc">Track attendance across students and school staff.</div>
          <span class="svc-cta">Open</span>
        </div>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_PERJAWATAN'))
        <a class="svc-card" href="{{ route('perjawatan.perjawatan.index') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-bank2"></i></div>
          <div class="svc-card-title">Post Establishment Management</div>
          <div class="svc-card-desc">Manage approved staffing posts and establishment records.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_PRESTASI'))
        <a class="svc-card" href="{{ route('prestasi.prestasi.indexadmin') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-bookmark-star-fill"></i></div>
          <div class="svc-card-title">Performance</div>
          <div class="svc-card-desc">Review staff performance records and appraisals.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_CCA_ADMIN') || Auth::user()->hasRole('ROLE_CCA_FOCAL') || Auth::user()->hasRole('ROLE_PERJAWATAN') || Auth::user()->hasRole('ROLE_PRESTASI'))
        <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#dkModal" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-file-earmark-arrow-up-fill"></i></div>
          <div class="svc-card-title">Attendance Data</div>
          <div class="svc-card-desc">Upload and manage attendance datasets across departments.</div>
          <span class="svc-cta">Open</span>
        </div>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <a class="svc-card" href="{{ route('feedbacks.feedback.indexadmin') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-chat-dots"></i></div>
          <div class="svc-card-title">One Stop Centre Feedback</div>
          <div class="svc-card-desc">Review feedback submitted through the One Stop Centre.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        {{-- =============== NISAH =============== --}}
        {{-- DICT HR, TPAWSE and SPIS cards, as on the live server (copied from superadmindashboard2026.blade.php). --}}
        {{-- SPIS (/project-register) is only on live -- no route for it in this local copy -- so it links by URL. --}}
        @if (Auth::check() && Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <a class="svc-card" href="{{ route('dicthr.index') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-person-badge"></i></div>
          <div class="svc-card-title">DICT HR</div>
          <div class="svc-card-sub">DICT Human Resources</div>
          <div class="svc-card-desc">Manage DICT staff biodata, training, leave, and employment records.</div>
          <span class="svc-cta">Open</span>
        </a>

        <a class="svc-card" href="{{ route('tpawse.portal.index') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-clipboard-check"></i></div>
          <div class="svc-card-title">TPAWSE</div>
          <div class="svc-card-desc">Penilaian Prestasi Guru</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif

        @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_SPIS_ADMIN')))
        <a class="svc-card" href="{{ url('/project-register') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-chat-dots"></i></div>
          <div class="svc-card-title">SPIS</div>
          <div class="svc-card-desc">Strategic Performance Info System</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        {{-- =============================================== --}}

        {{-- =============== NISAH  =============== --}}
        {{-- Fix: this is the "D Flow" tile's modal content (the svc-card above with
             data-bs-target="#eminitModal") -- the opening modal/modal-dialog/modal-content/
             modal-header wrapper had gone missing, so these three cards were rendering bare
             in the page flow instead of hidden inside a modal (they still had their closing
             tags below, just not the opening ones). Unrelated to DICT HR/TPAWSE/SPIS -- that
             was a stale comment left over from a different, unrelated edit. --}}
        {{-- #============= ORI CODE ============== --}}
        {{-- <div class="modal fade" id="eminitModal" tabindex="-1"> --}}
        {{-- <div class="modal-dialog"> --}}
        {{-- <div class="modal-content"> --}}
        {{-- <div class="modal-header"> --}}
        {{-- <h5 class="modal-title">D Flow Action</h5> --}}{{-- NISAH: was "D Flow"; title + "List of D Flow" below match live --}}
        {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
        {{-- </div> --}}
        {{-- <div class="modal-body"> --}}

                {{-- =============== NISAH =============== --}}
                {{-- "List of D Flow" (all D Flows, admin view), first item on live -- was missing here --}}
        {{-- <a href="{{ route('eminit.eminit.indexeminitadmin') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-heading"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">List of D Flow</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}
                {{-- =============================================== --}}

        {{-- <a href="{{ route('eminit.eminit.indexeminit') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid #1F4E78; border-left: 4px solid #012970; margin-bottom: 20px; background-color: #EAF1FB;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #EAF1FB; width: 50px; height: 50px;"> --}}
        {{-- <i class="bi bi-card-list"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Create D Flow</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}



        {{-- <a href="{{ route('eminit.eminit.indexeminitaction') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid #1F4E78; border-left: 4px solid #012970; margin-bottom: 20px; background-color: #EAF1FB;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #EAF1FB; width: 50px; height: 50px;"> --}}
        {{-- <i class="bi bi-file-earmark-ruled-fill"></i> --}}

        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <div style="display: flex; align-items: center; gap: 10px;"> --}}
        {{-- <h6 style="font-size: 22px; margin: 0;">Assigned of D Flow</h6> --}}
        {{-- <h6 style=" --}}
        {{-- font-size: 26px; --}}
        {{-- display: inline-block; --}}
        {{-- background-color: #FFD700; /* yellow */ --}}
        {{-- color: white; --}}
        {{-- width: 50px; --}}
        {{-- height: 50px; --}}
        {{-- line-height: 50px; --}}
        {{-- text-align: center; --}}
        {{-- border-radius: 50%; --}}
        {{-- font-weight: bold; --}}
        {{-- margin: 0; --}}
        {{-- "> --}}
        {{-- {{ $totalEmemoTindakan ?? 0 }} --}}
        {{-- </h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="{{ route('adminsettings.adminsettingsdashboard') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-gear-fill"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Settings</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div><!-- End D Flow Modal--> --}}
        {{-- #================================ --}}
        {{-- Modernised D Flow modal (5 Nov 2026, "Design A: Row list", same as the other three modals): same links, labels and --}}
        {{-- $totalEmemoTindakan count as before; the count is now a gold pill. Styles: svc-modal / svc-opt block in the <style> at the top. --}}
        <div class="modal fade svc-modal" id="eminitModal" tabindex="-1" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <div class="svc-mh-icon"><i class="bi bi-file-earmark-text-fill"></i></div>
                <div class="svc-mh-text">
                  <h5 class="modal-title">D Flow Action</h5>
                  <div class="svc-mh-sub">Documentation Flow: create, track, and action official e-memos.</div>
                </div>
                <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
              </div>
              <div class="modal-body">
                <a class="svc-opt" href="{{ route('eminit.eminit.indexeminitadmin') }}"><span class="svc-opt-icon"><i class="bi bi-card-heading"></i></span><span class="svc-opt-text"><span class="svc-opt-title">List of D Flow</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                {{-- #============= ORI CODE ============== --}}
                {{-- <a class="svc-opt" href="{{ route('eminit.eminit.indexeminit') }}"><span class="svc-opt-icon"><i class="bi bi-plus-square"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Create D Flow</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a> --}}
                {{-- <a class="svc-opt" href="{{ route('eminit.eminit.indexeminitaction') }}"><span class="svc-opt-icon"><i class="bi bi-file-earmark-ruled-fill"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Assigned of D Flow</span></span><span class="svc-opt-badge" title="Waiting for action">{{ $totalEmemoTindakan ?? 0 }}</span><i class="bi bi-chevron-right svc-opt-go"></i></a> --}}
                {{-- #================================ --}}
                {{-- Keeps the original always-on blue highlight on these two options (svc-opt-mark), 5 Nov 2026 --}}
                <a class="svc-opt svc-opt-mark" href="{{ route('eminit.eminit.indexeminit') }}"><span class="svc-opt-icon"><i class="bi bi-plus-square"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Create D Flow</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt svc-opt-mark" href="{{ route('eminit.eminit.indexeminitaction') }}"><span class="svc-opt-icon"><i class="bi bi-file-earmark-ruled-fill"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Assigned of D Flow</span></span><span class="svc-opt-badge" title="Waiting for action">{{ $totalEmemoTindakan ?? 0 }}</span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                {{-- #================================ --}}
                <a class="svc-opt" href="{{ route('adminsettings.adminsettingsdashboard') }}"><span class="svc-opt-icon"><i class="bi bi-gear-fill"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Settings</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
              </div>
            </div>
          </div>
        </div><!-- End D Flow Modal-->
        {{-- #================================ --}}

        <!-- Basic Modal -->
{{-- #============= ORI CODE ============== --}}
{{--         <div class="modal fade" id="perumahandaModal" tabindex="-1"> --}}
{{--             <div class="modal-dialog"> --}}
{{--                 <div class="modal-content"> --}}
{{--                     <div class="modal-header"> --}}
{{--                         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
{{--                     </div> --}}
{{--                     <div class="modal-body"> --}}

                      {{-- ADD START --}}
{{--                       <div type="button" data-bs-toggle="modal" data-bs-target="#addModal"> --}}
{{--                         <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                             <div class="card-body" style="padding: 10px;"> --}}
{{--                                 <div class="d-flex align-items-center"> --}}
{{--                                     <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                                         <i class="bi bi-plus-circle"></i> --}}
{{--                                     </div> --}}
{{--                                     <div class="ps-3"> --}}
{{--                                         <h6 style="font-size: 22px;">Add</h6> --}}
{{--                                     </div> --}}
{{--                                 </div> --}}
{{--                             </div> --}}
{{--                         </div> --}}
{{--                     </div> --}}
                      {{-- ADD END --}}

{{--                     <a href="https://mesh.moe.gov.bn/daperumahan/indexpenghuni"> --}}
{{--                         <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                             <div class="card-body" style="padding: 10px;"> --}}
{{--                                 <div class="d-flex align-items-center"> --}}
{{--                                     <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                                         <i class="bi bi-card-list"></i> --}}
{{--                                     </div> --}}
{{--                                     <div class="ps-3"> --}}
{{--                                         <h6 style="font-size: 22px;">Senarai Penghuni RS</h6> --}}
{{--                                     </div> --}}
{{--                                 </div> --}}
{{--                             </div> --}}
{{--                         </div> --}}
{{--                     </a> --}}

{{--                     <a href="https://mesh.moe.gov.bn/daperumahan/indexpemilik"> --}}
{{--                         <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                             <div class="card-body" style="padding: 10px;"> --}}
{{--                                 <div class="d-flex align-items-center"> --}}
{{--                                     <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                                         <i class="bi bi-card-heading"></i> --}}
{{--                                     </div> --}}
{{--                                     <div class="ps-3"> --}}
{{--                                         <h6 style="font-size: 22px;">Senarai Pemilik</h6> --}}
{{--                                     </div> --}}
{{--                                 </div> --}}
{{--                             </div> --}}
{{--                         </div> --}}
{{--                     </a> --}}

{{--                     <a href="https://mesh.moe.gov.bn/daperumahan/indexiq"> --}}
{{--                         <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                             <div class="card-body" style="padding: 10px;"> --}}
{{--                                 <div class="d-flex align-items-center"> --}}
{{--                                     <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                                         <i class="bi bi-card-heading"></i> --}}
{{--                                     </div> --}}
{{--                                     <div class="ps-3"> --}}
{{--                                         <h6 style="font-size: 22px;">Senarai IQ</h6> --}}
{{--                                     </div> --}}
{{--                                 </div> --}}
{{--                             </div> --}}
{{--                         </div> --}}
{{--                     </a> --}}

{{--                     <a href="https://mesh.moe.gov.bn/daperumahan/indexpenghuniiq"> --}}
{{--                       <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                           <div class="card-body" style="padding: 10px;"> --}}
{{--                               <div class="d-flex align-items-center"> --}}
{{--                                   <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                                       <i class="bi bi-card-list"></i> --}}
{{--                                   </div> --}}
{{--                                   <div class="ps-3"> --}}
{{--                                       <h6 style="font-size: 22px;">Senarai Penghuni IQ</h6> --}}
{{--                                   </div> --}}
{{--                               </div> --}}
{{--                           </div> --}}
{{--                       </div> --}}
{{--                   </a> --}}

{{--                   <a href="https://mesh.moe.gov.bn/daperumahan/indexmenunggu"> --}}
{{--                     <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                         <div class="card-body" style="padding: 10px;"> --}}
{{--                             <div class="d-flex align-items-center"> --}}
{{--                                 <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                                     <i class="bi bi-card-list"></i> --}}
{{--                                 </div> --}}
{{--                                 <div class="ps-3"> --}}
{{--                                     <h6 style="font-size: 22px;">Senarai Menunggu</h6> --}}
{{--                                 </div> --}}
{{--                             </div> --}}
{{--                         </div> --}}
{{--                     </div> --}}
{{--                 </a> --}}

{{--                 <a href="https://mesh.moe.gov.bn/daperumahan/indexperumahan"> --}}
{{--                     <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                         <div class="card-body" style="padding: 10px;"> --}}
{{--                             <div class="d-flex align-items-center"> --}}
{{--                                 <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                                     <i class="bi bi-card-list"></i> --}}
{{--                                 </div> --}}
{{--                                 <div class="ps-3"> --}}
{{--                                     <h6 style="font-size: 22px;">Senarai Pemohon Mendapatkan Perumahan</h6> --}}
{{--                                 </div> --}}
{{--                             </div> --}}
{{--                         </div> --}}
{{--                     </div> --}}
{{--                 </a> --}}

{{--                 <a href="https://mesh.moe.gov.bn/daperumahan/indexperumahan"> --}}
{{--                     <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                         <div class="card-body" style="padding: 10px;"> --}}
{{--                             <div class="d-flex align-items-center"> --}}
{{--                                 <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                                     <i class="bi bi-card-list"></i> --}}
{{--                                 </div> --}}
{{--                                 <div class="ps-3"> --}}
{{--                                     <h6 style="font-size: 22px;">Senarai Pemohon Penyewa RS Baharu</h6> --}}
{{--                                 </div> --}}
{{--                             </div> --}}
{{--                         </div> --}}
{{--                     </div> --}}
{{--                 </a> --}}

{{--                 <a href="https://mesh.moe.gov.bn/daperumahan/indexrskosong"> --}}
{{--                     <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                         <div class="card-body" style="padding: 10px;"> --}}
{{--                             <div class="d-flex align-items-center"> --}}
{{--                                 <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                                     <i class="bi bi-card-list"></i> --}}
{{--                                 </div> --}}
{{--                                 <div class="ps-3"> --}}
{{--                                     <h6 style="font-size: 22px;">Senarai RS Kosong</h6> --}}
{{--                                 </div> --}}
{{--                             </div> --}}
{{--                         </div> --}}
{{--                     </div> --}}
{{--                 </a> --}}

{{--                 <a href="https://mesh.moe.gov.bn/daperumahan/indexiqkosong"> --}}
{{--                     <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                         <div class="card-body" style="padding: 10px;"> --}}
{{--                             <div class="d-flex align-items-center"> --}}
{{--                                 <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                                     <i class="bi bi-card-list"></i> --}}
{{--                                 </div> --}}
{{--                                 <div class="ps-3"> --}}
{{--                                     <h6 style="font-size: 22px;">Senarai IQ Kosong</h6> --}}
{{--                                 </div> --}}
{{--                             </div> --}}
{{--                         </div> --}}
{{--                     </div> --}}
{{--                 </a> --}}

{{--                 <a href="https://mesh.moe.gov.bn/daperumahan/indexarkib"> --}}
{{--                     <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                         <div class="card-body" style="padding: 10px;"> --}}
{{--                             <div class="d-flex align-items-center"> --}}
{{--                                 <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                                     <i class="bi bi-card-list"></i> --}}
{{--                                 </div> --}}
{{--                                 <div class="ps-3"> --}}
{{--                                     <h6 style="font-size: 22px;">Arkib</h6> --}}
{{--                                 </div> --}}
{{--                             </div> --}}
{{--                         </div> --}}
{{--                     </div> --}}
{{--                 </a> --}}

{{--                 </div> --}}
{{--             </div> --}}
{{--         </div> --}}
{{--     </div><!-- End Basic Modal--> --}}
{{-- #================================ --}}
{{-- 25 Nov 2026: new popup design (svc-modal), now with a title; same links. --}}
<div class="modal fade svc-modal" id="perumahandaModal" tabindex="-1" style="--svc-accent:#2F6F9F;--svc-tint:#E6F0F8;">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <div class="svc-mh-icon"><i class="bi bi-house-door-fill"></i></div>
        <div class="svc-mh-text">
          <h5 class="modal-title">Housing Management</h5>
          <div class="svc-mh-sub">Housing lists, applicants and house status.</div>
        </div>
        <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
      </div>
      <div class="modal-body">

                {{-- ADD START --}}
                <div class="svc-opt" role="button" tabindex="0" data-bs-toggle="modal" data-bs-target="#addModal" style="cursor: pointer;"><span class="svc-opt-icon"><i class="bi bi-plus-circle"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Add</span></span><i class="bi bi-chevron-right svc-opt-go"></i></div>
                {{-- ADD END --}}

                <a class="svc-opt" href="https://mesh.moe.gov.bn/daperumahan/indexpenghuni"><span class="svc-opt-icon"><i class="bi bi-card-list"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Senarai Penghuni RS</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>

                <a class="svc-opt" href="https://mesh.moe.gov.bn/daperumahan/indexpemilik"><span class="svc-opt-icon"><i class="bi bi-card-heading"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Senarai Pemilik</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>

                <a class="svc-opt" href="https://mesh.moe.gov.bn/daperumahan/indexiq"><span class="svc-opt-icon"><i class="bi bi-card-heading"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Senarai IQ</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>

                <a class="svc-opt" href="https://mesh.moe.gov.bn/daperumahan/indexpenghuniiq"><span class="svc-opt-icon"><i class="bi bi-card-list"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Senarai Penghuni IQ</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>

                <a class="svc-opt" href="https://mesh.moe.gov.bn/daperumahan/indexmenunggu"><span class="svc-opt-icon"><i class="bi bi-card-list"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Senarai Menunggu</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>

                <a class="svc-opt" href="https://mesh.moe.gov.bn/daperumahan/indexperumahan"><span class="svc-opt-icon"><i class="bi bi-card-list"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Senarai Pemohon Mendapatkan Perumahan</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>

                <a class="svc-opt" href="https://mesh.moe.gov.bn/daperumahan/indexperumahan"><span class="svc-opt-icon"><i class="bi bi-card-list"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Senarai Pemohon Penyewa RS Baharu</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>

                <a class="svc-opt" href="https://mesh.moe.gov.bn/daperumahan/indexrskosong"><span class="svc-opt-icon"><i class="bi bi-card-list"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Senarai RS Kosong</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>

                <a class="svc-opt" href="https://mesh.moe.gov.bn/daperumahan/indexiqkosong"><span class="svc-opt-icon"><i class="bi bi-card-list"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Senarai IQ Kosong</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>

                <a class="svc-opt" href="https://mesh.moe.gov.bn/daperumahan/indexarkib"><span class="svc-opt-icon"><i class="bi bi-card-list"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Arkib</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>

      </div>
    </div>
  </div>
</div>
{{-- #================================ --}}

        {{-- ADD MODAL --}}
{{-- #============= ORI CODE ============== --}}
{{--         <div class="modal fade" id="addModal" tabindex="-1"> --}}
{{--           <div class="modal-dialog"> --}}
{{--               <div class="modal-content"> --}}
{{--                   <div class="modal-header"> --}}
{{--                       <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
{{--                   </div> --}}
{{--                   <div class="modal-body"> --}}
{{--                       <a href="https://mesh.moe.gov.bn/daperumahan/createpemilik"> --}}
{{--                           <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                               <div class="card-body" style="padding: 10px;"> --}}
{{--                                   <div class="d-flex align-items-center"> --}}
{{--                                       <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                                           <i class="bi bi-person-plus"></i> --}}
{{--                                       </div> --}}
{{--                                       <div class="ps-3"> --}}
{{--                                           <h6 style="font-size: 22px;">Pemilik</h6> --}}
{{--                                       </div> --}}
{{--                                   </div> --}}
{{--                               </div> --}}
{{--                           </div> --}}
{{--                       </a> --}}

{{--                       <a href="https://mesh.moe.gov.bn/daperumahan/createmenunggu"> --}}
{{--                           <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                               <div class="card-body" style="padding: 10px;"> --}}
{{--                                   <div class="d-flex align-items-center"> --}}
{{--                                       <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                                           <i class="bi bi-person-plus"></i> --}}
{{--                                       </div> --}}
{{--                                       <div class="ps-3"> --}}
{{--                                           <h6 style="font-size: 22px;">Menunggu</h6> --}}
{{--                                       </div> --}}
{{--                                   </div> --}}
{{--                               </div> --}}
{{--                           </div> --}}
{{--                       </a> --}}

{{--                       <a href="http://mesh.moe.gov.bn/daperumahan/status-rumah"> --}}
{{--                           <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                               <div class="card-body" style="padding: 10px;"> --}}
{{--                                   <div class="d-flex align-items-center"> --}}
{{--                                       <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                                           <i class="bi bi-house-add"></i> --}}
{{--                                       </div> --}}
{{--                                       <div class="ps-3"> --}}
{{--                                           <h6 style="font-size: 22px;">Status Rumah</h6> --}}
{{--                                       </div> --}}
{{--                                   </div> --}}
{{--                               </div> --}}
{{--                           </div> --}}
{{--                       </a> --}}

{{--                   </div> --}}
{{--               </div> --}}
{{--           </div> --}}
{{--         </div> --}}
{{-- #================================ --}}
{{-- 25 Nov 2026: new popup design (svc-modal), now with a title; same links. --}}
<div class="modal fade svc-modal" id="addModal" tabindex="-1" style="--svc-accent:#2F6F9F;--svc-tint:#E6F0F8;">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <div class="svc-mh-icon"><i class="bi bi-plus-circle"></i></div>
        <div class="svc-mh-text">
          <h5 class="modal-title">Add</h5>
          <div class="svc-mh-sub">Add an owner or waiting list applicant, or set a house status.</div>
        </div>
        <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
      </div>
      <div class="modal-body">
                <a class="svc-opt" href="https://mesh.moe.gov.bn/daperumahan/createpemilik"><span class="svc-opt-icon"><i class="bi bi-person-plus"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Pemilik</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>

                <a class="svc-opt" href="https://mesh.moe.gov.bn/daperumahan/createmenunggu"><span class="svc-opt-icon"><i class="bi bi-person-plus"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Menunggu</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>

                <a class="svc-opt" href="http://mesh.moe.gov.bn/daperumahan/status-rumah"><span class="svc-opt-icon"><i class="bi bi-house-add"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Status Rumah</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>

      </div>
    </div>
  </div>
</div>
{{-- #================================ --}}
        {{-- END ADD MODAL --}}

        {{-- #============= ORI CODE ============== --}}
        {{-- <!-- Student Pengawas Submenu Modal --> --}}
        {{-- <div class="modal fade" id="studentPengawasModal" tabindex="-1"> --}}
        {{-- <div class="modal-dialog"> --}}
        {{-- <div class="modal-content"> --}}
        {{-- <div class="modal-header"> --}}
        {{-- <h5 class="modal-title">Student & Pengawas</h5> --}}
        {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
        {{-- </div> --}}
        {{-- <div class="modal-body"> --}}
        {{-- <a href="{{ route('attendance.attendances.indexstudent') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-person-check"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Student</h6> --}}
        {{-- <span>List of Students</span> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="{{ route('attendance.attendances.indexstaff') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-person-plus"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Staff</h6> --}}
        {{-- <span>List of Staffs</span> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="{{ route('attendance.attendances.indexevent') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-person-plus"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Event</h6> --}}
        {{-- <span>List of Events</span> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div><!-- End Student Pengawas Modal--> --}}

        {{-- <!-- INVENTORY Submenu Modal --> --}}
        {{-- <div class="modal fade" id="inventoryModal" tabindex="-1"> --}}
        {{-- <div class="modal-dialog"> --}}
        {{-- <div class="modal-content"> --}}
        {{-- <div class="modal-header"> --}}
        {{-- <h5 class="modal-title">Pengurusan Bahan-Bahan Kurikulum</h5> --}}
        {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
        {{-- </div> --}}
        {{-- <div class="modal-body"> --}}
        {{-- <a href="https://mesh.moe.gov.bn/inventory/indexadmin"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-list"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Pengurusan Bahan-Bahan Kurikulum</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="https://mesh.moe.gov.bn/inventory/indexsebutharga"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-heading"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Senarai Agihan & Pengesahan Penerimaan Bahan</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="https://mesh.moe.gov.bn/inventory/indexbook"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-heading"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Senarai Buku</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div><!-- End INVENTORY Modal--> --}}

        {{-- <!-- DATA KEHADIRAN Submenu Modal --> --}}
        {{-- <div class="modal fade" id="dkModal" tabindex="-1"> --}}
        {{-- <div class="modal-dialog"> --}}
        {{-- <div class="modal-content"> --}}
        {{-- <div class="modal-header"> --}}
        {{-- <h5 class="modal-title">Data Kehadiran</h5> --}}
        {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
        {{-- </div> --}}
        {{-- <div class="modal-body"> --}}
        {{-- <a href="https://mesh.moe.gov.bn/datakehadiran/indexadmin"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-list"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Masterlist</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="https://mesh.moe.gov.bn/datakehadiran/indexlist"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-heading"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Assigned Access</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="https://mesh.moe.gov.bn/datakehadiran/indexhadrah"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-heading"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Pasukan Hadrah</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="https://mesh.moe.gov.bn/datakehadiran/indexuniform"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-heading"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Pasukan Beruniform</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="https://mesh.moe.gov.bn/datakehadiran/indexpegawai"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-heading"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Pegawai & Kakitangan</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="https://mesh.moe.gov.bn/dkreport"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-heading"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Dashboard</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div><!-- End DATA KEHADIRAN Modal--> --}}
        {{-- #================================ --}}
        {{-- Modernised modals (5 Nov 2026, "Design A: Row list" from the preview): same links and labels as before, --}}
        {{-- options shown as rows with icon + arrow. Styles: the svc-modal / svc-opt block in the <style> at the top. --}}

        <!-- Student Pengawas Submenu Modal -->
        <div class="modal fade svc-modal" id="studentPengawasModal" tabindex="-1" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <div class="svc-mh-icon"><i class="bi bi-flag"></i></div>
                <div class="svc-mh-text">
                  <h5 class="modal-title">Student & Pengawas</h5>
                  <div class="svc-mh-sub">Attendance Event: track attendance across students and school staff.</div>
                </div>
                <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
              </div>
              <div class="modal-body">
                <a class="svc-opt" href="{{ route('attendance.attendances.indexstudent') }}"><span class="svc-opt-icon"><i class="bi bi-person-check"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Student</span><span class="svc-opt-desc">List of Students</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="{{ route('attendance.attendances.indexstaff') }}"><span class="svc-opt-icon"><i class="bi bi-person-badge"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Staff</span><span class="svc-opt-desc">List of Staffs</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="{{ route('attendance.attendances.indexevent') }}"><span class="svc-opt-icon"><i class="bi bi-calendar-event"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Event</span><span class="svc-opt-desc">List of Events</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
              </div>
            </div>
          </div>
        </div><!-- End Student Pengawas Modal-->

        <!-- INVENTORY Submenu Modal -->
        <div class="modal fade svc-modal" id="inventoryModal" tabindex="-1" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <div class="svc-mh-icon"><i class="bi bi-file-earmark-arrow-up-fill"></i></div>
                <div class="svc-mh-text">
                  <h5 class="modal-title">Pengurusan Bahan-Bahan Kurikulum</h5>
                  <div class="svc-mh-sub">Curriculum Materials Service</div>
                </div>
                <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
              </div>
              <div class="modal-body">
                <a class="svc-opt" href="https://mesh.moe.gov.bn/inventory/indexadmin"><span class="svc-opt-icon"><i class="bi bi-card-list"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Pengurusan Bahan-Bahan Kurikulum</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="https://mesh.moe.gov.bn/inventory/indexsebutharga"><span class="svc-opt-icon"><i class="bi bi-box-seam"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Senarai Agihan & Pengesahan Penerimaan Bahan</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="https://mesh.moe.gov.bn/inventory/indexbook"><span class="svc-opt-icon"><i class="bi bi-book"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Senarai Buku</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
              </div>
            </div>
          </div>
        </div><!-- End INVENTORY Modal-->

        <!-- DATA KEHADIRAN Submenu Modal -->
        <div class="modal fade svc-modal" id="dkModal" tabindex="-1" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <div class="svc-mh-icon"><i class="bi bi-file-earmark-arrow-up-fill"></i></div>
                <div class="svc-mh-text">
                  <h5 class="modal-title">Data Kehadiran</h5>
                  <div class="svc-mh-sub">Upload and manage attendance datasets across departments.</div>
                </div>
                <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
              </div>
              <div class="modal-body">
                <a class="svc-opt" href="https://mesh.moe.gov.bn/datakehadiran/indexadmin"><span class="svc-opt-icon"><i class="bi bi-card-list"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Masterlist</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="https://mesh.moe.gov.bn/datakehadiran/indexlist"><span class="svc-opt-icon"><i class="bi bi-person-lock"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Assigned Access</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="https://mesh.moe.gov.bn/datakehadiran/indexhadrah"><span class="svc-opt-icon"><i class="bi bi-music-note-beamed"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Pasukan Hadrah</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="https://mesh.moe.gov.bn/datakehadiran/indexuniform"><span class="svc-opt-icon"><i class="bi bi-flag"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Pasukan Beruniform</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="https://mesh.moe.gov.bn/datakehadiran/indexpegawai"><span class="svc-opt-icon"><i class="bi bi-people"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Pegawai & Kakitangan</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="https://mesh.moe.gov.bn/dkreport"><span class="svc-opt-icon"><i class="bi bi-bar-chart-line"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Dashboard</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
              </div>
            </div>
          </div>
        </div><!-- End DATA KEHADIRAN Modal-->
        {{-- #================================ --}}

      </div>
    </div>
    @endif

    {{-- Category: Facilities --}}
    @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ACT') || Auth::user()->hasRole('ROLE_OSCROOM') || Auth::user()->hasRole('ROLE_OSC_OP') || Auth::user()->hasRole('ROLE_BOOKINGROOM_ADMIN')))
    <div class="svc-category">
      <div class="svc-cat-head" style="--svc-accent:#A24638;">
        <i class="bi bi-door-open"></i>
        <span class="svc-cat-title">Facilities</span>
      </div>
      <div class="svc-grid">

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_BOOKINGROOM_ADMIN'))
        <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#bookingModal" style="--svc-accent:#A24638;--svc-tint:#F7E9E6;">
          <div class="svc-card-icon"><i class="bi bi-door-open"></i></div>
          <div class="svc-card-title">MRB</div>
          <div class="svc-card-sub">Meeting Room Booking</div>
          <div class="svc-card-desc">Check availability, book, and manage meeting rooms for meetings, discussions, and official activities.</div>
          <span class="svc-cta">Open</span>
        </div>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ACT') || Auth::user()->hasRole('ROLE_OSCROOM') || Auth::user()->hasRole('ROLE_OSC_OP'))
        <a class="svc-card" href="{{ route('bookings.booking.home') }}" style="--svc-accent:#A24638;--svc-tint:#F7E9E6;">
          <div class="svc-card-icon"><i class="bi bi-door-open"></i></div>
          <div class="svc-card-title">SRB</div>
          <div class="svc-card-sub">Syndicate Room Booking</div>
          <div class="svc-card-desc">Check availability, book, and manage syndicate rooms for small meetings of up to 4 people.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        <!-- Booking Submenu Modal -->
{{-- #============= ORI CODE ============== --}}
{{--         <div class="modal fade" id="bookingModal" tabindex="-1"> --}}
{{--           <div class="modal-dialog"> --}}
{{--             <div class="modal-content"> --}}
{{--               <div class="modal-header"> --}}
{{--                 <h5 class="modal-title">Tempahan Bilik Mesyuarat</h5> --}}
{{--                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
{{--               </div> --}}
{{--               <div class="modal-body"> --}}
{{--                 <a href="{{ route('adminbooking.searchroomadmin') }}"> --}}
{{--                   <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                     <div class="card-body" style="padding: 10px;"> --}}
{{--                           <div class="d-flex align-items-center"> --}}
{{--                             <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                               <i class="bi bi-search"></i> --}}
{{--                             </div> --}}
{{--                             <div class="ps-3"> --}}
{{--                               <h6 style="font-size: 22px;">Cari Ketersediaan Bilik</h6> --}}
{{--                             </div> --}}
{{--                           </div> --}}
{{--                     </div> --}}
{{--                   </div> --}}
{{--                 </a> --}}

{{--                 <a href="{{ route('adminbooking.systemcalendaradmin') }}"> --}}
{{--                   <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                     <div class="card-body" style="padding: 10px;"> --}}
{{--                           <div class="d-flex align-items-center"> --}}
{{--                             <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                               <i class="bi bi-calendar"></i> --}}
{{--                             </div> --}}
{{--                             <div class="ps-3"> --}}
{{--                               <h6 style="font-size: 22px;">Kalendar</h6> --}}
{{--                             </div> --}}
{{--                           </div> --}}
{{--                     </div> --}}
{{--                   </div> --}}
{{--                 </a> --}}

{{--                 <a href="{{ route('adminbooking.booking.indexadmin') }}"> --}}
{{--                   <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                     <div class="card-body" style="padding: 10px;"> --}}
{{--                           <div class="d-flex align-items-center"> --}}
{{--                             <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                               <i class="bi bi-calendar-check"></i> --}}
{{--                             </div> --}}
{{--                             <div class="ps-3"> --}}
{{--                               <h6 style="font-size: 22px;">Tempahan</h6> --}}
{{--                             </div> --}}
{{--                           </div> --}}
{{--                     </div> --}}
{{--                   </div> --}}
{{--                 </a> --}}

{{--                 <a href="{{ route('adminbooking.rooms.index') }}"> --}}
{{--                   <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                     <div class="card-body" style="padding: 10px;"> --}}
{{--                           <div class="d-flex align-items-center"> --}}
{{--                             <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                               <i class="bi bi-door-open"></i> --}}
{{--                             </div> --}}
{{--                             <div class="ps-3"> --}}
{{--                               <h6 style="font-size: 22px;">Bilik</h6> --}}
{{--                             </div> --}}
{{--                           </div> --}}
{{--                     </div> --}}
{{--                   </div> --}}
{{--                 </a> --}}
{{--               </div> --}}
{{--             </div> --}}
{{--           </div> --}}
{{--         </div><!-- End Booking Submenu Modal--> --}}
{{-- #================================ --}}
{{-- 25 Nov 2026: new popup design (svc-modal); same links and role checks. --}}
<div class="modal fade svc-modal" id="bookingModal" tabindex="-1" style="--svc-accent:#2F6F9F;--svc-tint:#E6F0F8;">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <div class="svc-mh-icon"><i class="bi bi-calendar-check"></i></div>
        <div class="svc-mh-text">
          <h5 class="modal-title">Tempahan Bilik Mesyuarat</h5>
          <div class="svc-mh-sub">Search availability, view the calendar and manage bookings.</div>
        </div>
        <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
      </div>
      <div class="modal-body">
                <a class="svc-opt" href="{{ route('adminbooking.searchroomadmin') }}"><span class="svc-opt-icon"><i class="bi bi-search"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Cari Ketersediaan Bilik</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>

                <a class="svc-opt" href="{{ route('adminbooking.systemcalendaradmin') }}"><span class="svc-opt-icon"><i class="bi bi-calendar"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Kalendar</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>

                <a class="svc-opt" href="{{ route('adminbooking.booking.indexadmin') }}"><span class="svc-opt-icon"><i class="bi bi-calendar-check"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Tempahan</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>

                <a class="svc-opt" href="{{ route('adminbooking.rooms.index') }}"><span class="svc-opt-icon"><i class="bi bi-door-open"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Bilik</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
      </div>
    </div>
  </div>
</div>
{{-- #================================ --}}

      </div>
    </div>
    @endif

    {{-- Category: Archive & Records --}}
    @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ART_FOCAL')))
    <div class="svc-category">
      <div class="svc-cat-head" style="--svc-accent:#8A6D4E;">
        <i class="bi bi-archive"></i>
        <span class="svc-cat-title">Archive & Records</span>
      </div>
      <div class="svc-grid">

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ART_FOCAL'))
        <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#archivedModal" style="--svc-accent:#8A6D4E;--svc-tint:#F3ECE3;">
          <div class="svc-card-icon"><i class="bi bi-archive"></i></div>
          <div class="svc-card-title">Archived</div>
          <div class="svc-card-desc">Manage and retrieve archived records for easy reference and access</div>
          <span class="svc-cta">Open</span>
        </div>
        <!-- Archived Modal -->
{{-- #============= ORI CODE ============== --}}
{{--         <div class="modal fade" id="archivedModal" tabindex="-1"> --}}
{{--           <div class="modal-dialog"> --}}
{{--             <div class="modal-content"> --}}
{{--               <div class="modal-header"> --}}
{{--                 <h5 class="modal-title">Archived</h5> --}}
{{--                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
{{--               </div> --}}
{{--               <div class="modal-body"> --}}

{{--                 @if (Auth::check()) --}}
{{--                 @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ART_FOCAL')) --}}
{{--                 <a href="{{ route('arts.art.indexAll') }}"> --}}
{{--                   <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                     <div class="card-body" style="padding: 10px;"> --}}
{{--                           <div class="d-flex align-items-center"> --}}
{{--                             <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                               <i class="bi bi-file-earmark-medical"></i> --}}
{{--                             </div> --}}
{{--                             <div class="ps-3"> --}}
{{--                               <h6 style="font-size: 22px;">ART</h6> --}}
{{--                               <span>Antigen Rapid Test</span> --}}
{{--                             </div> --}}
{{--                           </div> --}}
{{--                     </div> --}}
{{--                   </div> --}}
{{--                 </a> --}}
{{--                 @endif --}}
{{--                 @endif --}}

{{--                 @if (Auth::check()) --}}
{{--                 @if (Auth::user()->hasRole('ROLE_SUPERADMIN')) --}}
{{--                 <a href="{{ route('borang.borangs.indexadmin') }}"> --}}
{{--                   <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                     <div class="card-body" style="padding: 10px;"> --}}
{{--                           <div class="d-flex align-items-center"> --}}
{{--                             <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                               <i class="bi bi-gear-wide-connected"></i> --}}
{{--                             </div> --}}
{{--                             <div class="ps-3"> --}}
{{--                               <h6 style="font-size: 22px;">MESH Request Form</h6> --}}
{{--                             </div> --}}
{{--                           </div> --}}
{{--                     </div> --}}
{{--                   </div> --}}
{{--                 </a> --}}
{{--                 @endif --}}
{{--                 @endif --}}

{{--                 @if (Auth::check()) --}}
{{--                 @if (Auth::user()->hasRole('ROLE_SUPERADMIN')) --}}
{{--                 <a href="{{ route('pps.pps.index') }}"> --}}
{{--                   <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                     <div class="card-body" style="padding: 10px;"> --}}
{{--                           <div class="d-flex align-items-center"> --}}
{{--                             <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                               <i class="bi bi-person"></i> --}}
{{--                             </div> --}}
{{--                             <div class="ps-3"> --}}
{{--                               <h6 style="font-size: 22px;">One Stop Centre Visitor</h6> --}}
{{--                             </div> --}}
{{--                           </div> --}}
{{--                     </div> --}}
{{--                   </div> --}}
{{--                 </a> --}}
{{--                 @endif --}}
{{--                 @endif --}}

{{--                 @if (Auth::check()) --}}
{{--                 @if (Auth::user()->hasRole('ROLE_ART_FOCAL')) --}}
{{--                 <a href="{{ route('users.user.create') }}"> --}}
{{--                   <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
{{--                     <div class="card-body" style="padding: 10px;"> --}}
{{--                           <div class="d-flex align-items-center"> --}}
{{--                             <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
{{--                               <i class="bi bi-person-plus"></i> --}}
{{--                             </div> --}}
{{--                             <div class="ps-3"> --}}
{{--                               <h6 style="font-size: 22px;">User Create</h6> --}}
{{--                             </div> --}}
{{--                           </div> --}}
{{--                     </div> --}}
{{--                   </div> --}}
{{--                 </a> --}}
{{--                 @endif --}}
{{--                 @endif --}}

{{--               </div> --}}
{{--             </div> --}}
{{--           </div> --}}
{{--         </div><!-- End Archived Modal--> --}}
{{-- #================================ --}}
{{-- 25 Nov 2026: new popup design (svc-modal); same links and role checks. --}}
<div class="modal fade svc-modal" id="archivedModal" tabindex="-1" style="--svc-accent:#5B6188;--svc-tint:#EEF0F6;">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <div class="svc-mh-icon"><i class="bi bi-archive-fill"></i></div>
        <div class="svc-mh-text">
          <h5 class="modal-title">Archived</h5>
          <div class="svc-mh-sub">Archived services and records.</div>
        </div>
        <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
      </div>
      <div class="modal-body">

                @if (Auth::check())
                @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ART_FOCAL'))
                <a class="svc-opt" href="{{ route('arts.art.indexAll') }}"><span class="svc-opt-icon"><i class="bi bi-file-earmark-medical"></i></span><span class="svc-opt-text"><span class="svc-opt-title">ART</span><span class="svc-opt-desc">Antigen Rapid Test</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                @endif
                @endif

                @if (Auth::check())
                @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
                <a class="svc-opt" href="{{ route('borang.borangs.indexadmin') }}"><span class="svc-opt-icon"><i class="bi bi-gear-wide-connected"></i></span><span class="svc-opt-text"><span class="svc-opt-title">MESH Request Form</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                @endif
                @endif

                @if (Auth::check())
                @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
                <a class="svc-opt" href="{{ route('pps.pps.index') }}"><span class="svc-opt-icon"><i class="bi bi-person"></i></span><span class="svc-opt-text"><span class="svc-opt-title">One Stop Centre Visitor</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                @endif
                @endif

                @if (Auth::check())
                @if (Auth::user()->hasRole('ROLE_ART_FOCAL'))
                <a class="svc-opt" href="{{ route('users.user.create') }}"><span class="svc-opt-icon"><i class="bi bi-person-plus"></i></span><span class="svc-opt-text"><span class="svc-opt-title">User Create</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                @endif
                @endif

      </div>
    </div>
  </div>
</div>
{{-- #================================ --}}
        @endif
        @endif

      </div>
    </div>
    @endif

  </section>

  <script>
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

@endsection


{{-- live code below --}}


@extends('layouts.app-all')

@section('title', 'Super Admin')

@section('content')


<style>
  /* ======= NEW services layout (svc- prefixed so it can't clash with
     admin.css's bare .card/.grid rules used everywhere else in the app) ======= */
  .svc-search-wrap{ position:relative; max-width:420px; margin:0 0 16px auto; }
  .svc-search-wrap input{
    width:100%; padding:11px 14px 11px 40px; border-radius:10px;
    border:1px solid #e6e9f2; background:#fff; font-size:14px; color:#1c1934;
    outline:none; transition:border-color .15s ease, box-shadow .15s ease;
  }
  .svc-search-wrap input:focus{ border-color:#1e40af; box-shadow:0 0 0 3px rgba(30,64,175,.1); }
  .svc-search-wrap svg{ position:absolute; left:13px; top:50%; transform:translateY(-50%); width:16px; height:16px; stroke:#5b6188; pointer-events:none; }

  .svc-dashboard{ margin-top:6px; }
  .svc-category{ margin-bottom:34px; }
  .svc-cat-head{
    display:flex; align-items:center; gap:10px;
    margin-bottom:16px; padding-left:13px; border-left:3px solid var(--svc-accent,#4154f1);
  }
  .svc-cat-head > i{ color:var(--svc-accent,#4154f1); font-size:18px; }
  .svc-cat-title{
    font-size:14px; font-weight:700; letter-spacing:.03em; text-transform:uppercase; color:#1c1934;
  }

  .svc-grid{ display:grid; grid-template-columns:repeat(auto-fill, minmax(260px, 1fr)); gap:14px; }

  .svc-card{
    background:#fff; border:1px solid #e6e9f2; border-radius:13px; padding:16px;
    display:flex; flex-direction:column; gap:10px; text-decoration:none; color:inherit;
    box-shadow:0 1px 3px rgba(30,64,175,.06);
    transition:box-shadow .15s ease, transform .12s ease;
  }
  .svc-card:hover{ box-shadow:0 10px 26px rgba(30,64,175,.18); transform:translateY(-2px); color:inherit; text-decoration:none; }
  .svc-card-icon{
    width:38px; height:38px; border-radius:10px; background:var(--svc-accent,#4154f1); color:#fff;
    display:flex; align-items:center; justify-content:center; font-size:17px;
  }
  .svc-card-title{ font-size:15.5px; font-weight:700; color:#1c1934; }
  .svc-card-sub{ font-size:12.5px; color:#5b6188; margin-top:-6px; }
  .svc-card-desc{ font-size:12.5px; color:#5b6188; line-height:1.55; flex:1; }
  .svc-cta{
    align-self:flex-start; font-size:12.5px; font-weight:600; color:var(--svc-accent,#4154f1);
    background:var(--svc-tint,#eef0fb); padding:6px 14px; border-radius:8px;
  }

  /* filtered-out state used by the search box below */
  .svc-card[hidden], .svc-category[hidden]{ display:none; }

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
</style>


  <?php
    $pagename = "Super_Admin_Dashboard";
  ?>

  <div class="pagetitle">
      <h1>Super Admin</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active">Super Admin</li>
        </ol>
      </nav>
    </div>


<div class="svc-search-wrap">
  <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
  <input id="svcSearchInput" type="text" autocomplete="off" placeholder="Search services">
</div>

 

  <section class="svc-dashboard" id="svcAllServicesList">

    {{-- Category: Human Resource --}}
    @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_SSM') || Auth::user()->hasRole('ROLE_ACT') || Auth::user()->hasRole('ROLE_PERJAWATAN') || Auth::user()->hasRole('ROLE_BAKI_CUTI')))
    <div class="svc-category">
      <div class="svc-cat-head" style="--svc-accent:#6656A3;">
        <i class="bi bi-person-badge"></i>
        <span class="svc-cat-title">Human Resource</span>
      </div>
      <div class="svc-grid">

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_SSM') || Auth::user()->hasRole('ROLE_ACT') || Auth::user()->hasRole('ROLE_PERJAWATAN') || Auth::user()->hasRole('ROLE_BAKI_CUTI'))
        <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#ssmInternalModal" style="--svc-accent:#6656A3;--svc-tint:#EFEBF8;">
          <div class="svc-card-icon"><i class="bi bi-briefcase-fill"></i></div>
          <div class="svc-card-title">My SSM</div>
          <div class="svc-card-desc">Manage and activate SSM accounts, update personal information and documents, and submit enquiries related to SSM services.</div>
          <span class="svc-cta">Open</span>
        </div>
        <!-- SSM Modal -->
        {{-- #============= ORI CODE ============== --}}
        {{-- <div class="modal fade" id="ssmInternalModal" tabindex="-1"> --}}
        {{-- <div class="modal-dialog"> --}}
        {{-- <div class="modal-content"> --}}
        {{-- <div class="modal-header"> --}}
        {{-- <h5 class="modal-title">My SSM</h5> --}}
        {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
        {{-- </div> --}}
        {{-- <div class="modal-body"> --}}

        {{-- @if (Auth::check()) --}}
        {{-- @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_SSM')) --}}
        {{-- <a href="{{ route('ssms.ssm.indexall') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-person-check"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Activate SSM Account</h6> --}}
        {{-- <span>Sistem Sumber Manusia</span> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="{{ route('ssmrequests.ssmrequest.indexall') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-person-plus"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">SSM Request Admin</h6> --}}
        {{-- <span>Sistem Sumber Manusia</span> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="{{ route('ssmrequests.ssmrequest.indexpermohonan') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-person-plus"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">SSM Application</h6> --}}
        {{-- <span>Sistem Sumber Manusia</span> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}
        {{-- @endif --}}
        {{-- @endif --}}

        {{-- <!-- INFO SUBMENU --> --}}
        {{-- @if (Auth::check()) --}}
        {{-- @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ACT') || Auth::user()->hasRole('ROLE_BAKI_CUTI')) --}}
        {{-- <div type="button" data-bs-toggle="modal" data-bs-target="#infoModal"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px; cursor: pointer;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-info-lg"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Information</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- @endif --}}
        {{-- @endif --}}

        {{-- <!-- EMPLOYEE MOVEMENT --> --}}
        {{-- @if (Auth::check()) --}}
        {{-- @if (Auth::user()->hasRole('ROLE_SUPERADMIN')) --}}
        {{-- <a href="{{ route('emovements.emovement.index') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-person"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Employee Movement</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}
        {{-- @endif --}}
        {{-- @endif --}}

        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div><!-- End SSM Modal--> --}}
        {{-- #================================ --}}
        {{-- Modernised My SSM modal (5 Nov 2026, same "Design A: Row list" as the other Super Admin modals): same links, labels and --}}
        {{-- role checks as before. "Information" still opens the Info submenu modal. Styles: svc-modal / svc-opt block in the <style> at the top. --}}
        <div class="modal fade svc-modal" id="ssmInternalModal" tabindex="-1" style="--svc-accent:#6656A3;--svc-tint:#EFEBF8;">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <div class="svc-mh-icon"><i class="bi bi-briefcase-fill"></i></div>
                <div class="svc-mh-text">
                  <h5 class="modal-title">My SSM</h5>
                  <div class="svc-mh-sub">Sistem Sumber Manusia: SSM accounts, requests, information and employee movement.</div>
                </div>
                <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
              </div>
              <div class="modal-body">

                @if (Auth::check())
                @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_SSM'))
                <a class="svc-opt" href="{{ route('ssms.ssm.indexall') }}"><span class="svc-opt-icon"><i class="bi bi-person-check"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Activate SSM Account</span><span class="svc-opt-desc">Sistem Sumber Manusia</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="{{ route('ssmrequests.ssmrequest.indexall') }}"><span class="svc-opt-icon"><i class="bi bi-person-gear"></i></span><span class="svc-opt-text"><span class="svc-opt-title">SSM Request Admin</span><span class="svc-opt-desc">Sistem Sumber Manusia</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="{{ route('ssmrequests.ssmrequest.indexpermohonan') }}"><span class="svc-opt-icon"><i class="bi bi-person-plus"></i></span><span class="svc-opt-text"><span class="svc-opt-title">SSM Application</span><span class="svc-opt-desc">Sistem Sumber Manusia</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                @endif
                @endif

                <!-- INFO SUBMENU -->
                @if (Auth::check())
                @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ACT') || Auth::user()->hasRole('ROLE_BAKI_CUTI'))
                <div class="svc-opt" role="button" tabindex="0" data-bs-toggle="modal" data-bs-target="#infoModal" style="cursor: pointer;"><span class="svc-opt-icon"><i class="bi bi-info-lg"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Information</span></span><i class="bi bi-chevron-right svc-opt-go"></i></div>
                @endif
                @endif

                <!-- EMPLOYEE MOVEMENT -->
                @if (Auth::check())
                @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
                <a class="svc-opt" href="{{ route('emovements.emovement.index') }}"><span class="svc-opt-icon"><i class="bi bi-arrow-left-right"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Employee Movement</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                @endif
                @endif

              </div>
            </div>
          </div>
        </div><!-- End SSM Modal-->
        {{-- #================================ --}}

        <!-- INFO Submenu Modal -->
        <div class="modal fade" id="infoModal" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Info</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">

                @if (Auth::check())
                @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ACT'))
                <a href="{{ route('cutis.cuti.index') }}">
                  <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                    <div class="card-body" style="padding: 10px;">
                          <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                              <i class="bi bi-calendar-week"></i>
                            </div>
                            <div class="ps-3">
                              <h6 style="font-size: 22px;">Cuti</h6>
                            </div>
                          </div>
                    </div>
                  </div>
                </a>

                <a href="{{ route('actings.acting.index') }}">
                  <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                    <div class="card-body" style="padding: 10px;">
                          <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                              <i class="bi bi-diagram-2"></i>
                            </div>
                            <div class="ps-3">
                              <h6 style="font-size: 22px;">Memangku</h6>
                            </div>
                          </div>
                    </div>
                  </div>
                </a>

                <a href="{{ route('bersaras.bersara.index') }}">
                  <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                    <div class="card-body" style="padding: 10px;">
                          <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                              <i class="bi bi-calendar-event"></i>
                            </div>
                            <div class="ps-3">
                              <h6 style="font-size: 22px;">Bersara</h6>
                            </div>
                          </div>
                    </div>
                  </div>
                </a>
                @endif
                @endif

                @if (Auth::check())
                @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_BAKI_CUTI'))
                <a href="{{ route('bakicuti.bakicutis.indexadmin') }}">
                  <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                    <div class="card-body" style="padding: 10px;">
                          <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                              <i class="bi bi-calendar-week"></i>
                            </div>
                            <div class="ps-3">
                              <h6 style="font-size: 22px;">Baki Cuti</h6>
                            </div>
                          </div>
                    </div>
                  </div>
                </a>
                @endif
                @endif

              </div>
            </div>
          </div>
        </div><!-- End INFO Submenu Modal-->
        @endif
        @endif

        {{-- Tiket Aduan SSM (SSM Helpdesk), officer side. The page is Super Admin only (routes/web.php), so only Super Admin sees this card --}}
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <a class="svc-card" href="{{ route('ssm-service-desk.index') }}" style="--svc-accent:#6656A3;--svc-tint:#EFEBF8;">
          <div class="svc-card-icon"><i class="bi bi-ticket-detailed"></i></div>
          <div class="svc-card-title">Tiket Aduan SSM</div>
          <div class="svc-card-sub">SSM Helpdesk · request tickets</div>
          <div class="svc-card-desc">Track SSM requests from receipt to resolution: overview dashboard, all tickets, new ticket forms and turnaround (TPOR) settings.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif

      </div>
    </div>
    @endif

    {{-- Category: Communication & Notifications --}}
    @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ONS_ADMIN')))
    <div class="svc-category">
      <div class="svc-cat-head" style="--svc-accent:#1F7A8C;">
        <i class="bi bi-megaphone"></i>
        <span class="svc-cat-title">Communication & Notifications</span>
      </div>
      <div class="svc-grid">

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ONS_ADMIN'))
        <a class="svc-card" href="{{ route('onlinenotifications.onlinenotification.index') }}" style="--svc-accent:#1F7A8C;--svc-tint:#E7F4F5;">
          <div class="svc-card-icon"><i class="bi bi-phone-vibrate"></i></div>
          <div class="svc-card-title">MNS</div>
          <div class="svc-card-sub">MESH Notification Service</div>
          <div class="svc-card-desc">Broadcast official messages and documents to multiple recipients simultaneously via WhatsApp using the WhatsApp API.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <a class="svc-card" href="{{ route('linkup.indexsadmin') }}" style="--svc-accent:#1F7A8C;--svc-tint:#E7F4F5;">
          <div class="svc-card-icon"><i class="bi bi-link-45deg"></i></div>
          <div class="svc-card-title">MLS</div>
          <div class="svc-card-sub">MESH Link Sharing</div>
          <div class="svc-card-desc">Generate shortened links and QR codes for easy sharing and reference.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif
        
        <!-- FSM moved from Nav Bar to Services (Sept 2026)--> 
      <a class="svc-card" href="{{ route('fsm.fsm.index') }}" style="--svc-accent:#1F7A8C;--svc-tint:#E7F4F5;">
      <div class="svc-card-icon"><i class="bi bi-link-45deg"></i></div>
        <div class="svc-card-title">FSD</div>
        <div class="svc-card-sub">File Sharing Drive</div>
        <div class="svc-card-desc">Upload, organize and share files and folders.</div>
        <span class="svc-cta">Open</span>
      </a>

      </div>
    </div>
    @endif

    {{-- Category: Attendance & Events --}}
    @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_QUESTION&ANSWER') || Auth::user()->hasRole('ROLE_MOEEVENT') || Auth::user()->hasRole('ROLE_SLIPKEHADIRAN')))
    <div class="svc-category">
      <div class="svc-cat-head" style="--svc-accent:#B9762E;">
        <i class="bi bi-calendar-check"></i>
        <span class="svc-cat-title">Attendance & Events</span>
      </div>
      <div class="svc-grid">

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_QUESTION&ANSWER'))
        <a class="svc-card" href="{{ route('st.soalantaklimat.indexadmin') }}" style="--svc-accent:#B9762E;--svc-tint:#F8EEE1;">
          <div class="svc-card-icon"><i class="bi bi-file-text"></i></div>
          <div class="svc-card-title">Q&A</div>
          <div class="svc-card-sub">Q&A Service</div>
          <div class="svc-card-desc">Submit and track questions/responses anonymously for training or event purposes </div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_MOEEVENT'))
        <a class="svc-card" href="{{ route('moeevent.moeevent.indexadmin') }}" style="--svc-accent:#B9762E;--svc-tint:#F8EEE1;">
          <div class="svc-card-icon"><i class="bi bi-card-heading"></i></div>
          <div class="svc-card-title">MEA</div>
          <div class="svc-card-sub">MESH Event Attendance</div>
          <div class="svc-card-desc">Manage attendance for Ministry activities, including participant check-in and attendance records for meetings, discussions, training sessions, and other official activities.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_SLIPKEHADIRAN'))
        <a class="svc-card" href="{{ route('sk.slipkedatangan.indexadmin') }}" style="--svc-accent:#B9762E;--svc-tint:#F8EEE1;">
          <div class="svc-card-icon"><i class="bi bi-building"></i></div>
          <div class="svc-card-title">MAS</div>
          <div class="svc-card-sub">MESH Attendance Slip</div>
          <div class="svc-card-desc">Attendance slips for Ministry events and training sessions.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

      </div>
    </div>
    @endif

    {{-- Category: Support Requests --}}
    @if (Auth::check() && Auth::user()->hasRole('ROLE_SUPERADMIN'))
    <div class="svc-category">
      <div class="svc-cat-head" style="--svc-accent:#B33A5B;">
        <i class="bi bi-file-code"></i>
        <span class="svc-cat-title">Support Requests</span>
      </div>
      <div class="svc-grid">

        <a class="svc-card" href="{{ route('devops-request.indexadmin') }}" style="--svc-accent:#B33A5B;--svc-tint:#F9E9EE;">
          <div class="svc-card-icon"><i class="bi bi-gear-wide-connected"></i></div>
          <div class="svc-card-title">DRF</div>
          <div class="svc-card-sub">DevOps Request Form</div>
          <div class="svc-card-desc">Submit requests for technical consultation, system development, enhancements, and other IT-related services based on departmental needs.</div>
          <span class="svc-cta">Open</span>
        </a>

        <a class="svc-card" href="{{ route('support-center.index') }}" style="--svc-accent:#B33A5B;--svc-tint:#F9E9EE;">
          <div class="svc-card-icon"><i class="bi bi-headset"></i></div>
          <div class="svc-card-title">DSS</div>
          <div class="svc-card-sub">DevOps Support Service</div>
          <div class="svc-card-desc">Manage, monitor, and coordinate technical support requests through the DevOps Support Desk.</div>
          <span class="svc-cta">Open</span>
        </a>

        <a class="svc-card" href="{{ route('soalanbiskita.soalanbiskita.indexadmin') }}" style="--svc-accent:#B33A5B;--svc-tint:#F9E9EE;">
          <div class="svc-card-icon"><i class="bi bi-question-square"></i></div>
          <div class="svc-card-title">MOE Enquries</div>
          <div class="svc-card-desc">Send a general enquiry to the Ministry of Education.</div>
          <span class="svc-cta">Open</span>
        </a>

      </div>
    </div>
    @endif

    {{-- Category: Other Services --}}
    @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_BNS') || Auth::user()->hasRole('ROLE_TEGAHAN')))
    <div class="svc-category">
      <div class="svc-cat-head" style="--svc-accent:#52618C;">
        <i class="bi bi-gear"></i>
        <span class="svc-cat-title">Other Services</span>
      </div>
      <div class="svc-grid">

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_BNS'))
        <a class="svc-card" href="{{ route('bn.banner.index') }}" style="--svc-accent:#52618C;--svc-tint:#EBEDF5;">
          <div class="svc-card-icon"><i class="bi bi-view-list"></i></div>
          <div class="svc-card-title">MB</div>
          <div class="svc-card-sub">MESH Banner</div>
          <div class="svc-card-desc">Manage the informational banners shown on the MESH homepage.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <a class="svc-card" href="{{ route('announcement.announcementadmin') }}" style="--svc-accent:#52618C;--svc-tint:#EBEDF5;">
          <div class="svc-card-icon"><i class="bi bi-megaphone"></i></div>
          <div class="svc-card-title">MA</div>
          <div class="svc-card-sub">MESH Announcement</div>
          <div class="svc-card-desc">Manage and Publish announcements to all MESH users.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <a class="svc-card" href="{{ route('news.newsadmin') }}" style="--svc-accent:#52618C;--svc-tint:#EBEDF5;">
          <div class="svc-card-icon"><i class="bi bi-newspaper"></i></div>
          <div class="svc-card-title">MN</div>
          <div class="svc-card-sub">MESH News</div>
          <div class="svc-card-desc">Manage and Publish news articles and updates on MESH.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        {{-- MPC (Prohibited Company) remains disabled — see git history to restore --}}

      </div>
    </div>
    @endif

    {{-- Category: Internal (source comment calls this "Operations") --}}
    @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_CCA_ADMIN') || Auth::user()->hasRole('ROLE_CCA_FOCAL') || Auth::user()->hasRole('ROLE_PERJAWATAN') || Auth::user()->hasRole('ROLE_PRESTASI')))
    <div class="svc-category">
      <div class="svc-cat-head" style="--svc-accent:#3B7A55;">
        <i class="bi bi-building"></i>
        <span class="svc-cat-title">Internal</span>
      </div>
      <div class="svc-grid">

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#eminitModal" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-collection"></i></div>
          <div class="svc-card-title">D Flow</div>
          <div class="svc-card-sub">Documentation Flow</div>
          <div class="svc-card-desc">Create, track, and action official e-memos routed to your department.</div>
          <span class="svc-cta">Open</span>
        </div>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_HRIDS'))
        <a class="svc-card" href="{{ route('pj.landingpage') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-database"></i></div>
          <div class="svc-card-title">HRIDS</div>
          <div class="svc-card-sub">Human Resources Integrated Database System</div>
          <div class="svc-card-desc">Manage and maintain human resources data across the Ministry of Education through an integrated platform</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_HRIDS') || Auth::user()->hasRole('ROLE_HRIDS_NONTEACHING') || Auth::user()->hasRole('ROLE_HRIDS_EXEC') || Auth::user()->hasRole('ROLE_HRIDS_HOD_TEACHING') || Auth::user()->hasRole('ROLE_HRIDS_HOD_NONTEACHING'))
        <a class="svc-card" href="{{ Route::has('hrm.index') ? route('hrm.index') : '#' }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-database"></i></div>
          <div class="svc-card-title">HRM</div>
          <div class="svc-card-sub">Human Resources Management</div>
          <div class="svc-card-desc">Manage and maintain human resources data across the Ministry of Education through an integrated platform</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_CCA_ADMIN') || Auth::user()->hasRole('ROLE_CCA_FOCAL') || Auth::user()->hasRole('ROLE_PERJAWATAN') || Auth::user()->hasRole('ROLE_PRESTASI'))
        <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#inventoryModal" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-file-earmark-arrow-up-fill"></i></div>
          <div class="svc-card-title">CMS</div>
          <div class="svc-card-sub">Curriculum Materials Service</div>
          <div class="svc-card-desc">Manage applications and services related to curriculum materials.</div>
          <span class="svc-cta">Open</span>
        </div>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_CCA_ADMIN') || Auth::user()->hasRole('ROLE_CCA_FOCAL'))
        <a class="svc-card" href="{{ route('cca.cca.indexAll') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bx bx-bus-school"></i></div>
          <div class="svc-card-title">CCAM</div>
          <div class="svc-card-sub">Co-Curriculum Activities Management</div>
          <div class="svc-card-desc">Manage and coordinate co-curriculum activities.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#perumahandaModal" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-bank2"></i></div>
          <div class="svc-card-title">Housing</div>
          <div class="svc-card-sub">Housing Management</div>
          <div class="svc-card-desc">Administer housing allocations for Ministry staff.</div>
          <span class="svc-cta">Open</span>
        </div>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <a class="svc-card" href="{{ route('personnelid.personnelids.index') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-file-medical"></i></div>
          <div class="svc-card-title">Personnel ID</div>
          <div class="svc-card-desc">Manage and issue staff identification records.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#studentPengawasModal" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-flag"></i></div>
          <div class="svc-card-title">Students & School Staff</div>
          <div class="svc-card-sub">Attendance Event</div>
          <div class="svc-card-desc">Track attendance across students and school staff.</div>
          <span class="svc-cta">Open</span>
        </div>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_PERJAWATAN'))
        <a class="svc-card" href="{{ route('perjawatan.perjawatan.index') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-bank2"></i></div>
          <div class="svc-card-title">Post Establishment Management</div>
          <div class="svc-card-desc">Manage approved staffing posts and establishment records.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_PRESTASI'))
        <a class="svc-card" href="{{ route('prestasi.prestasi.indexadmin') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-bookmark-star-fill"></i></div>
          <div class="svc-card-title">Performance</div>
          <div class="svc-card-desc">Review staff performance records and appraisals.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_CCA_ADMIN') || Auth::user()->hasRole('ROLE_CCA_FOCAL') || Auth::user()->hasRole('ROLE_PERJAWATAN') || Auth::user()->hasRole('ROLE_PRESTASI'))
        <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#dkModal" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-file-earmark-arrow-up-fill"></i></div>
          <div class="svc-card-title">Attendance Data</div>
          <div class="svc-card-desc">Upload and manage attendance datasets across departments.</div>
          <span class="svc-cta">Open</span>
        </div>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <a class="svc-card" href="{{ route('feedbacks.feedback.indexadmin') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-chat-dots"></i></div>
          <div class="svc-card-title">One Stop Centre Feedback</div>
          <div class="svc-card-desc">Review feedback submitted through the One Stop Centre.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        <!--DICTHR--> 
        {{-- Added DICT HR and TPAWSE service cards, linking to routes/dicthr.php and routes/tpawse.php --}}
        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <a class="svc-card" href="{{ route('dicthr.index') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-person-badge"></i></div>
          <div class="svc-card-title">DICT HR</div>
          <div class="svc-card-sub">DICT Human Resources</div>
          <div class="svc-card-desc">Manage DICT staff biodata, training, leave, and employment records.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        <!--TPAWSE--> 
        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
        <a class="svc-card" href="{{ route('tpawse.portal.index') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-clipboard-check"></i></div>
          <div class="svc-card-title">TPAWSE</div>
          <div class="svc-card-desc">Penilaian Prestasi Guru</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        <!-- SPIS --> 

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_SPIS_ADMIN'))

        <a class="svc-card"  href="{{ route('spis.index') }}" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="svc-card-icon"><i class="bi bi-chat-dots"></i></div>
          <div class="svc-card-title">SPIS</div>
          <div class="svc-card-desc">Strategic Performance Info System</div>
          <span class="svc-cta">Open</span>
        </a>
                    
        @endif
        @endif
              

               

        {{-- #============= ORI CODE ============== --}}
        {{-- <!-- D Flow TINDAKAN Submenu Modal --> --}}
        {{-- <div class="modal fade" id="eminitModal" tabindex="-1"> --}}
        {{-- <div class="modal-dialog"> --}}
        {{-- <div class="modal-content"> --}}
        {{-- <div class="modal-header"> --}}
        {{-- <h5 class="modal-title">D Flow Action</h5> --}}
        {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
        {{-- </div> --}}
        {{-- <div class="modal-body"> --}}


        {{-- <a href="{{ route('eminit.eminit.indexeminitadmin') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-heading"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">List of D Flow</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}


        {{-- <a href="{{ route('eminit.eminit.indexeminit') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid #1F4E78; border-left: 4px solid #012970; margin-bottom: 20px; background-color: #EAF1FB;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #EAF1FB; width: 50px; height: 50px;"> --}}
        {{-- <i class="bi bi-card-list"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Create D Flow</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}



        {{-- <a href="{{ route('eminit.eminit.indexeminitaction') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid #1F4E78; border-left: 4px solid #012970; margin-bottom: 20px; background-color: #EAF1FB;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #EAF1FB; width: 50px; height: 50px;"> --}}
        {{-- <i class="bi bi-file-earmark-ruled-fill"></i> --}}

        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <div style="display: flex; align-items: center; gap: 10px;"> --}}
        {{-- <h6 style="font-size: 22px; margin: 0;">Assigned of D Flow</h6> --}}
        {{-- <h6 style=" --}}
        {{-- font-size: 26px; --}}
        {{-- display: inline-block; --}}
        {{-- background-color: #FFD700; /* yellow */ --}}
        {{-- color: white; --}}
        {{-- width: 50px; --}}
        {{-- height: 50px; --}}
        {{-- line-height: 50px; --}}
        {{-- text-align: center; --}}
        {{-- border-radius: 50%; --}}
        {{-- font-weight: bold; --}}
        {{-- margin: 0; --}}
        {{-- "> --}}
        {{-- {{ $totalEmemoTindakan ?? 0 }} --}}
        {{-- </h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="{{ route('adminsettings.adminsettingsdashboard') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-gear-fill"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Settings</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div><!-- End E-MEMO TINDAKAN Modal--> --}}
        {{-- #================================ --}}
        {{-- Modernised D Flow modal (5 Nov 2026, "Design A: Row list", same as the other three modals): same links, labels and --}}
        {{-- $totalEmemoTindakan count as before; the count is now a gold pill. "Create D Flow" and "Assigned of D Flow" keep their --}}
        {{-- original always-on blue highlight (svc-opt-mark). Styles: svc-modal / svc-opt block in the <style> at the top. --}}
        <!-- D Flow TINDAKAN Submenu Modal -->
        <div class="modal fade svc-modal" id="eminitModal" tabindex="-1" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <div class="svc-mh-icon"><i class="bi bi-file-earmark-text-fill"></i></div>
                <div class="svc-mh-text">
                  <h5 class="modal-title">D Flow Action</h5>
                  <div class="svc-mh-sub">Documentation Flow: create, track, and action official e-memos.</div>
                </div>
                <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
              </div>
              <div class="modal-body">
                <a class="svc-opt" href="{{ route('eminit.eminit.indexeminitadmin') }}"><span class="svc-opt-icon"><i class="bi bi-card-heading"></i></span><span class="svc-opt-text"><span class="svc-opt-title">List of D Flow</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt svc-opt-mark" href="{{ route('eminit.eminit.indexeminit') }}"><span class="svc-opt-icon"><i class="bi bi-plus-square"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Create D Flow</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt svc-opt-mark" href="{{ route('eminit.eminit.indexeminitaction') }}"><span class="svc-opt-icon"><i class="bi bi-file-earmark-ruled-fill"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Assigned of D Flow</span></span><span class="svc-opt-badge" title="Waiting for action">{{ $totalEmemoTindakan ?? 0 }}</span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="{{ route('adminsettings.adminsettingsdashboard') }}"><span class="svc-opt-icon"><i class="bi bi-gear-fill"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Settings</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
              </div>
            </div>
          </div>
        </div><!-- End E-MEMO TINDAKAN Modal-->
        {{-- #================================ --}}

        <!-- Basic Modal -->
        <div class="modal fade" id="perumahandaModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                      {{-- ADD START --}}
                      <div type="button" data-bs-toggle="modal" data-bs-target="#addModal">
                        <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                            <div class="card-body" style="padding: 10px;">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-plus-circle"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6 style="font-size: 22px;">Add</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                      {{-- ADD END --}}

                    <a href="https://mesh.moe.gov.bn/daperumahan/indexpenghuni">
                        <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                            <div class="card-body" style="padding: 10px;">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-card-list"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6 style="font-size: 22px;">Senarai Penghuni RS</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a href="https://mesh.moe.gov.bn/daperumahan/indexpemilik">
                        <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                            <div class="card-body" style="padding: 10px;">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-card-heading"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6 style="font-size: 22px;">Senarai Pemilik</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a href="https://mesh.moe.gov.bn/daperumahan/indexiq">
                        <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                            <div class="card-body" style="padding: 10px;">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-card-heading"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6 style="font-size: 22px;">Senarai IQ</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a href="https://mesh.moe.gov.bn/daperumahan/indexpenghuniiq">
                      <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                          <div class="card-body" style="padding: 10px;">
                              <div class="d-flex align-items-center">
                                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                      <i class="bi bi-card-list"></i>
                                  </div>
                                  <div class="ps-3">
                                      <h6 style="font-size: 22px;">Senarai Penghuni IQ</h6>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </a>

                  <a href="https://mesh.moe.gov.bn/daperumahan/indexmenunggu">
                    <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                        <div class="card-body" style="padding: 10px;">
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-card-list"></i>
                                </div>
                                <div class="ps-3">
                                    <h6 style="font-size: 22px;">Senarai Menunggu</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="https://mesh.moe.gov.bn/daperumahan/indexperumahan">
                    <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                        <div class="card-body" style="padding: 10px;">
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-card-list"></i>
                                </div>
                                <div class="ps-3">
                                    <h6 style="font-size: 22px;">Senarai Pemohon Mendapatkan Perumahan</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="https://mesh.moe.gov.bn/daperumahan/indexperumahan">
                    <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                        <div class="card-body" style="padding: 10px;">
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-card-list"></i>
                                </div>
                                <div class="ps-3">
                                    <h6 style="font-size: 22px;">Senarai Pemohon Penyewa RS Baharu</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="https://mesh.moe.gov.bn/daperumahan/indexrskosong">
                    <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                        <div class="card-body" style="padding: 10px;">
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-card-list"></i>
                                </div>
                                <div class="ps-3">
                                    <h6 style="font-size: 22px;">Senarai RS Kosong</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="https://mesh.moe.gov.bn/daperumahan/indexiqkosong">
                    <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                        <div class="card-body" style="padding: 10px;">
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-card-list"></i>
                                </div>
                                <div class="ps-3">
                                    <h6 style="font-size: 22px;">Senarai IQ Kosong</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="https://mesh.moe.gov.bn/daperumahan/indexarkib">
                    <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                        <div class="card-body" style="padding: 10px;">
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-card-list"></i>
                                </div>
                                <div class="ps-3">
                                    <h6 style="font-size: 22px;">Arkib</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                </div>
            </div>
        </div>
    </div><!-- End Basic Modal-->

        {{-- ADD MODAL --}}
        <div class="modal fade" id="addModal" tabindex="-1">
          <div class="modal-dialog">
              <div class="modal-content">
                  <div class="modal-header">
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                      <a href="https://mesh.moe.gov.bn/daperumahan/createpemilik">
                          <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                              <div class="card-body" style="padding: 10px;">
                                  <div class="d-flex align-items-center">
                                      <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                          <i class="bi bi-person-plus"></i>
                                      </div>
                                      <div class="ps-3">
                                          <h6 style="font-size: 22px;">Pemilik</h6>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </a>

                      <a href="https://mesh.moe.gov.bn/daperumahan/createmenunggu">
                          <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                              <div class="card-body" style="padding: 10px;">
                                  <div class="d-flex align-items-center">
                                      <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                          <i class="bi bi-person-plus"></i>
                                      </div>
                                      <div class="ps-3">
                                          <h6 style="font-size: 22px;">Menunggu</h6>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </a>

                      <a href="http://mesh.moe.gov.bn/daperumahan/status-rumah">
                          <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                              <div class="card-body" style="padding: 10px;">
                                  <div class="d-flex align-items-center">
                                      <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                          <i class="bi bi-house-add"></i>
                                      </div>
                                      <div class="ps-3">
                                          <h6 style="font-size: 22px;">Status Rumah</h6>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </a>

                  </div>
              </div>
          </div>
        </div>
        {{-- END ADD MODAL --}}

        {{-- #============= ORI CODE ============== --}}
        {{-- <!-- Student Pengawas Submenu Modal --> --}}
        {{-- <div class="modal fade" id="studentPengawasModal" tabindex="-1"> --}}
        {{-- <div class="modal-dialog"> --}}
        {{-- <div class="modal-content"> --}}
        {{-- <div class="modal-header"> --}}
        {{-- <h5 class="modal-title">Student & Pengawas</h5> --}}
        {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
        {{-- </div> --}}
        {{-- <div class="modal-body"> --}}
        {{-- <a href="{{ route('attendance.attendances.indexstudent') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-person-check"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Student</h6> --}}
        {{-- <span>List of Students</span> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="{{ route('attendance.attendances.indexstaff') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-person-plus"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Staff</h6> --}}
        {{-- <span>List of Staffs</span> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="{{ route('attendance.attendances.indexevent') }}"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-person-plus"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Event</h6> --}}
        {{-- <span>List of Events</span> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div><!-- End Student Pengawas Modal--> --}}

        {{-- <!-- INVENTORY Submenu Modal --> --}}
        {{-- <div class="modal fade" id="inventoryModal" tabindex="-1"> --}}
        {{-- <div class="modal-dialog"> --}}
        {{-- <div class="modal-content"> --}}
        {{-- <div class="modal-header"> --}}
        {{-- <h5 class="modal-title">Pengurusan Bahan-Bahan Kurikulum</h5> --}}
        {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
        {{-- </div> --}}
        {{-- <div class="modal-body"> --}}
        {{-- <a href="https://mesh.moe.gov.bn/inventory/indexadmin"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-list"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Pengurusan Bahan-Bahan Kurikulum</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="https://mesh.moe.gov.bn/inventory/indexsebutharga"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-heading"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Senarai Agihan & Pengesahan Penerimaan Bahan</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="https://mesh.moe.gov.bn/inventory/indexbook"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-heading"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Senarai Buku</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div><!-- End INVENTORY Modal--> --}}

        {{-- <!-- DATA KEHADIRAN Submenu Modal --> --}}
        {{-- <div class="modal fade" id="dkModal" tabindex="-1"> --}}
        {{-- <div class="modal-dialog"> --}}
        {{-- <div class="modal-content"> --}}
        {{-- <div class="modal-header"> --}}
        {{-- <h5 class="modal-title">Data Kehadiran</h5> --}}
        {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
        {{-- </div> --}}
        {{-- <div class="modal-body"> --}}
        {{-- <a href="https://mesh.moe.gov.bn/datakehadiran/indexadmin"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-list"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Masterlist</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="https://mesh.moe.gov.bn/datakehadiran/indexlist"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-heading"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Assigned Access</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="https://mesh.moe.gov.bn/datakehadiran/indexhadrah"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-heading"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Pasukan Hadrah</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="https://mesh.moe.gov.bn/datakehadiran/indexuniform"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-heading"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Pasukan Beruniform</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="https://mesh.moe.gov.bn/datakehadiran/indexpegawai"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-heading"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Pegawai & Kakitangan</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}

        {{-- <a href="https://mesh.moe.gov.bn/dkreport"> --}}
        {{-- <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;"> --}}
        {{-- <div class="card-body" style="padding: 10px;"> --}}
        {{-- <div class="d-flex align-items-center"> --}}
        {{-- <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"> --}}
        {{-- <i class="bi bi-card-heading"></i> --}}
        {{-- </div> --}}
        {{-- <div class="ps-3"> --}}
        {{-- <h6 style="font-size: 22px;">Dashboard</h6> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </a> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div><!-- End DATA KEHADIRAN Modal--> --}}
        {{-- #================================ --}}
        {{-- Modernised modals (5 Nov 2026, "Design A: Row list" from the preview): same links and labels as before, --}}
        {{-- options shown as rows with icon + arrow. Styles: the svc-modal / svc-opt block in the <style> at the top. --}}


        <!-- Student Pengawas Submenu Modal -->
        <div class="modal fade svc-modal" id="studentPengawasModal" tabindex="-1" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <div class="svc-mh-icon"><i class="bi bi-flag"></i></div>
                <div class="svc-mh-text">
                  <h5 class="modal-title">Student & Pengawas</h5>
                  <div class="svc-mh-sub">Attendance Event: track attendance across students and school staff.</div>
                </div>
                <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
              </div>
              <div class="modal-body">
                <a class="svc-opt" href="{{ route('attendance.attendances.indexstudent') }}"><span class="svc-opt-icon"><i class="bi bi-person-check"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Student</span><span class="svc-opt-desc">List of Students</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="{{ route('attendance.attendances.indexstaff') }}"><span class="svc-opt-icon"><i class="bi bi-person-badge"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Staff</span><span class="svc-opt-desc">List of Staffs</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="{{ route('attendance.attendances.indexevent') }}"><span class="svc-opt-icon"><i class="bi bi-calendar-event"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Event</span><span class="svc-opt-desc">List of Events</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
              </div>
            </div>
          </div>
        </div><!-- End Student Pengawas Modal-->

        <!-- INVENTORY Submenu Modal -->
        <div class="modal fade svc-modal" id="inventoryModal" tabindex="-1" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <div class="svc-mh-icon"><i class="bi bi-file-earmark-arrow-up-fill"></i></div>
                <div class="svc-mh-text">
                  <h5 class="modal-title">Pengurusan Bahan-Bahan Kurikulum</h5>
                  <div class="svc-mh-sub">Curriculum Materials Service</div>
                </div>
                <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
              </div>
              <div class="modal-body">
                <a class="svc-opt" href="https://mesh.moe.gov.bn/inventory/indexadmin"><span class="svc-opt-icon"><i class="bi bi-card-list"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Pengurusan Bahan-Bahan Kurikulum</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="https://mesh.moe.gov.bn/inventory/indexsebutharga"><span class="svc-opt-icon"><i class="bi bi-box-seam"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Senarai Agihan & Pengesahan Penerimaan Bahan</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="https://mesh.moe.gov.bn/inventory/indexbook"><span class="svc-opt-icon"><i class="bi bi-book"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Senarai Buku</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
              </div>
            </div>
          </div>
        </div><!-- End INVENTORY Modal-->

        <!-- DATA KEHADIRAN Submenu Modal -->
        <div class="modal fade svc-modal" id="dkModal" tabindex="-1" style="--svc-accent:#3B7A55;--svc-tint:#E9F3EC;">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <div class="svc-mh-icon"><i class="bi bi-file-earmark-arrow-up-fill"></i></div>
                <div class="svc-mh-text">
                  <h5 class="modal-title">Data Kehadiran</h5>
                  <div class="svc-mh-sub">Upload and manage attendance datasets across departments.</div>
                </div>
                <button type="button" class="btn-close svc-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
              </div>
              <div class="modal-body">
                <a class="svc-opt" href="https://mesh.moe.gov.bn/datakehadiran/indexadmin"><span class="svc-opt-icon"><i class="bi bi-card-list"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Masterlist</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="https://mesh.moe.gov.bn/datakehadiran/indexlist"><span class="svc-opt-icon"><i class="bi bi-person-lock"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Assigned Access</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="https://mesh.moe.gov.bn/datakehadiran/indexhadrah"><span class="svc-opt-icon"><i class="bi bi-music-note-beamed"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Pasukan Hadrah</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="https://mesh.moe.gov.bn/datakehadiran/indexuniform"><span class="svc-opt-icon"><i class="bi bi-flag"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Pasukan Beruniform</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="https://mesh.moe.gov.bn/datakehadiran/indexpegawai"><span class="svc-opt-icon"><i class="bi bi-people"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Pegawai & Kakitangan</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
                <a class="svc-opt" href="https://mesh.moe.gov.bn/dkreport"><span class="svc-opt-icon"><i class="bi bi-bar-chart-line"></i></span><span class="svc-opt-text"><span class="svc-opt-title">Dashboard</span></span><i class="bi bi-chevron-right svc-opt-go"></i></a>
              </div>
            </div>
          </div>
        </div><!-- End DATA KEHADIRAN Modal-->

        {{-- #================================ --}}

      </div>
    </div>
    @endif

    {{-- Category: Facilities --}}
    @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ACT') || Auth::user()->hasRole('ROLE_OSCROOM') || Auth::user()->hasRole('ROLE_OSC_OP') || Auth::user()->hasRole('ROLE_BOOKINGROOM_ADMIN')))
    <div class="svc-category">
      <div class="svc-cat-head" style="--svc-accent:#A24638;">
        <i class="bi bi-door-open"></i>
        <span class="svc-cat-title">Facilities</span>
      </div>
      <div class="svc-grid">

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_BOOKINGROOM_ADMIN'))
        <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#bookingModal" style="--svc-accent:#A24638;--svc-tint:#F7E9E6;">
          <div class="svc-card-icon"><i class="bi bi-door-open"></i></div>
          <div class="svc-card-title">MRB</div>
          <div class="svc-card-sub">Meeting Room Booking</div>
          <div class="svc-card-desc">Check availability, book, and manage meeting rooms for meetings, discussions, and official activities.</div>
          <span class="svc-cta">Open</span>
        </div>
        @endif
        @endif

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ACT') || Auth::user()->hasRole('ROLE_OSCROOM') || Auth::user()->hasRole('ROLE_OSC_OP'))
        <a class="svc-card" href="{{ route('bookings.booking.home') }}" style="--svc-accent:#A24638;--svc-tint:#F7E9E6;">
          <div class="svc-card-icon"><i class="bi bi-door-open"></i></div>
          <div class="svc-card-title">SRB</div>
          <div class="svc-card-sub">Syndicate Room Booking</div>
          <div class="svc-card-desc">Check availability, book, and manage syndicate rooms for small meetings of up to 4 people.</div>
          <span class="svc-cta">Open</span>
        </a>
        @endif
        @endif

        <!-- Booking Submenu Modal -->
        <div class="modal fade" id="bookingModal" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Tempahan Bilik Mesyuarat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <a href="{{ route('adminbooking.searchroomadmin') }}">
                  <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                    <div class="card-body" style="padding: 10px;">
                          <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                              <i class="bi bi-search"></i>
                            </div>
                            <div class="ps-3">
                              <h6 style="font-size: 22px;">Cari Ketersediaan Bilik</h6>
                            </div>
                          </div>
                    </div>
                  </div>
                </a>

                <a href="{{ route('adminbooking.systemcalendaradmin') }}">
                  <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                    <div class="card-body" style="padding: 10px;">
                          <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                              <i class="bi bi-calendar"></i>
                            </div>
                            <div class="ps-3">
                              <h6 style="font-size: 22px;">Kalendar</h6>
                            </div>
                          </div>
                    </div>
                  </div>
                </a>

                <a href="{{ route('adminbooking.booking.indexadmin') }}">
                  <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                    <div class="card-body" style="padding: 10px;">
                          <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                              <i class="bi bi-calendar-check"></i>
                            </div>
                            <div class="ps-3">
                              <h6 style="font-size: 22px;">Tempahan</h6>
                            </div>
                          </div>
                    </div>
                  </div>
                </a>

                <a href="{{ route('adminbooking.rooms.index') }}">
                  <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                    <div class="card-body" style="padding: 10px;">
                          <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                              <i class="bi bi-door-open"></i>
                            </div>
                            <div class="ps-3">
                              <h6 style="font-size: 22px;">Bilik</h6>
                            </div>
                          </div>
                    </div>
                  </div>
                </a>
              </div>
            </div>
          </div>
        </div><!-- End Booking Submenu Modal-->

      </div>
    </div>
    @endif

    {{-- Category: Archive & Records --}}
    @if (Auth::check() && (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ART_FOCAL')))
    <div class="svc-category">
      <div class="svc-cat-head" style="--svc-accent:#8A6D4E;">
        <i class="bi bi-archive"></i>
        <span class="svc-cat-title">Archive & Records</span>
      </div>
      <div class="svc-grid">

        @if (Auth::check())
        @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ART_FOCAL'))
        <div class="svc-card" type="button" data-bs-toggle="modal" data-bs-target="#archivedModal" style="--svc-accent:#8A6D4E;--svc-tint:#F3ECE3;">
          <div class="svc-card-icon"><i class="bi bi-archive"></i></div>
          <div class="svc-card-title">Archived</div>
          <div class="svc-card-desc">Manage and retrieve archived records for easy reference and access</div>
          <span class="svc-cta">Open</span>
        </div>
        <!-- Archived Modal -->
        <div class="modal fade" id="archivedModal" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Archived</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">

                @if (Auth::check())
                @if (Auth::user()->hasRole('ROLE_SUPERADMIN') || Auth::user()->hasRole('ROLE_ART_FOCAL'))
                <a href="{{ route('arts.art.indexAll') }}">
                  <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                    <div class="card-body" style="padding: 10px;">
                          <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                              <i class="bi bi-file-earmark-medical"></i>
                            </div>
                            <div class="ps-3">
                              <h6 style="font-size: 22px;">ART</h6>
                              <span>Antigen Rapid Test</span>
                            </div>
                          </div>
                    </div>
                  </div>
                </a>
                @endif
                @endif

                @if (Auth::check())
                @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
                <a href="{{ route('borang.borangs.indexadmin') }}">
                  <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                    <div class="card-body" style="padding: 10px;">
                          <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                              <i class="bi bi-gear-wide-connected"></i>
                            </div>
                            <div class="ps-3">
                              <h6 style="font-size: 22px;">MESH Request Form</h6>
                            </div>
                          </div>
                    </div>
                  </div>
                </a>
                @endif
                @endif

                @if (Auth::check())
                @if (Auth::user()->hasRole('ROLE_SUPERADMIN'))
                <a href="{{ route('pps.pps.index') }}">
                  <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                    <div class="card-body" style="padding: 10px;">
                          <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                              <i class="bi bi-person"></i>
                            </div>
                            <div class="ps-3">
                              <h6 style="font-size: 22px;">One Stop Centre Visitor</h6>
                            </div>
                          </div>
                    </div>
                  </div>
                </a>
                @endif
                @endif

                @if (Auth::check())
                @if (Auth::user()->hasRole('ROLE_ART_FOCAL'))
                <a href="{{ route('users.user.create') }}">
                  <div class="card info-card sales-card" style="padding: 0px; border: 1px solid blue; margin-bottom: 20px;">
                    <div class="card-body" style="padding: 10px;">
                          <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                              <i class="bi bi-person-plus"></i>
                            </div>
                            <div class="ps-3">
                              <h6 style="font-size: 22px;">User Create</h6>
                            </div>
                          </div>
                    </div>
                  </div>
                </a>
                @endif
                @endif

              </div>
            </div>
          </div>
        </div><!-- End Archived Modal-->
        @endif
        @endif

      </div>
    </div>
    @endif

  </section>

  <script>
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

@endsection



{{-- #============= ORI CODE ============== --}}
{{-- {{ -- }} --}}
{{-- #================================ --}}
{{-- (5 Nov 2026) the line above was broken Blade (crashed the page with "unexpected token )"), so it is commented out; nothing replaces it --}}
{{-- #================================ --}}


