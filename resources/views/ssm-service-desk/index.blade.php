{{-- SSM Service Desk: officer screens (Overview, All Tickets, ticket drawer, New ticket, Settings), built from the Figma file "SSM Requests (Copy)".
     Shown inside the MESH layout (layouts.app-all: MESH sidebar, header and footer), with Overview / All Tickets / Report Builder / Settings as tabs under the header.
     Report Builder: officers' own charts on A4 pages; saved reports and the Excel file through SsmServiceDeskReportController.
     Data comes from the JSON API in SsmServiceDeskController (routes under /ssm-service-desk/api). Linked from the Super Admin dashboard (Human Resource). --}}
@extends('layouts.app-all')

@section('title', 'Tiket Aduan SSM · SSM Helpdesk · MESH')

@section('content')
{{-- BM | EN switch and light / dark mode for the SSM Helpdesk, as in TPAWSE. Kept inside this page (no layout changes), so it works on any MESH:
     if the MESH header already has its own BM | EN or sun / moon switch (the live server), the page follows that choice and adds no buttons;
     otherwise the script at the end of the page puts its own pair next to the bell. Only this page sets html[data-ssm-theme]. --}}
@verbatim
<script>/* set the theme before the page draws (the end-of-page script keeps it in step) */try{(function(){var h=document.documentElement,b=document.body||h,r=document.querySelector('#header .mesh-header-right');var mesh=r&&Array.prototype.some.call(r.querySelectorAll('button,a,span'),function(e){return /^(BM|EN)$/.test((e.textContent||'').trim())||/theme|dark|light|gelap|cerah/i.test([e.getAttribute('aria-label'),e.getAttribute('title'),e.getAttribute('class'),e.id].join(' '))});var v=[h.dataset.theme,h.dataset.bsTheme,h.dataset.meshTheme,b.dataset.theme,b.dataset.bsTheme,b.dataset.meshTheme].join(' ').toLowerCase()+' '+h.className+' '+b.className;h.dataset.ssmTheme=mesh?(/\bdark\b|dark-mode|dark-theme|theme-dark/.test(v)?'dark':'light'):(localStorage.getItem('ssm-desk-theme')==='dark'?'dark':'light')})()}catch(e){}</script>
<style>
/* Header controls: BM | EN pill and the sun / moon button, sized like the bell next to them */
.ssm-hdr-lang{display:inline-flex;gap:2px;padding:3px;border-radius:999px;border:1px solid #e3e4f0;background:#f4f5fa;flex:none}
.ssm-hdr-lang button{min-width:38px;padding:6px 10px;border:0;border-radius:999px;background:transparent;font:inherit;font-size:12px;font-weight:800;letter-spacing:.03em;color:#6b6f8f;cursor:pointer;line-height:1.2}
.ssm-hdr-lang button:hover{background:#e9ebf5;color:#3730a3}
.ssm-hdr-lang button[aria-pressed="true"]{background:#3730a3;color:#fff;cursor:default}
.ssm-hdr-theme{display:grid;place-items:center;flex:none;width:40px;height:40px;padding:0;border-radius:12px;border:1px solid #e3e4f0;background:#fff;color:#3d3f57;cursor:pointer}
.ssm-hdr-theme:hover{background:#f2f3fa}
.ssm-hdr-theme svg{width:18px;height:18px}
.ssm-hdr-theme .sun,html[data-ssm-theme="dark"] .ssm-hdr-theme .moon{display:none}
html[data-ssm-theme="dark"] .ssm-hdr-theme .sun{display:block}
.ssm-hdr-lang button:focus-visible,.ssm-hdr-theme:focus-visible{outline:2px solid #4f46e5;outline-offset:2px}
/* Phones: the pill shows only the language to switch to, and the header title is a little smaller, so the header row still fits */
@media(max-width:575.98px){.ssm-hdr-lang{padding:2px}.ssm-hdr-lang button[aria-pressed="true"]{display:none}.ssm-hdr-lang button{min-width:34px;padding:7px 8px;font-size:11.5px}
  .ssm-hdr-theme{width:36px;height:36px;border-radius:10px}html[data-ssm-own] .mesh-v4-header{gap:8px}html[data-ssm-own] .mesh-v4-header .mesh-page-title{font-size:13.5px;line-height:1.25}}

/* Dark mode: MESH's own dark colours (page #0a0e18, header and boxes #121829, lines #232c45). Screen only: printing and PDFs stay light. */
@media screen{
html[data-ssm-theme="dark"][data-ssm-own]{--mesh-bg:#1b2338;--mesh-ink:#e8eaf4;--mesh-muted:#a3abc6;--mesh-faint:#7d86a6;--mesh-border:#232c45;--mesh-border-2:#2a3453;--mesh-accent:#a99cf0;--mesh-accent-soft:rgba(169,156,240,.14)}
html[data-ssm-theme="dark"]{color-scheme:dark;
  --ss-bg:#161d31;--ss-ink:#e8eaf4;--ss-line:#2a3453;--ss-accent:#5b50d6}
html[data-ssm-theme="dark"] body,html[data-ssm-theme="dark"] #main{background:#0a0e18;color:#e8eaf4}
html[data-ssm-theme="dark"][data-ssm-own] .mesh-v4-header{background:#121829;border-bottom-color:#232c45}
html[data-ssm-theme="dark"][data-ssm-own] .mesh-v4-header .mesh-toggle-btn,html[data-ssm-theme="dark"][data-ssm-own] .mesh-v4-header .mesh-bell-btn,html[data-ssm-theme="dark"] .ssm-hdr-theme{background:#161d31;border-color:#2a3453;color:#e8eaf4}
html[data-ssm-theme="dark"][data-ssm-own] .mesh-v4-header .mesh-toggle-btn:hover,html[data-ssm-theme="dark"][data-ssm-own] .mesh-v4-header .mesh-bell-btn:hover,html[data-ssm-theme="dark"] .ssm-hdr-theme:hover{background:#232c45}
html[data-ssm-theme="dark"][data-ssm-own] .mesh-v4-header .mesh-bell-dot,html[data-ssm-theme="dark"][data-ssm-own] .mesh-annbell-count{border-color:#121829}
html[data-ssm-theme="dark"][data-ssm-own] .mesh-v4-header .mesh-user-chip{border-color:#2a3453;color:#e8eaf4}
html[data-ssm-theme="dark"] .ssm-hdr-lang{background:#161d31;border-color:#2a3453}
html[data-ssm-theme="dark"] .ssm-hdr-lang button{color:#a3abc6}
html[data-ssm-theme="dark"] .ssm-hdr-lang button:hover{background:#232c45;color:#fff}
html[data-ssm-theme="dark"] .ssm-hdr-lang button[aria-pressed="true"]{background:#f2c245;color:#1c1934}
html[data-ssm-theme="dark"][data-ssm-own] .mesh-v4-header .dropdown-menu{background:#161d31;border-color:#2a3453}
html[data-ssm-theme="dark"][data-ssm-own] .mesh-v4-header .dropdown-item{color:#e8eaf4}
html[data-ssm-theme="dark"][data-ssm-own] .mesh-v4-header .dropdown-item:hover,html[data-ssm-theme="dark"][data-ssm-own] .mesh-v4-header .dropdown-item:focus{background:#232c45;color:#fff}
html[data-ssm-theme="dark"][data-ssm-own] .mesh-v4-header .dropdown-divider{border-color:#2a3453}
/* Announcements bell panel (MESH header, bell and footer rules apply only while this page shows its own switches) */
html[data-ssm-theme="dark"][data-ssm-own] .mesh-annbell-panel{background:#161d31;border-color:#2a3453;box-shadow:0 18px 44px rgba(0,0,0,.55)}
html[data-ssm-theme="dark"][data-ssm-own] .mesh-annbell-head{border-bottom-color:#232c45}
html[data-ssm-theme="dark"][data-ssm-own] .mesh-annbell-title{color:#e8eaf4}
html[data-ssm-theme="dark"][data-ssm-own] .mesh-annbell-item{background:#161d31;color:#e8eaf4;border-bottom-color:#232c45}
html[data-ssm-theme="dark"][data-ssm-own] .mesh-annbell-item:hover{background:#1b2338}
html[data-ssm-theme="dark"][data-ssm-own] .mesh-annbell-item.is-unread{background:#1a2140}
html[data-ssm-theme="dark"][data-ssm-own] .mesh-annbell-section{background:#121829;border-bottom-color:#232c45}
html[data-ssm-theme="dark"][data-ssm-own] .mesh-annbell-thumb{background:#232c45}
/* Footer */
html[data-ssm-theme="dark"][data-ssm-own] .mesh-v4-footer,html[data-ssm-theme="dark"][data-ssm-own] #footer{background:#121829;border-color:#232c45;color:#a3abc6}
html[data-ssm-theme="dark"][data-ssm-own] .mesh-v4-footer .mesh-footer-hotline a{color:#7fd3a6}
/* The page itself */
html[data-ssm-theme="dark"] .ssm{color-scheme:dark;
  --bg:#0a0e18;--panel:#121829;--soft:#161d31;--head:#161d31;--line:#232c45;--ink:#e8eaf4;--mut:#a3abc6;
  --ac:#a99cf0;--acbg:#262257;--acink:#fff;--acbtn:#5b50d6;--blue:#a99cf0;--bluebg:#262257;
  --grn:#7fd3a6;--grnbg:#173326;--amb:#f5c56b;--ambbg:#3a2c12;--red:#ff9fb0;--redbg:#3d1a24;--org:#f5c56b;--orgbg:#3a2c12;
  --gry:#b4b9cc;--grybg:#232a40;--shadow:0 12px 40px rgba(0,0,0,.55)}
html[data-ssm-theme="dark"] .ssm .tabbar{background-color:#121829}
html[data-ssm-theme="dark"] .ssm .wel{background:linear-gradient(115deg,#221e66 0%,#2c2785 55%,#3a3196 100%)}
html[data-ssm-theme="dark"] .ssm .wel .wb{background:#efedfc}
html[data-ssm-theme="dark"] .ssm .asbar .asexit{background:#efedfc;color:#2c2780}
/* Report Builder: the A4 pages stay paper-white with their normal ink, exactly as they print */
html[data-ssm-theme="dark"] .ssm .rb-a4,html[data-ssm-theme="dark"] .ssm .rb-measure{color-scheme:light;--bg:#f7f8fb;--panel:#fff;--soft:#f9fafc;--head:#f7f8fb;--line:#e3e7ef;--ink:#1c1934;--mut:#5b6188;--ac:#3730a3;--acbg:#eeedf9;--acink:#fff;--acbtn:#3730a3;--blue:#3730a3;--bluebg:#eeedf9;--grn:#17663b;--grnbg:#e4f3ea;--amb:#7a5c00;--ambbg:#fdf3d8;--red:#9c2b15;--redbg:#fbe4e1;--org:#7a5c00;--orgbg:#fdf3d8;--gry:#5b6188;--grybg:#eef0f5}
html[data-ssm-theme="dark"] .ssm .rb-paper{background:#1a2136}
html[data-ssm-theme="dark"] .ssm .rb-pill,html[data-ssm-theme="dark"] .ssm .rb-kind,html[data-ssm-theme="dark"] .ssm .rb-addsm{background:#161d31;border-color:#2a3453}
html[data-ssm-theme="dark"] .ssm .rb-pill[aria-pressed=true]{background:var(--acbtn);border-color:var(--acbtn)}
html[data-ssm-theme="dark"] .ssm .rb-kind[aria-pressed=true]{background:var(--acbg);border-color:var(--ac)}
html[data-ssm-theme="dark"] .ssm .rb-kind.rb-kind-p{background:var(--acbtn);border-color:var(--acbtn)}
html[data-ssm-theme="dark"] .ssm .rb-addbig{background:rgba(255,255,255,.04);border-color:#4a4590}
html[data-ssm-theme="dark"] .ssm .rb-addbig:hover{background:#161d31}
html[data-ssm-theme="dark"] .ssm .rb-actbar{background:#121829;border-color:#232c45}
}
</style>
@endverbatim
@php
  $ssmDeskConfig = [
      'api' => url('/ssm-service-desk/api'),
      'csrf' => csrf_token(),
      'formUrl' => route('ssm-service-desk.form'),
      'templateUrl' => asset('files/ssm-service-desk/Appraisal_List_Template.xlsx'),
      'userName' => optional(auth()->user())->name,
  ];
@endphp
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
@verbatim
<style>
/* SSM Service Desk inside MESH. Colour: MESH, calmer (white cards, thin grey borders, MESH indigo #3730a3 as the only accent,
   yellow #f2c245 as a small marker). Type: Inter. Every rule is scoped to .ssm so it cannot change other MESH pages. */
.ssm{color-scheme:light;--bg:#f7f8fb;--panel:#fff;--soft:#f9fafc;--head:#f7f8fb;--line:#e3e7ef;--ink:#1c1934;--mut:#5b6188;--ac:#3730a3;--acbg:#eeedf9;--acink:#fff;--acbtn:#3730a3;--blue:#3730a3;--bluebg:#eeedf9;--grn:#17663b;--grnbg:#e4f3ea;--amb:#7a5c00;--ambbg:#fdf3d8;--red:#9c2b15;--redbg:#fbe4e1;--org:#7a5c00;--orgbg:#fdf3d8;--gry:#5b6188;--grybg:#eef0f5;--yellow:#f2c245;--shadow:0 12px 40px rgba(28,25,52,.14)}
.ssm,.ssm *{box-sizing:border-box;min-width:0}
.ssm{margin:0;background:var(--bg);color:var(--ink);font:14px/1.5 Inter,system-ui,sans-serif;overflow-x:clip}
.ssm button,.ssm input,.ssm select,.ssm textarea{font:inherit;color:inherit}
.ssm button{cursor:pointer}
.ssm :focus-visible{outline:2px solid var(--ac);outline-offset:2px}
.ssm nav.tabs{display:flex;gap:8px;margin-left:40px}
.ssm nav.tabs a{padding:9px 14px;border-radius:6px;color:var(--mut);font-weight:500;font-size:13px;text-decoration:none}
.ssm nav.tabs a.on{background:var(--acbg);color:var(--ac);font-weight:600}
.ssm .tools{margin-left:auto;display:flex;align-items:center;gap:14px}
.ssm .icon{background:none;border:0;padding:8px;border-radius:6px;display:grid;place-items:center;position:relative}
.ssm .icon:hover{background:var(--soft)}
.ssm .dot{position:absolute;top:6px;right:6px;width:7px;height:7px;border-radius:50%;background:var(--red)}
.ssm .view{padding:29px 32px 40px;max-width:1280px}
.ssm h1{font-size:28px;font-weight:600;margin:0;line-height:1.15}
.ssm h2{font-size:18px;font-weight:600;margin:0}
.ssm h3{font-size:14px;font-weight:600;margin:0}
.ssm .sub{color:var(--mut);font-size:13px;margin:6px 0 0}
.ssm .top{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap}
.ssm .btn{border:1px solid var(--line);background:var(--panel);border-radius:6px;padding:0 12px;min-height:36px;font-size:13px;font-weight:500;display:inline-flex;align-items:center;gap:6px;white-space:nowrap;text-decoration:none;color:var(--ink)}
.ssm .btn:hover{border-color:var(--ac)}
.ssm .btn.p{background:var(--acbtn);border-color:var(--acbtn);color:var(--acink)}
.ssm .btn.on{background:var(--acbtn);border-color:var(--acbtn);color:var(--acink)}
.ssm .btn.soft{background:var(--acbg);border-color:transparent;color:var(--ac)}
.ssm .hrow{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.ssm .card{background:var(--panel);border:1px solid var(--line);border-radius:9px}
.ssm .kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,200px),1fr));gap:16px;margin:24px 0}
.ssm .kpi{padding:14px 16px}.ssm .kpi small{color:var(--mut);font-size:12px;font-weight:500}
.ssm .kpi b{display:block;font-size:clamp(22px,2.4vw,28px);font-weight:600;margin:4px 0}
.ssm .kpi span{font-size:12px;color:var(--mut)}.ssm .kpi .g{color:var(--grn)}.ssm .kpi .a{color:var(--ac)}
.ssm .wsbar{display:flex;gap:10px;align-items:center;padding:13px 15px;border-bottom:1px solid var(--line);flex-wrap:wrap}
.ssm .toolbar{display:flex;gap:10px;padding:15px;flex-wrap:wrap;align-items:center;position:relative}
.ssm .search{display:flex;align-items:center;gap:6px;border:1px solid var(--line);border-radius:6px;padding:0 10px;min-height:36px;width:256px;max-width:100%;background:var(--panel)}
.ssm .search input{border:0;outline:0;background:none;width:100%;font-size:14px}
.ssm .scroll{overflow-x:auto}
.ssm table{border-collapse:collapse;width:100%}
.ssm th{background:var(--head);color:var(--mut);font-weight:500;font-size:12px;text-align:left;padding:10px 12px;white-space:nowrap}
.ssm td{border-top:1px solid var(--line);padding:9px 12px;font-size:13px;white-space:nowrap}
.ssm tbody tr.t{cursor:pointer}.ssm tbody tr.t:hover{background:light-dark(#faf8ff,#221f30)}
.ssm td .n{font-weight:500}.ssm td .u{font-size:12px;color:var(--mut)}
.ssm .id{color:var(--ac)}
.ssm .grp td{background:var(--soft);font-weight:600;font-size:12px;color:var(--mut)}
.ssm .pill{display:inline-block;border-radius:4px;padding:3px 8px;font-size:12px;white-space:nowrap}
.ssm .s-Open{background:var(--acbg);color:var(--ac)}.ssm .s-In{background:var(--ambbg);color:var(--amb)}.ssm .s-Escalated{background:var(--redbg);color:var(--red)}.ssm .s-Resolved{background:var(--grnbg);color:var(--grn)}
.ssm .p-Urgent{background:var(--redbg);color:var(--red)}.ssm .p-High{background:var(--orgbg);color:var(--org)}.ssm .p-Normal{background:var(--grybg);color:var(--gry)}.ssm .p-Low{background:var(--grnbg);color:var(--grn)}
.ssm .t-ok{background:var(--grnbg);color:var(--grn)}.ssm .t-due{background:var(--ambbg);color:var(--amb)}.ssm .t-late{background:var(--redbg);color:var(--red)}
.ssm .foot{display:flex;justify-content:space-between;align-items:center;padding:12px 15px;font-size:12px;color:var(--mut);border-top:1px solid var(--line)}
.ssm .note{font-size:12px;color:var(--mut);margin:8px 0 0}
.ssm .empty{padding:48px 16px;text-align:center;color:var(--mut)}
.ssm .board{display:grid;grid-template-columns:repeat(4,minmax(240px,1fr));gap:14px;padding:0 15px 15px;overflow-x:auto}
.ssm .col{background:var(--head);border-radius:9px;padding:10px;min-height:260px}
.ssm .col>header{all:unset;display:flex;justify-content:space-between;align-items:center;padding:2px 4px 10px;font-size:12px;color:var(--mut)}
.ssm .tk{display:block;width:100%;text-align:left;background:var(--panel);border:1px solid var(--line);border-radius:7px;padding:12px;margin-bottom:10px}
.ssm .tk:hover{border-color:var(--ac)}
.ssm .tk .id{font-size:12px}.ssm .tk b{display:block;margin:4px 0 2px}.ssm .tk .m{font-size:12px;color:var(--mut)}
.ssm .pop{position:absolute;z-index:30;background:var(--panel);border:1px solid var(--line);border-radius:9px;box-shadow:var(--shadow);padding:16px;width:min(360px,92vw)}
.ssm .pop h3{margin-bottom:12px}
.ssm .pop label{display:block;font-size:12px;color:var(--mut);margin:10px 0 4px}
.ssm .opt{display:flex;gap:10px;align-items:center;width:100%;padding:8px;border-radius:6px;border:0;background:none;text-align:left;font-size:14px}
.ssm .opt:hover,.ssm .opt.on{background:var(--acbg);color:var(--ac)}
.ssm select,.ssm input[type=text],.ssm input[type=email],.ssm input[type=tel],.ssm input[type=number],.ssm input[type=date],.ssm textarea{width:100%;border:1px solid var(--line);background:var(--soft);border-radius:7px;padding:9px 12px;font-size:16px;min-height:42px}
.ssm textarea{min-height:80px;resize:vertical}
.ssm .scrim{position:fixed;inset:0;background:rgba(28,25,53,.35);z-index:40;display:none}
.ssm .scrim.on{display:block}
.ssm .drawer{position:fixed;top:0;right:0;bottom:0;width:min(640px,100vw);background:var(--panel);z-index:41;overflow-y:auto;padding:24px 24px 0;transform:translateX(100%);transition:transform .25s ease;display:flex;flex-direction:column}
.ssm .drawer.on{transform:none}
.ssm .dgrid{display:grid;grid-template-columns:110px minmax(0,1fr) 110px minmax(0,1fr);gap:14px 10px;align-items:center;padding:18px 0;border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.ssm .dgrid label,.ssm .dgrid .dlab{font-size:13px;color:var(--mut)}.ssm .dgrid .dval{font-size:15px;font-weight:500;padding:0 2px}
.ssm .sec{padding:18px 0}
.ssm .sec h3{margin-bottom:10px}
.ssm .file{display:flex;justify-content:space-between;border:1px solid var(--line);background:var(--soft);border-radius:7px;padding:10px 12px;font-size:13px;color:var(--ac)}
.ssm .cmt{font-size:13px;margin-bottom:10px}.ssm .cmt small{color:var(--mut);display:block}
.ssm .act{display:grid;grid-template-columns:110px 1fr;gap:12px;padding:16px 0;border-bottom:1px solid var(--line)}
.ssm .act time{font-size:12px;color:var(--ac)}.ssm .act p{margin:4px 0 0;font-size:13px;color:var(--mut)}
.ssm .dfoot{position:sticky;bottom:0;z-index:2;background:var(--panel);border-top:1px solid var(--line);padding:14px 24px;margin:auto -24px 0;display:flex;justify-content:space-between;gap:10px}
.ssm .grid2{display:grid;grid-template-columns:minmax(0,1fr) 300px;gap:20px;align-items:start;margin-top:24px}
.ssm .form{padding:20px 24px 24px}
.ssm .form h2{color:var(--ac);font-size:17px;border-bottom:1px solid var(--line);padding-bottom:4px;margin:22px 0 12px}
.ssm .form h2:first-child{margin-top:0}
.ssm .fg{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 18px}
.ssm .f label{display:block;font-size:13px;font-weight:500;margin-bottom:5px}
.ssm .f .err{color:var(--red);font-size:12px;display:none}.ssm .f.bad .err{display:block}.ssm .f.bad input,.ssm .f.bad select,.ssm .f.bad textarea,.ssm .f.bad .ss-toggle{border-color:var(--red)}
.ssm .ss-wrap{--ss-bg:var(--panel);--ss-ink:var(--ink);--ss-line:var(--line);--ss-accent:var(--ac);--ss-mut:var(--mut)}
.ssm .ss-toggle{border:1px solid var(--line);background:var(--soft);border-radius:7px;padding:9px 12px;font-size:16px;min-height:42px;gap:8px}
.ssm .ss-toggle::after{content:"";width:8px;height:8px;border-right:1.6px solid var(--mut);border-bottom:1.6px solid var(--mut);transform:rotate(45deg) translateY(-3px);flex:none}
.ssm .guide{grid-column:1/-1;background:var(--acbg);border:1px solid light-dark(#ddd6f0,#3a3360);border-radius:8px;padding:10px 12px;font-size:13px}
.ssm .guide b{color:var(--ac);display:block;font-weight:500}
.ssm .drop{grid-column:1/-1;border:1.5px dashed light-dark(#c9c0e8,#4a4270);background:var(--acbg);border-radius:8px;padding:16px;text-align:center;color:var(--ac);cursor:pointer;display:block}
.ssm .drop input{display:none}
.ssm .seg{display:flex;gap:8px}.ssm .seg button{flex:1}
.ssm .side{padding:18px}.ssm .side ol{list-style:none;padding:0;margin:16px 0;counter-reset:s}
.ssm .side li{counter-increment:s;display:grid;grid-template-columns:22px 1fr;margin-bottom:14px;font-size:12px;color:var(--mut)}
.ssm .side li::before{content:counter(s);color:var(--ac);font-size:16px;font-weight:500;grid-row:span 2}
.ssm .side li b{color:var(--ink);font-size:13px;font-weight:500}
.ssm .safe{background:var(--acbg);border-radius:9px;padding:18px;margin-top:16px;font-size:12px;color:var(--ac)}
.ssm .safe b{display:block;font-size:13px;margin-bottom:8px}
.ssm .ssm-toast{position:fixed;left:50%;bottom:28px;transform:translateX(-50%) translateY(140%);background:var(--ink);color:var(--panel);border-radius:9px;padding:14px 20px;z-index:60;transition:transform .25s,visibility .25s;font-size:14px;max-width:92vw;visibility:hidden}
.ssm .ssm-toast.on{transform:translateX(-50%);visibility:visible}
.ssm .stabs{display:flex;gap:10px;padding:14px;flex-wrap:wrap}.ssm .stabs .btn{min-width:118px}
.ssm .mem{display:grid;grid-template-columns:1fr 160px 90px;align-items:center;background:var(--soft);border-radius:6px;padding:10px 12px;margin-bottom:8px;font-size:13px}
.ssm .mem small{display:block;color:var(--mut);font-size:12px}
.ssm .mem select{border:0;background:none;color:var(--ac);min-height:36px;padding:0;width:auto}
.ssm .roles{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:16px}
.ssm .roles>div{border-radius:9px;padding:18px;background:var(--soft);font-size:13px}
.ssm .roles>div:first-child{background:var(--acbg)}
.ssm .roles ul{padding:0;list-style:none;color:var(--mut)}.ssm .roles li::before{content:"✓  ";color:var(--ac)}
.ssm .days{display:flex;gap:8px;flex-wrap:wrap}.ssm .days button{min-width:62px}
.ssm .tpl{display:flex;justify-content:space-between;align-items:center;border:1px solid var(--line);border-radius:8px;padding:12px 14px;margin-bottom:10px;font-size:13px;gap:12px;flex-wrap:wrap}
.ssm .tpl small{color:var(--mut);display:block}
.ssm .ov-f{display:flex;gap:10px;flex-wrap:wrap;margin:18px 0}
.ssm .ov-f select{width:auto;min-height:36px;font-size:13px;background:var(--panel);padding:6px 10px}
.ssm .kpi7{grid-template-columns:repeat(auto-fit,minmax(min(100%,130px),1fr))}
.ssm .attn{display:flex;align-items:center;gap:12px;padding:14px 18px;flex-wrap:wrap;margin-bottom:16px}
.ssm .attn .go{display:inline-flex;align-items:center;min-height:38px;padding:0 12px 0 6px;border:1px solid var(--line);border-radius:8px;background:var(--panel);color:var(--ink);font:inherit;font-size:14px;cursor:pointer}
.ssm .attn .go:hover{border-color:var(--ac)}
.ssm .attn .go:focus-visible{outline:2px solid var(--ac);outline-offset:2px}
.ssm .attn .go .arr{margin-left:8px;color:var(--mut)}
.ssm .cnt{display:inline-grid;place-items:center;min-width:26px;height:26px;border-radius:5px;margin-right:8px;font-size:12px}
.ssm .chart{padding:16px 18px;margin-bottom:16px}
/* Overview, few tickets: "—" for figures with nothing to measure, zero figures greyed, the Requires attention tickets
   listed under the counts, and a short note in place of an almost-empty chart */
.ssm .kpi b.z{color:var(--mut);font-weight:500}
.ssm .attn .alist{flex-basis:100%;display:flex;flex-direction:column;margin-top:2px}
.ssm .attn .arow{display:grid;grid-template-columns:90px minmax(0,1fr) auto;gap:12px;align-items:center;text-align:left;border:0;border-top:1px solid var(--line);background:none;padding:9px 4px;color:var(--ink);font:inherit;font-size:13px;cursor:pointer}
.ssm .attn .arow:hover{background:var(--acbg)}
.ssm .attn .arow .aw b{display:block;font-weight:500}.ssm .attn .arow .aw small{display:block;color:var(--mut);font-size:12px}
.ssm .attn .arow .ar{display:flex;gap:4px;flex-wrap:wrap;justify-content:flex-end}
.ssm .attn .aok{flex-basis:100%;margin:2px 0 0;font-size:13px;color:var(--grn);background:var(--grnbg);border-radius:8px;padding:8px 12px}
.ssm .cempty{min-height:150px;border:1px dashed var(--line);border-radius:10px;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;gap:4px;padding:18px;margin-top:12px;color:var(--mut);font-size:13px}
.ssm .cempty b{color:var(--ink);font-size:14px;font-weight:600}
@media(max-width:700px){.ssm .attn .arow{grid-template-columns:1fr auto}.ssm .attn .arow .id{grid-column:1/-1}}
.ssm .fig{position:relative;min-height:240px}.ssm .fig>svg{position:absolute;inset:0;width:100%;height:100%}
.ssm .leg{display:flex;gap:16px;font-size:12px;color:var(--mut)}.ssm .leg i{display:inline-block;width:8px;height:8px;border-radius:50%;margin-right:5px}
.ssm .two{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;margin-bottom:16px}
.ssm .two>.card{margin:0}
.ssm .bar{display:grid;grid-template-columns:130px 1fr 22px;gap:10px;align-items:center;font-size:12px;margin:7px 0}
.ssm .bar div{height:7px;background:var(--line);border-radius:3px}.ssm .bar div i{display:block;height:100%;background:var(--ac);border-radius:3px}
.ssm .bar b{text-align:right;font-weight:500}
.ssm .team{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,200px),1fr));gap:10px;margin:12px 0 28px}
.ssm .team .card{padding:14px}.ssm .team .big{font-size:24px;color:var(--ac);font-weight:600;margin-right:12px}
.ssm .team .tri{display:grid;grid-template-columns:repeat(3,1fr);margin-top:12px;font-size:11px;color:var(--mut)}
.ssm .team .tri b{display:block;font-size:15px;color:var(--ink)}
.ssm td.r,.ssm th.r{text-align:right}
.ssm .donut{display:flex;gap:24px;align-items:center;flex-wrap:wrap}
@media(max-width:900px){.ssm nav.tabs{margin-left:0}.ssm .view{padding:22px 16px}.ssm .grid2,.ssm .two{grid-template-columns:1fr}}
@media(max-width:600px){.ssm .fg,.ssm .roles{grid-template-columns:1fr}.ssm .dgrid{grid-template-columns:100px minmax(0,1fr)}.ssm .mem{grid-template-columns:1fr auto}.ssm .mem span:last-child{display:none}.ssm nav.tabs a{padding:9px 8px}}
@media(prefers-reduced-motion:reduce){.ssm .drawer,.ssm .ssm-toast{transition:none}}
/* Inside the MESH layout (layouts.app-all): Bootstrap 5 and admin.css style .card, .btn, labels and headings
   globally, so these put back what this page expects. Everything here is scoped to .ssm. */
.ssm{background:transparent;font:14px/1.5 Inter,system-ui,sans-serif;color:var(--ink);padding:0}
.ssm h1,.ssm h2,.ssm h3{font-family:inherit;color:inherit;line-height:1.2}
.ssm p{margin-bottom:0}
.ssm label{margin-bottom:0}
.ssm a{color:var(--ac)}
.ssm .card{display:block;position:static;margin:0;box-shadow:none;overflow:visible;word-wrap:normal}
.ssm .btn{line-height:1.2;user-select:auto;vertical-align:middle;transition:border-color .15s}
.ssm .btn:focus{box-shadow:none}
.ssm .btn.p:hover,.ssm .btn.on:hover{color:var(--acink)}
.ssm .col{flex:none;max-width:none;width:auto}
/* Tab row under the MESH header: Overview / All Tickets / Settings, yellow line under the open tab */
/* Tab bar: MESH white with the SSM stripe (gold, orange, red from the SSM logo) along the top */
.ssm .tabbar{display:flex;align-items:center;gap:16px;flex-wrap:wrap;background:var(--panel) linear-gradient(90deg,var(--ssm-gold) 0%,var(--ssm-orange) 60%,var(--ssm-red) 100%) top/100% 4px no-repeat;border:1px solid var(--line);border-radius:10px;padding:4px 12px 0 8px;margin-bottom:4px}
.ssm nav.tabs{display:flex;gap:4px;margin:0}
.ssm nav.tabs a{padding:15px 14px 12px;border-radius:0;border-bottom:3px solid transparent;color:var(--mut);font-weight:500;font-size:14px;text-decoration:none;background:none}
.ssm nav.tabs a:hover{color:var(--ac)}
.ssm nav.tabs a.on{background:none;color:var(--ac);font-weight:600;border-bottom-color:var(--ssm-orange)}
/* Welcome strip above the tabs, on every tab: MESH purple with SSM gold accents (kept side by side, never blended) */
.ssm{--ssm-gold:#fdb813;--ssm-orange:#f7941d;--ssm-red:#ce1126}
.ssm .wel{position:relative;overflow:hidden;display:flex;align-items:center;gap:14px 28px;flex-wrap:wrap;margin:0 0 16px;padding:24px 28px;min-height:112px;border-radius:14px;color:#fff;background:linear-gradient(115deg,#2c2780 0%,#3730a3 55%,#4b3fb8 100%);box-shadow:inset 5px 0 0 var(--ssm-gold),0 6px 18px rgba(44,39,128,.18)}
.ssm .wel::before{content:"";position:absolute;inset:0;pointer-events:none;background:repeating-linear-gradient(150deg,transparent 0 46px,rgba(255,255,255,.05) 46px 47px)}
.ssm .wel>*{position:relative}
.ssm .wel .wtxt{flex:1 1 320px;min-width:0}
.ssm .wel h2{margin:0;font-size:22px;line-height:1.3;color:#fff;font-weight:600}.ssm .wel h2 small{display:block;margin:2px 0 0!important;font-size:13.5px;font-weight:400;color:#fdc23a;margin-left:8px;white-space:nowrap}
.ssm .wel .wsay{margin:8px 0 0;font-size:15px;color:#e6e3fa}.ssm .wel .wsay b{color:#fff;font-weight:600}
.ssm .wel .wgo{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.ssm .wel .wb{font:inherit;font-size:14px;font-weight:500;display:inline-flex;align-items:center;gap:8px;min-height:42px;padding:6px 10px 6px 16px;border-radius:99px;border:0;background:#fff;color:#2c2780;cursor:pointer;white-space:nowrap}
.ssm .wel .wb:hover{background:#efedfc}.ssm .wel .wb:focus-visible{outline:2px solid #fdc23a;outline-offset:2px}
.ssm .wel .wb span{min-width:26px;padding:2px 8px;border-radius:99px;background:var(--acbg);color:var(--ac);font-size:13px;font-weight:600;text-align:center}
.ssm .wel .wb.hot span{background:var(--redbg);color:var(--red)}.ssm .wel .wb.due span{background:var(--ambbg);color:var(--amb)}
@media(max-width:700px){
 /* On phones the strip shows on Overview only, so lists start higher on the other tabs */
 #ssmDesk:not(.on-ov) #welHost{display:none}
 .ssm .wel{padding:16px 18px;min-height:0;gap:12px}.ssm .wel h2{font-size:18px}.ssm .wel .wsay{font-size:14px;margin-top:6px}
 .ssm .wel .wgo{flex-wrap:nowrap;overflow-x:auto;width:100%;padding-bottom:2px;scrollbar-width:none}.ssm .wel .wb{flex:none}
}
.ssm .tools{margin-left:auto;display:flex;align-items:center;gap:8px}
.ssm .view{padding:20px 0 32px;max-width:none}
/* The tab names the page, so the big page title is kept for screen readers only */
.ssm .view>.top h1{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
.ssm .view>.top .sub{margin-top:0;align-self:center}
.ssm .view>.top{align-items:center}
/* Drawer, toast and pop-ups sit above the fixed MESH header */
.ssm .scrim{z-index:1040}.ssm .drawer{z-index:1045}.ssm .ssm-toast{z-index:1060}.ssm .pop{z-index:1055}
.ssm-layer{position:static;padding:0;background:none}
@media(max-width:600px){.ssm nav.tabs a{padding:13px 8px 10px}}
/* All Tickets on a phone (below 700px): search + New, totals line, quick-view chips, Filter / More, ticket cards.
   The desktop header, KPI tiles, toolbar and table (.desk) are hidden there; above 700px nothing changes. */
.ssm .mob,.ssm .mback{display:none}
.ssm .msearch{display:flex;gap:8px}
.ssm .msearch .search{flex:1;width:auto;min-height:44px;border-radius:8px}
.ssm .msearch .search input{font-size:16px}
.ssm .msum{margin:0;font-size:13px}
.ssm .chips{display:flex;gap:6px;overflow-x:auto;padding-bottom:2px;scrollbar-width:none}
.ssm .chip{flex:none;min-height:40px;padding:0 14px;border-radius:99px;border:1px solid var(--line);background:var(--panel);font-size:13.5px;font-weight:500;white-space:nowrap}
.ssm .chip span{opacity:.75}
.ssm .chip.on{background:var(--acbtn);border-color:var(--acbtn);color:var(--acink);font-weight:600}
.ssm .mtools{display:flex;gap:8px}.ssm .mtools .btn{flex:1;justify-content:center}
.ssm .mcount{margin:0;font-size:12.5px;color:var(--mut)}
.ssm .mlist{display:flex;flex-direction:column;gap:8px}
.ssm .mcard{display:flex;flex-direction:column;gap:5px;width:100%;text-align:left;background:var(--panel);border:1px solid var(--line);border-radius:10px;padding:12px 14px;color:var(--ink)}
.ssm .mcard:hover{border-color:var(--ac)}
.ssm .mcard .mtop{display:flex;align-items:center;gap:8px}.ssm .mcard .mtop .pill{margin-left:auto}
.ssm .mcard .id{font-size:13px;font-weight:600}.ssm .mcard b{font-size:15px;font-weight:600}.ssm .mcard .m{font-size:13px;color:var(--mut)}
@media(max-width:700px){
.ssm .mob{display:flex;flex-direction:column;gap:10px}
.ssm .desk{display:none!important}
.ssm .btn,.ssm .opt{min-height:44px}
.ssm nav.tabs{overflow-x:auto}
.ssm .drawer{padding:12px 16px 0}
.ssm .drawer .mback{display:inline-flex;border:0;padding:0 4px;color:var(--ac)}
.ssm .drawer #dx{display:none}.ssm .drawer #dexp{display:none}
.ssm .drawer h1{font-size:20px!important}
.ssm .dfoot .btn{flex:1;justify-content:center}.ssm .dfoot{margin-left:-16px;margin-right:-16px;padding-left:16px;padding-right:16px}
}
/* Settings > Members & roles, Add member: MESH account search results and the picked account */
.ssm .search input[type=text]{border:0;background:none;min-height:38px;padding:0;font-size:16px}
.ssm .ivres{display:flex;flex-direction:column;margin-top:6px;max-height:280px;overflow:auto}
.ssm .ivres .opt small,.ssm .ivsel small{display:block;color:var(--mut);font-size:12px}
.ssm .ivres .opt[disabled]{opacity:.55;cursor:default;background:none;color:inherit}
.ssm .ivsel{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-top:12px;padding:12px;border:1px solid var(--line);border-radius:8px;background:var(--soft)}
.ssm .ivsel>div{flex:1 1 200px}
.ssm .ivsel select{width:auto;min-width:140px}
/* Report Builder tab (rb-*): settings on the left, the report as A4 pages on the right, Save / Excel / PDF in a bar at the bottom */
.ssm .rb-wrap{display:flex;gap:16px;align-items:flex-start;margin-top:20px}
.ssm .rb-left{flex:0 0 340px;display:flex;flex-direction:column;gap:12px}
.ssm .rb-step{padding:14px 16px;display:flex;flex-direction:column;gap:8px}
.ssm .rb-step select,.ssm .rb-step input[type=text],.ssm .rb-step input[type=date],.ssm .rb-step textarea{font-size:14px;min-height:38px;padding:7px 10px}
.ssm .rb-lbl{font-size:12px;font-weight:600;color:var(--mut)}
.ssm .rb-m{color:var(--mut);font-size:12.5px;margin:0}
.ssm .rb-check{display:flex;gap:8px;align-items:center;font-size:13px}
.ssm .rb-dates{display:grid;grid-template-columns:minmax(0,1fr) auto minmax(0,1fr);gap:6px;align-items:center}
.ssm #rb [hidden]{display:none!important}
.ssm .rb-pills{display:flex;flex-wrap:wrap;gap:6px}
.ssm .rb-pill{font-size:12.5px;padding:5px 10px;border-radius:99px;border:1px solid #d9dee8;background:#fff;color:var(--ink)}
.ssm .rb-pill[aria-pressed=true]{background:var(--ac);border-color:var(--ac);color:#fff}
.ssm .rb-adds{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:6px}
.ssm .rb-ctypes{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:6px}
.ssm .rb-kind{font-size:12.5px;min-height:38px;border-radius:8px;border:1px solid #d9dee8;background:#fff;color:var(--ink);font-weight:500}
.ssm .rb-ctypes .rb-kind{display:flex;flex-direction:column;align-items:center;gap:2px;padding:6px 4px}
.ssm .rb-kind svg{width:22px;height:22px;fill:currentColor}
/* "+ Chart" stands out in the left column, and the same add buttons sit under the last A4 page (not printed) */
.ssm .rb-kind.rb-kind-p{background:var(--acbtn);border-color:var(--acbtn);color:var(--acink);font-weight:600}
.ssm .rb-kind.rb-kind-p:hover{filter:brightness(1.1)}
.ssm .rb-addbar{display:flex;flex-wrap:wrap;justify-content:center;gap:8px;width:100%;max-width:640px;margin:4px auto 0}
.ssm .rb-addbig{flex:1 1 100%;min-height:52px;border:2px dashed #b9b3e3;border-radius:10px;background:rgba(255,255,255,.6);color:var(--ac);font-size:15px;font-weight:600}
.ssm .rb-addbig:hover{background:#fff;border-color:var(--ac)}
.ssm .rb-addsm{min-height:36px;padding:0 12px;border:1px solid #d9dee8;border-radius:8px;background:#fff;color:var(--ink);font-size:12.5px;font-weight:500}
.ssm .rb-addsm:hover{border-color:var(--ac)}
.ssm .rb-kind[aria-pressed=true]{background:var(--acbg);border-color:var(--ac);color:var(--ac);font-weight:600}
.ssm .rb-step details{border-top:1px solid #eef0f5;padding-top:8px}.ssm .rb-step summary{cursor:pointer;padding:4px 0}
.ssm .rb-fbox{display:flex;flex-direction:column;gap:8px;padding-top:6px}
.ssm .rb-paper{flex:1;background:#e9ecf3;border-radius:12px;padding:20px;display:flex;flex-direction:column;align-items:center;gap:8px;overflow-x:auto}
.ssm .rb-pages{display:flex;flex-direction:column;gap:20px;align-items:center}
.ssm .rb-a4,.ssm .rb-measure{width:620px;font-size:14px;line-height:1.5;color:var(--ink)}
.ssm .rb-a4{height:877px;background:#fff;box-shadow:0 6px 24px rgba(28,25,52,.12);padding:36px 40px;display:flex;flex-direction:column;flex:none}
.ssm .rb-measure{position:absolute;left:-10000px;top:0;width:540px;display:flex;flex-direction:column;visibility:hidden}
.ssm .rb-phead{border-bottom:2px solid var(--ac);padding-bottom:10px}
.ssm .rb-phead small{display:block;font-size:10.5px;font-weight:600;letter-spacing:.06em;color:var(--mut)}
.ssm .rb-phead .rb-ptitle{font-size:20px;font-weight:700;margin-top:2px}.ssm .rb-phead>span{font-size:12px;color:var(--mut)}
.ssm .rb-phead.rb-small{border-bottom-width:1px;padding-bottom:6px;display:flex;justify-content:space-between;font-size:11px;color:var(--mut)}
.ssm .rb-phead.rb-small .rb-ptitle{font-size:11px;font-weight:400;margin:0}
.ssm .rb-pitems{display:flex;flex-direction:column;gap:14px;margin-top:14px}
.ssm .rb-pfoot{margin-top:auto;font-size:10.5px;color:var(--mut);display:flex;justify-content:space-between;border-top:1px solid #eef0f5;padding-top:8px}
.ssm .rb-item{display:flex;flex-direction:column;gap:6px;cursor:pointer;border-radius:8px;outline:2px solid transparent;outline-offset:6px}
.ssm .rb-item.on{outline-color:var(--ac)}
.ssm .rb-ihead{display:flex;align-items:flex-start;gap:8px}
.ssm .rb-itl{display:flex;flex-direction:column;gap:1px}.ssm .rb-itl b{font-size:14px}.ssm .rb-itl small{font-size:11px;color:var(--mut)}
.ssm .rb-ictl{margin-left:auto;display:flex;gap:2px;flex:none}
.ssm .rb-ictl button{font-size:12px;border:1px solid var(--line);background:#fff;border-radius:6px;width:26px;height:24px;padding:0}
.ssm .rb-ictl .rb-x{color:var(--red)}
.ssm .rb-pbreak{flex-direction:row;align-items:center;font-size:11px;color:var(--mut);border-top:1px dashed #b9bfd3;padding-top:4px}
.ssm .rb-text{margin:0;font-size:12.5px;line-height:1.55;color:#41435c;white-space:pre-wrap}
.ssm .rb-figs{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px}
.ssm .rb-figs>div{border:1px solid var(--line);border-radius:8px;padding:8px 10px}.ssm .rb-figs small{display:block;font-size:10.5px;color:var(--mut)}.ssm .rb-figs b{font-size:18px;font-weight:600}
.ssm .rb-legend{display:flex;flex-wrap:wrap;gap:4px 12px;font-size:11px;color:var(--mut);margin-bottom:4px}
.ssm .rb-legend i,.ssm .rb-dl i{display:inline-block;width:10px;height:10px;border-radius:3px;margin-right:5px;vertical-align:-1px}
.ssm .rb-hb{display:grid;grid-template-columns:140px 1fr 70px;gap:8px;align-items:center;font-size:12px;margin-bottom:5px}
.ssm .rb-hl{color:var(--mut);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.ssm .rb-ht{display:flex;gap:2px;height:12px}.ssm .rb-ht span{display:block;height:12px}.ssm .rb-ht span:last-child{border-radius:0 4px 4px 0}
.ssm .rb-hb b{text-align:right;font-weight:600}
.ssm .rb-cols{display:flex;align-items:flex-end;gap:8px;height:190px;border-bottom:1px solid #d9dee8;padding-top:4px;margin-bottom:20px}
.ssm .rb-col{flex:1;display:flex;flex-direction:column;align-items:center;gap:3px;height:100%;justify-content:flex-end}
.ssm .rb-col b{font-size:11px;font-weight:600}
.ssm .rb-cb{display:flex;flex-direction:column;gap:2px;width:70%;max-width:56px;height:150px;justify-content:flex-end}.ssm .rb-cb span{display:block;width:100%}.ssm .rb-cb span:first-child{border-radius:4px 4px 0 0}
.ssm .rb-cl{font-size:10.5px;color:var(--mut);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%;height:14px;margin-bottom:-18px}
.ssm .rb-lc{width:100%;height:auto;font-size:10px;fill:var(--mut)}
.ssm .rb-donut{display:flex;align-items:center;gap:24px}
.ssm .rb-ring{width:150px;height:150px;border-radius:50%;display:grid;place-items:center;flex:none}
.ssm .rb-ring>span{width:92px;height:92px;border-radius:50%;background:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center}.ssm .rb-ring b{font-size:22px}.ssm .rb-ring small{font-size:11px;color:var(--mut)}
.ssm .rb-dl{display:flex;flex-direction:column;gap:5px;font-size:12px}.ssm .rb-dl div{display:grid;grid-template-columns:auto 1fr 30px 40px;gap:6px;align-items:center}.ssm .rb-dl b,.ssm .rb-dl .rb-m{text-align:right}
.ssm .rb-tbl{font-size:12px}.ssm .rb-tr{display:grid;gap:6px;padding:4px 0;border-bottom:1px solid #f0f2f6}.ssm .rb-tr span+span{text-align:right}
.ssm .rb-th{font-weight:600;color:var(--mut);border-bottom-color:var(--line)}
/* Typing straight onto the A4 page: report title, item titles and notes. The dashed outline and the empty-note hint show on screen only (not in #rbPrint) */
#rbPages [data-ed]{cursor:text;border-radius:4px;outline:1px dashed transparent;outline-offset:3px}
#rbPages [data-ed]:hover{outline-color:#b9b3e3}
#rbPages [data-ed]:focus{outline:2px solid #3730a3;outline-offset:3px}
#rbPages [data-ed]:empty::before,#rbMeasure [data-ed]:empty::before{content:attr(data-ph);color:#9aa0bd}
#rbPages .rb-note:empty::before,#rbMeasure .rb-note:empty::before{color:#7a6bb0}
.ssm .rb-actbar{position:sticky;bottom:0;z-index:4;display:flex;flex-wrap:wrap;align-items:center;justify-content:flex-end;gap:8px;margin-top:16px;padding:12px 16px;background:#fff;border:1px solid var(--line);border-radius:10px;box-shadow:0 -6px 18px rgba(28,25,52,.08)}
.ssm .rb-actbar #rbDirty{margin-right:auto}
.ssm .rb-phone{display:none}
@media(max-width:900px){.ssm .rb-wrap,.ssm .rb-actbar{display:none}.ssm .rb-phone{display:block;margin-top:16px;padding:16px;border-radius:9px;background:var(--acbg);color:var(--ac)}}
/* Ticket panel: ‹ n of N › in its header; on wide screens it opens beside the list (body.ssm-split, see openTicket) */
.ssm .tnav{display:inline-flex;align-items:center;gap:6px;font-size:13px;color:var(--mut);margin-right:auto}
.ssm .tnav .btn{min-width:36px;min-height:36px;padding:0;justify-content:center;font-size:18px;line-height:1}
.ssm .tnav .btn:disabled{opacity:.4;cursor:default}
.ssm .drawer:focus{outline:none}
/* Expanded (body.ssm-big, the ⤢ button): the ticket opens as a large centred pop-up over a dimmed page; ⤡ goes back to the side panel */
body.ssm-big .ssm .drawer{top:4vh;bottom:4vh;left:50%;right:auto;width:min(980px,94vw);border-radius:14px;box-shadow:0 24px 70px rgba(16,14,40,.35);transition:none;padding-left:36px;padding-right:36px}
body.ssm-big .ssm .drawer.on{transform:translateX(-50%)}
body.ssm-big .ssm .dvas{border-radius:14px 14px 0 0;margin-left:-36px;margin-right:-36px;padding-left:36px;padding-right:36px}
body.ssm-big .ssm .dfoot{margin-left:-36px;margin-right:-36px;padding-left:36px;padding-right:36px;border-radius:0 0 14px 14px}
.ssm .drawer #dexp{min-width:36px;min-height:36px;padding:0;justify-content:center;font-size:17px;line-height:1}
.ssm tbody tr.t.sel,.ssm tbody tr.t.sel:hover{background:var(--acbg)}
.ssm tbody tr.t.sel td:first-child{box-shadow:inset 3px 0 0 var(--ac)}
@media(min-width:1101px){
body.ssm-split .ssm .drawer{top:var(--ssm-top,0px);width:min(460px,36vw);border-left:1px solid var(--line);box-shadow:-8px 0 30px rgba(28,25,52,.08)}
body.ssm-split #ssmDesk{padding-right:calc(min(460px,36vw) + 20px)}
body.ssm-split .ssm .scrim{display:none!important}
body.ssm-split .ssm .drawer .dgrid{grid-template-columns:120px minmax(0,1fr)}
body.ssm-split #ssmDesk th[class^="c-"]:not(.c-officer):not(.c-status):not(.c-tpor),body.ssm-split #ssmDesk td[class^="c-"]:not(.c-officer):not(.c-status):not(.c-tpor){display:none}
body.ssm-split .ssm .dvas{margin-top:-24px}
}
/* View as (Super Admin): button at the right of the tab row, banner under it, strip at the top of the ticket panel,
   and (optional) orange outlines on what the viewed person cannot change */
.ssm .vabtn{display:inline-flex;align-items:center;gap:7px;border:1px solid var(--line);background:var(--panel);color:var(--ink);border-radius:8px;padding:0 12px;min-height:38px;font-size:13.5px;margin:8px 0}
.ssm .vabtn:hover{border-color:var(--ac)}
.ssm .vabtn.on{background:#2c2780;border-color:#2c2780;color:#fff}
.ssm .vabtn.on svg{color:#f2c245}
.ssm .vamenu p{font-size:12.5px;color:var(--mut);margin:0 0 6px}
.ssm .vamenu .opt{display:flex;justify-content:space-between;align-items:center;gap:8px;width:100%;text-align:left;min-height:44px}
.ssm .vamenu .opt b{display:block;font-weight:500}
.ssm .vamenu .opt small{display:block;font-size:12px;color:var(--mut)}
.ssm .vamenu .opt[aria-checked=true]{background:var(--soft)}
.ssm .vamenu hr{border:0;border-top:1px solid var(--line);margin:4px 0}
.ssm .vamenu p.vah{font-size:11.5px;font-weight:600;text-transform:uppercase;letter-spacing:.04em;margin:6px 8px 2px}
.ssm .asbar{display:flex;flex-wrap:wrap;align-items:center;gap:10px 18px;background:#2c2780;color:#fff;border-radius:10px;padding:10px 16px;margin:8px 0 4px;font-size:13.5px}
.ssm .asbar>span{display:inline-flex;align-items:center;gap:8px;flex:1;min-width:240px}
.ssm .asbar>span>svg{color:#f2c245;flex:none}
.ssm .asbar label{display:inline-flex;align-items:center;gap:6px;cursor:pointer;color:#e4e2f7;margin:0;font-weight:400}
.ssm .asbar i{display:inline-block;width:18px;height:12px;border:2px dashed #e0a526;border-radius:3px}
.ssm .asbar .asexit{border:0;background:#fff;color:#2c2780;font-weight:600;border-radius:8px;padding:0 14px;min-height:38px}
.ssm .asbar .asexit:hover{background:#f2c245}
.ssm .asbar input:focus-visible,.ssm .asbar .asexit:focus-visible{outline:2px solid #f2c245;outline-offset:2px}
.ssm .dvas{margin:-24px -24px 14px;background:#2c2780;color:#fff;font-size:13px;padding:8px 24px}
.ssm .valink{display:inline-flex;align-items:center;justify-content:center;gap:5px;border:0;background:none;color:var(--ac);font-size:13px;min-height:36px;padding:0 6px;border-radius:6px}
.ssm .valink:hover{text-decoration:underline}
.ssm .mem.va4{grid-template-columns:1fr 160px 90px 90px}
body.ssm-va-hl #drawer [disabled]:not([data-step]),body.ssm-va-hl #drawer [readonly],body.ssm-va-hl .ssm-set [disabled],body.ssm-va-hl #drawer .note.lock{outline:2px dashed #c2410c;outline-offset:2px;border-radius:6px}
@media(max-width:700px){
.ssm .tabbar nav.tabs{width:100%}.ssm .tabbar nav.tabs a{white-space:nowrap;flex:none}
.ssm .tabbar .tools{margin-left:0;width:100%}.ssm .vabtn{width:100%;justify-content:center;margin-top:0}
.ssm .asbar .asexit{width:100%}
.ssm .dvas{margin:-12px -16px 10px;padding:8px 16px}
.ssm .mem.va4{grid-template-columns:1fr 1fr}.ssm .mem.va4>div:first-child,.ssm .mem.va4 .valink{grid-column:1/-1}.ssm .mem.va4 .valink{justify-content:flex-start}
}
/* Report Builder layout: numbered steps on the left; on the right a "Preview" header (page, items, saved automatically,
   Clear report), the pages in their own scrolling box, and the download box under it */
.ssm .rb-wrap{gap:20px}
.ssm .rb-step{padding:18px 18px 16px;border-radius:14px}
.ssm .rb-step>h3{display:flex;align-items:center;gap:10px;font-size:16px;margin:0 0 4px}
.ssm .rb-num{display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;border-radius:50%;background:var(--ac);color:#fff;font-size:13px;font-weight:700;flex:none}
.ssm .rb-2col{display:grid;grid-template-columns:1fr 1fr;gap:4px 10px}.ssm .rb-2col>div{display:flex;flex-direction:column;gap:6px}
.ssm .rb-opt{font-weight:400;color:var(--mut);font-size:11.5px}
.ssm .rb-link{border:0;background:none;padding:2px 0;color:var(--ac);font-size:13px;font-weight:600;cursor:pointer;align-self:flex-start}
.ssm .rb-link:hover{text-decoration:underline}
.ssm .rb-tiles{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}
.ssm .rb-tile{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;min-height:76px;border:1px solid #d9dee8;border-radius:10px;background:#fff;color:var(--ink);font-size:13px;font-weight:500;cursor:pointer}
.ssm .rb-tile svg{width:22px;height:22px;fill:currentColor;color:var(--ac)}
.ssm .rb-tile:hover{border-color:var(--ac);background:var(--acbg)}
.ssm .rb-right{flex:1;min-width:0;display:flex;flex-direction:column;gap:12px;position:sticky;top:12px}
.ssm .rb-prevhead{display:flex;align-items:flex-end;gap:16px;flex-wrap:wrap}
.ssm .rb-prevhead h2{font-size:18px;margin:0}.ssm .rb-prevhead p{margin:2px 0 0;font-size:12.5px;color:var(--mut)}
.ssm .rb-prevhead .rb-st{margin-left:auto;display:flex;align-items:center;gap:14px;font-size:12.5px;color:var(--mut)}
.ssm .rb-status::before{content:"";display:inline-block;width:8px;height:8px;border-radius:50%;background:#1f8a4c;margin-right:6px;vertical-align:1px}
.ssm .rb-status.wait::before{background:#e0a526}.ssm .rb-status.off::before{background:#9aa0bd}.ssm .rb-status.bad::before{background:#c2412d}
.ssm .rb-clear{border:0;background:none;color:#c2412d;font-weight:600;font-size:13px;cursor:pointer;padding:2px 0}
.ssm .rb-clear:hover{text-decoration:underline}
.ssm .rb-paper{height:calc(100vh - 250px);min-height:420px;overflow:auto;align-items:center;justify-content:flex-start;border:1px solid var(--line)}
.ssm .rb-dlbox{background:var(--panel);border:1px solid var(--line);border-radius:12px;padding:14px 16px}
.ssm .rb-dlbox p{margin:0 0 10px;font-size:13px;color:var(--mut)}.ssm .rb-dlbox p b{color:var(--ink);font-weight:500}
.ssm .rb-dlbox .hrow{display:flex;flex-wrap:wrap;gap:8px}#rbJpgBox{position:fixed;left:-20000px;top:0;pointer-events:none}#rbJpgBox .rb-a4{margin:0 0 24px!important;box-shadow:none!important;zoom:1!important}
.ssm .rb-a4.land{width:877px;height:620px}
.ssm .rb-pages.land{zoom:.78}
.ssm .rb-plogo{display:flex;align-items:center;gap:12px}.ssm .rb-plogo img{width:44px;height:44px;object-fit:contain;flex:none}
.ssm .rb-psub{font-size:13px;color:var(--ink);margin-top:1px}
.ssm .rb-note{margin:2px 0 0;font-size:12px;line-height:1.5;color:#41435c;white-space:pre-wrap;font-style:italic}
.ssm .rb-note:not(:empty){font-style:normal}
#rbPages .rb-note:empty::before{font-style:italic}
@media(max-width:900px){.ssm .rb-right{display:none}}
/* Settings > Templates editor: the form on the left, the live preview (email in MESH's layout, or WhatsApp) on the right */
.ssm .tpl.tpe{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.05fr);gap:20px;align-items:start}
.ssm .tpe-ed{display:flex;flex-direction:column;gap:4px}.ssm .tpe-ed textarea{min-height:240px;line-height:1.5}
.ssm .tpe-chips{display:flex;flex-wrap:wrap;gap:6px;margin-top:6px}
.ssm .tpe-chips button{border:1px dashed #b9b3e3;background:var(--acbg);color:var(--ac);border-radius:6px;padding:3px 8px;font:12.5px ui-monospace,Consolas,monospace;cursor:pointer}
.ssm .tpe-warn{color:var(--red);font-size:12.5px;margin:4px 0 0;min-height:1em}
.ssm .tpe-pv{position:sticky;top:12px}
.ssm .tpe-pvh{display:flex;align-items:center;gap:8px;margin-bottom:6px}.ssm .tpe-pvh h3{margin:0 auto 0 0}
.ssm .tpe-tabs{display:flex;gap:6px}
.ssm .tpe-tabs button{border:1px solid var(--line);background:var(--panel);color:var(--ink);border-radius:99px;padding:5px 14px;font-size:13px;cursor:pointer}
.ssm .tpe-tabs button[aria-pressed=true]{background:var(--ac);border-color:var(--ac);color:#fff}
.ssm .tpe-samp{display:flex;flex-wrap:wrap;align-items:center;gap:6px 8px;font-size:12.5px;color:var(--mut);margin:0 0 8px}
.ssm .tpe-samp select{font-size:12.5px;min-height:30px;padding:2px 6px;width:auto;max-width:260px}
.ssm .tpe-mk{display:inline-flex;align-items:center;gap:5px;margin-left:auto}.ssm .tpe-mk input{width:auto;min-height:0}
.ssm .tpe-inbox{border:1px solid var(--line);border-radius:10px;overflow:hidden}
.ssm .tpe-meta{padding:9px 12px;border-bottom:1px solid var(--line);font-size:12.5px;background:var(--soft)}.ssm .tpe-meta b{display:block;font-size:14px;color:var(--ink)}.ssm .tpe-meta span{color:var(--mut)}
.ssm .tpe-bg{background:#f0f0f0;padding:14px;max-height:520px;overflow:auto}
.ssm .tpe-mail{background:#fff;border:1px solid #4c00b0;max-width:500px;margin:0 auto;padding:24px;font-family:Tahoma,sans-serif;font-size:13px;line-height:1.5;color:#222;zoom:.92}
.ssm .tpe-mail p{margin:0}.ssm .tpe-logo{text-align:center;margin:0 0 2em}.ssm .tpe-logo .w{font-weight:600;font-size:42px;line-height:1;color:#4c00b0}.ssm .tpe-logo .s{font-size:10px}
.ssm .tpe-msg{margin-top:2em}.ssm .tpe-msg p{margin:0 0 1em}
.ssm .tpe-mail table{border-collapse:collapse;color:#5c5c5c;margin:1.4em 0;width:100%}.ssm .tpe-mail td{padding:4px 5px;vertical-align:top}.ssm .tpe-mail td:first-child{font-weight:600;width:45%}
.ssm .tpe-btn{display:block;padding:11px 20px;margin:1.6em 0 0;background:#4c00b0;color:#fff;border-radius:5px;text-align:center;font-weight:bold}
.ssm .tpe-gap{margin-top:2em}.ssm .tpe-auto{margin-top:1em!important;color:#666;font-size:11.5px}
.ssm .tpe-ph{background:#fff3c4;border-radius:3px;padding:0 2px}.ssm .tpe-ph.bad,.ssm .tpe-bad{background:#fbe4e1;color:#9c2b15}
.ssm .tpe-phone{background:#e9e2d8;border-radius:16px;padding:14px;max-width:420px;margin:0 auto;border:1px solid #d6cfc4}
.ssm .tpe-wah{display:flex;align-items:center;gap:10px;margin:-14px -14px 12px;padding:9px 12px;background:#075e54;color:#fff;border-radius:16px 16px 0 0;font-size:13.5px}
.ssm .tpe-wah i{width:28px;height:28px;border-radius:50%;background:#cfe9e4;flex:none}.ssm .tpe-wah small{display:block;font-size:11px;opacity:.85}
.ssm .tpe-bub{background:#fff;color:#111;border-radius:0 10px 10px 10px;padding:9px 11px 5px;font-size:13.5px;line-height:1.45;box-shadow:0 1px 1px rgba(0,0,0,.12);overflow-wrap:anywhere}
.ssm .tpe-bub p{margin:0 0 7px}.ssm .tpe-bub time{display:block;text-align:right;font-size:11px;color:#8a8a8a}
.ssm .tpe-lock{margin:10px 0 0;font-size:12.5px;color:var(--mut);background:var(--soft);border-radius:8px;padding:9px 11px}
@media(max-width:1100px){.ssm .tpl.tpe{grid-template-columns:1fr}.ssm .tpe-pv{position:static}}
/* Download PDF: a copy of the A4 pages is put straight in <body> as #rbPrint and only that is printed (the browser's "Save as PDF") */
#rbPrint{display:none}
@media print{
@page{size:A4;margin:0}
body.ssm-rb-printing>*:not(#rbPrint){display:none!important}
body.ssm-rb-printing{margin:0!important;padding:0!important;background:#fff!important}
body.ssm-rb-printing #rbPrint{display:block!important;background:#fff;margin:0;padding:0}
#rbPrint .rb-a4{zoom:1.28;box-shadow:none;break-after:page;page-break-after:always;margin:0}
#rbPrint .rb-a4:last-child{break-after:auto;page-break-after:auto}
#rbPrint .rb-ictl,#rbPrint .rb-pbreak{display:none!important}
#rbPrint .rb-item{outline:0!important}
#rbPrint [data-ed]:empty{display:none!important}
#rbPrint .rb-a4.land{zoom:1.28}
}</style>
<div class="ssm" id="ssmDesk" style="flex:0 0 100%;max-width:100%">
  <div id="welHost"></div>
  <div class="tabbar">
    <nav class="tabs" aria-label="Tiket Aduan SSM · SSM Helpdesk"><a href="#overview" data-r="overview">Overview</a><a href="#tickets" data-r="tickets">All Tickets</a><a href="#report-builder" data-r="report-builder">Report Builder</a><a href="#admin-settings" data-r="admin-settings">Settings</a></nav>
    <div class="tools" id="vaHost"></div>
  </div>
  <div id="asbar"></div>
  <div id="view" class="view"></div>
</div>
<!-- Drawer, toast and pop-ups: moved to the end of the page body by the script below, so their fixed and page positions are not affected by the MESH layout -->
<div class="ssm ssm-layer" id="ssmLayer">
<div class="scrim" id="scrim"></div>
<div class="drawer" id="drawer" role="dialog" aria-modal="true" aria-label="Ticket details"></div>
<div class="ssm-toast" id="toast" role="status"></div>
<div id="popHost"></div>
</div>
@endverbatim
<script>window.SSM_DESK = @json($ssmDeskConfig);window.SSM_LOGO = @json(asset('assets/img/logo.png'));</script>
@include('ssm-service-desk.partials.search-select')
@verbatim
<script>
{
document.body.appendChild(document.getElementById('ssmLayer'));/* SSM Service Desk: officer screens. All data comes from the API (SsmServiceDeskController, routes "SSM Service Desk API").
   CFG (set above, outside @verbatim): api base URL, CSRF token, public form URL, Excel template URL. */
const CFG=window.SSM_DESK||{};
const MON=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
const fd=d=>d?`${d.getDate()} ${MON[d.getMonth()]} ${d.getFullYear()}`:'—';
const sd=d=>`${d.getDate()} ${MON[d.getMonth()]}`;
const hm=d=>String(d.getHours()).padStart(2,'0')+':'+String(d.getMinutes()).padStart(2,'0');
const ymd=s=>{if(!s)return null;const[y,m,d]=String(s).slice(0,10).split('-').map(Number);return new Date(y,m-1,d)};
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const today=()=>{const d=new Date();d.setHours(0,0,0,0);return d};
const STATUSES=['Open','In Progress','Escalated','Resolved'];const PRIOS=['Urgent','High','Normal','Low'];
const S={list:'list',q:'',fStatus:'',fPrio:'',fTpor:'',qv:'open',sort:'id',group:'',showRes:false,officers:new Set(),
  cols:{type:1,officer:1,priority:1,status:1,recv:1,res:1,days:1,tpor:1,deadline:1,channel:1},stab:'members'};
try{const v=JSON.parse(localStorage.getItem('ssm-view')||'{}');if(v.list)S.list=v.list;if(v.cols)Object.assign(S.cols,v.cols);if(v.showRes)S.showRes=true}catch(e){}
const saveView=()=>{try{localStorage.setItem('ssm-view',JSON.stringify({list:S.list,cols:S.cols,showRes:S.showRes}))}catch(e){}};

/* ---------- DATA ---------- */
let T=[],SET={tpor_duration:3,working_days:[1,2,3,4,6],holidays:[],members:[],templates:[],is_admin:false,me:null},CAT={types:{},channels:[],positions:[],departments:[]};
/* VA: the member a Super Admin is viewing the page as ("View as"), or null. While set, the page shows what that member
   sees: their role decides what is locked, and "Me" is them. api() sends nothing that changes data (nor does the server). */
let VA=null;
const ADMIN=()=>VA?VA.role==='admin':!!SET.is_admin;const ME=()=>VA||SET.me;
const MEMBERS=()=>SET.members.filter(m=>m.is_active).concat(VA&&VA.sample?[VA]:[]);
const OFFICERS=()=>MEMBERS().map(m=>m.name);
async function api(path,opt={}){const h={'Accept':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN':CFG.csrf||''};let body=opt.body;
  if(body&&!(body instanceof FormData)){h['Content-Type']='application/json';body=JSON.stringify(body)}
  if(VA){if(PRAC&&!opt.real){const p=prApi(path,opt.method||'GET',opt.body);if(p!==undefined)return p}
    if((opt.method||'GET')!=='GET')throw new Error('Viewing as '+VA.name+': nothing is saved');h['X-SSM-View-As']=String(VA.id)}
  const r=await fetch(CFG.api+path,{method:opt.method||'GET',headers:h,body,credentials:'same-origin'});
  let j=null;try{j=await r.json()}catch(e){}
  if(!r.ok){const err=new Error(j&&j.errors?Object.values(j.errors)[0][0]:(j&&j.message)||('Request failed ('+r.status+')'));err.errors=j&&j.errors;err.status=r.status;throw err}
  return j}
const tporCls=s=>s==='On Track'||s==='Within TPOR'?'t-ok':s==='Due Today'?'t-due':'t-late';
function mapTicket(x){return{key:x.id,id:x.ticket_no,name:x.requester_name,unit:x.requester_unit,type:x.request_type_label,typeKey:x.request_type,
  title:x.subcategory_label||x.request_type_label,officer:x.assignee?x.assignee.name:'Unassigned',officerId:x.assignee?x.assignee.id:null,
  priority:x.priority,status:x.status,recv:new Date(x.received_at),res:x.resolved_at?new Date(x.resolved_at):null,channel:x.channel,
  tp:{dl:ymd(x.deadline),days:x.days,daysTxt:x.days_label,tpor:x.tpor_status,cls:tporCls(x.tpor_status)},raw:x}}
const calc=t=>t.tp;
async function loadTickets(){const j=await api('/tickets?show_resolved=1');T=j.tickets.map(mapTicket);if(welReady)welcomeRender()}
async function loadSettings(){SET=await api('/settings')}
const canEdit=t=>ADMIN()||(ME()&&t.officerId===ME().id);

/* PRACTICE (while viewing as someone): the Super Admin can change whatever that person could change, but on this
   page only. api() answers ticket, comment and settings changes from the copy in PRAC, never the server, and the
   copy is thrown away (fresh data reloaded) on exit or when switching person. A sample Member is given a few open
   tickets so there is something of "theirs" to work on. Things that need the server (adding a member from MESH,
   saving reports) say they're not available in practice. */
let PRAC=null;
const prCopy=o=>JSON.parse(JSON.stringify(o));
function prStart(){PRAC={order:T.map(t=>t.key),t:{},set:prCopy(SET),n:0};T.forEach(t=>{PRAC.t[t.key]=prCopy(t.raw)});
  if(VA&&VA.sample&&VA.role!=='admin')T.filter(t=>t.status!=='Resolved').slice(0,3).forEach(t=>{PRAC.t[t.key].assignee={id:VA.id,name:VA.name}});
  SET=prCopy(PRAC.set);prList()}
function prList(){T=PRAC.order.map(k=>mapTicket(PRAC.t[k]))}
const prFind=id=>PRAC.t[id]||Object.values(PRAC.t).find(x=>String(x.ticket_no)===String(id));
function prLog(x,event,description){(x.activity=x.activity||[]).push({event,description,created_at:new Date().toISOString()})}
function prApi(path,method,body){const now=new Date().toISOString(),who=VA.name;let m;
  if(method==='GET'){
    if(/^\/tickets\?/.test(path))return{tickets:PRAC.order.map(k=>prCopy(PRAC.t[k]))};
    // The list copy lacks the full ticket (contact details, description, files): until it has been fetched once, ask the server
    if((m=path.match(/^\/tickets\/([^\/?]+)$/))&&prFind(decodeURIComponent(m[1]))){const x=prFind(decodeURIComponent(m[1]));
      if(x._full)return prCopy(x);
      return api(path,{real:true}).then(full=>{const k=PRAC.order.find(k=>PRAC.t[k]===x);full.assignee=x.assignee;full._full=true;if(k)PRAC.t[k]=full;return prCopy(full)})}
    if(path==='/settings')return prCopy(PRAC.set);
    return undefined}
  if(method==='PATCH'&&(m=path.match(/^\/tickets\/([^\/?]+)$/))){const x=prFind(decodeURIComponent(m[1]));if(!x)throw new Error('Ticket not found');
    if('assigned_member_id' in body){const p=body.assigned_member_id==null?null:MEMBERS().find(k=>String(k.id)===String(body.assigned_member_id));
      x.assignee=p?{id:p.id,name:p.name}:null;prLog(x,'Officer changed',(p?'Assigned to '+p.name:'Unassigned')+' by '+who)}
    if(body.priority&&body.priority!==x.priority){prLog(x,'Priority changed',x.priority+' → '+body.priority+' by '+who);x.priority=body.priority}
    if(body.status&&body.status!==x.status){prLog(x,'Status changed',x.status+' → '+body.status+' by '+who);x.status=body.status;
      if(body.status==='Resolved'){x.resolved_at=now;x.resolution_notes=body.resolution_notes||x.resolution_notes||''}else{x.resolved_at=null}}
    prList();return prCopy(x)}
  if(method==='POST'&&(m=path.match(/^\/tickets\/([^\/?]+)\/comments$/))){const x=prFind(decodeURIComponent(m[1]));if(!x)throw new Error('Ticket not found');
    (x.comments=x.comments||[]).push({author_name:who,body:body.body,created_at:now});return{}}
  if(method==='POST'&&path==='/tickets'){const g=k=>body instanceof FormData?(body.get(k)||''):'';const type=g('request_type');
    const no='PRACTICE-'+(++PRAC.n),key='practice-'+PRAC.n,tl=(CAT.types[type]||{}).label||type||'Request';
    PRAC.t[key]={id:key,ticket_no:no,requester_name:g('requester_name')||who,requester_unit:g('requester_unit'),requester_position:g('requester_position'),
      requester_email:g('requester_email'),requester_phone:g('requester_phone'),requester_ic:g('requester_ic'),request_type:type,request_type_label:tl,
      subcategory_label:g('subcategory')||null,priority:g('priority')||'Normal',status:'Open',received_at:now,resolved_at:null,channel:'Practice',
      assignee:null,deadline:null,days:0,days_label:'0',tpor_status:'On Track',details:[],attachments:[],comments:[],activity:[]};
    prLog(PRAC.t[key],'Ticket created','Practice ticket by '+who);PRAC.order.unshift(key);prList();return prCopy(PRAC.t[key])}
  if(method==='PUT'&&path==='/settings'){const s=PRAC.set;['tpor_duration','working_days','holidays'].forEach(k=>{if(k in body)s[k]=body[k]});
    if('whatsapp_enabled' in body)s.whatsapp=Object.assign({},s.whatsapp,{enabled:!!body.whatsapp_enabled});SET=prCopy(s);return prCopy(s)}
  if(method==='PATCH'&&(m=path.match(/^\/members\/(\w+)$/))){const k=PRAC.set.members.find(x=>String(x.id)===m[1]);if(k)Object.assign(k,body);return{}}
  if(method==='PATCH'&&(m=path.match(/^\/templates\/(\w+)$/))){const k=PRAC.set.templates.find(x=>String(x.id)===m[1]);if(k)Object.assign(k,body);return{}}
  throw new Error('This needs the real server, so it is not available while viewing as '+who)}

const sCls=s=>'s-'+s.split(' ')[0];
const pill=(c,t)=>`<span class="pill ${c}">${esc(t)}</span>`;
const $=s=>document.querySelector(s);const view=$('#view');
let toastT;const toast=m=>{const e=$('#toast');e.textContent=m;e.classList.add('on');clearTimeout(toastT);toastT=setTimeout(()=>e.classList.remove('on'),3200)};
const fail=e=>toast(e.message||'Something went wrong');
const closePop=()=>{$('#popHost').innerHTML=''};
const openPop=(anchor,html,w)=>{const r=anchor.getBoundingClientRect();const host=$('#popHost');host.innerHTML=`<div class="pop" style="${w?'width:min('+w+'px,92vw);':''}">${html}</div>`;const p=host.firstChild;
  const left=Math.max(8,Math.min(r.left+scrollX,scrollX+innerWidth-p.offsetWidth-8));p.style.left=left+'px';p.style.top=(r.bottom+scrollY+6)+'px';p.addEventListener('click',e=>e.stopPropagation());return p};
document.addEventListener('click',e=>{if(!e.target.closest('[data-pop]'))closePop()});
document.addEventListener('keydown',e=>{if(e.key==='Escape'){closePop();closeDrawer()}});
const dayNames=()=>['Sun','Mon','Tue','Wed','Thu','Fri','Sat'].filter((d,i)=>(SET.working_days||[]).includes(i)).join(', ');

/* ---------- ALL TICKETS ---------- */
const COLS=[['type','Request type'],['officer','Officer'],['priority','Priority'],['status','Status'],['recv','Received date'],['res','Resolved date'],['days','Days taken (wd)'],['tpor','TPOR status'],['deadline','TPOR deadline'],['channel','Channel']];
const PR={Urgent:0,High:1,Normal:2,Low:3};
const offName=o=>o; // officers are always shown by name (your own tickets too, not "Me")
function filtered(){const q=S.q.toLowerCase();let a=T.filter(t=>(S.showRes||t.status!=='Resolved')&&(!S.fStatus||t.status===S.fStatus)&&(!S.fPrio||t.priority===S.fPrio)&&(!S.fTpor||t.tp.tpor===S.fTpor)&&(!S.officers.size||S.officers.has(t.officer))&&(!q||[t.id,t.name,t.unit,t.type,t.officer,t.channel].join(' ').toLowerCase().includes(q)));
  return a.sort(sortFn(S.sort))}
const sortFn=k=>(x,y)=>k==='recv-asc'?x.recv-y.recv:k==='prio'?PR[x.priority]-PR[y.priority]:k==='deadline'?x.tp.dl-y.tp.dl:k==='id'?y.key-x.key:y.recv-x.recv||y.key-x.key;
/* Phone layout of All Tickets (below 700px; see .mob in the CSS): quick views, then cards, most urgent first unless a sort is chosen.
   Quick views replace "Show resolved"; Filter (status, priority, TPOR), officer and search still apply. */
const QV=[['open','All open',t=>t.status!=='Resolved'],['mine','Mine',t=>t.status!=='Resolved'&&!!ME()&&t.officerId===ME().id],['over','Overdue',t=>t.status!=='Resolved'&&t.tp.tpor==='Overdue'],['due','Due today',t=>t.status!=='Resolved'&&t.tp.tpor==='Due Today'],['res','Resolved',t=>t.status==='Resolved']];
const urgency=t=>t.tp.tpor==='Overdue'?0:t.tp.tpor==='Due Today'?1:t.status==='Escalated'?2:3;
function mobileList(){const v=QV.find(x=>x[0]===S.qv)||QV[0],q=S.q.toLowerCase();
  const a=T.filter(t=>v[2](t)&&(!S.fStatus||t.status===S.fStatus)&&(!S.fPrio||t.priority===S.fPrio)&&(!S.fTpor||t.tp.tpor===S.fTpor)&&(!S.officers.size||S.officers.has(t.officer))&&(!q||[t.id,t.name,t.unit,t.type,t.officer,t.channel].join(' ').toLowerCase().includes(q)));
  return a.sort(S.sort==='id'?(x,y)=>urgency(x)-urgency(y)||y.key-x.key:sortFn(S.sort))}
function cardHtml(t){const c=t.tp,hot=t.priority==='High'||t.priority==='Urgent';
  return `<button class="mcard" data-id="${esc(t.id)}"><span class="mtop"><span class="id">${esc(t.id)}</span>${pill(c.cls,c.tpor)}</span><b>${esc(t.name)}</b><span class="m">${esc(t.type)} · ${esc(offName(t.officer))}</span><span class="hrow" style="gap:6px">${pill(sCls(t.status),t.status)}${hot?pill('p-'+t.priority,t.priority):''}</span></button>`}
function mobileHtml(s){const v=QV.find(x=>x[0]===S.qv)||QV[0],a=mobileList(),nf=[S.fStatus,S.fPrio,S.fTpor].filter(Boolean).length+(S.officers.size?1:0);
  const over=T.filter(t=>t.status!=='Resolved'&&t.tp.tpor==='Overdue').length;
  return `<div class="mob"><div class="msearch"><label class="search">⌕<input id="mq" type="search" placeholder="Search name or ticket ID" value="${esc(S.q)}" aria-label="Search tickets"></label><a class="btn p" href="#new-ticket">+ New</a></div>
  <p class="msum">${s.act} active · ${over} overdue · ${s.pct.toFixed(1)}% within TPOR</p>
  <div class="chips" role="tablist" aria-label="Quick views">${QV.map(q=>`<button type="button" role="tab" class="chip ${q[0]===v[0]?'on':''}" aria-selected="${q[0]===v[0]}" data-qv="${q[0]}">${q[1]} <span>${T.filter(q[2]).length}</span></button>`).join('')}</div>
  <div class="mtools"><button type="button" class="btn ${nf?'soft':''}" data-pop id="fBtnM">⚑ Filter${nf?' · '+nf:''}</button><button type="button" class="btn" data-pop id="moreM">More ⌄</button></div>
  <p class="mcount">${a.length} ticket${a.length===1?'':'s'} · ${v[1]} · ${S.sort==='id'?'most urgent first':'sorted'}</p>
  <div class="mlist">${a.map(cardHtml).join('')||`<div class="empty" style="padding:28px 8px">No tickets match.${nf||S.q?'<br><br><button class="btn" id="clearAllM">Clear search and filters</button>':''}</div>`}</div></div>`}
function stats(){const res=T.filter(t=>t.status==='Resolved'),act=T.filter(t=>t.status!=='Resolved');const oi=act.filter(t=>t.status!=='Escalated').length,esc_=act.length-oi;
  const within=res.filter(t=>t.tp.tpor==='Within TPOR').length;const avg=res.length?res.reduce((s,t)=>s+t.tp.days,0)/res.length:0;
  return{total:T.length,res:res.length,act:act.length,oi,esc:esc_,within,avg,pct:res.length?within/res.length*100:0}}
/* Optional columns carry class c-<key>: while a ticket is open beside the list (body.ssm-split), all but status and TPOR hide */
function rowHtml(t){const c=t.tp,C=S.cols;return `<tr class="t${cur&&cur.ticket_no===t.id?' sel':''}" data-id="${esc(t.id)}" tabindex="0"><td><span class="id">${esc(t.id)}</span></td><td><div class="n">${esc(t.name)}</div><div class="u">${esc(t.unit)}</div></td>`+
  (C.type?`<td class="c-type">${esc(t.type)}</td>`:'')+(C.officer?`<td class="c-officer">${esc(offName(t.officer))}</td>`:'')+(C.priority?`<td class="c-priority">${pill('p-'+t.priority,t.priority)}</td>`:'')+(C.status?`<td class="c-status">${pill(sCls(t.status),t.status)}</td>`:'')+
  (C.recv?`<td class="c-recv">${fd(t.recv)}</td>`:'')+(C.res?`<td class="c-res">${fd(t.res)}</td>`:'')+(C.days?`<td class="c-days">${esc(c.daysTxt)}</td>`:'')+(C.tpor?`<td class="c-tpor">${pill(c.cls,c.tpor)}</td>`:'')+(C.deadline?`<td class="c-deadline">${fd(c.dl)}</td>`:'')+(C.channel?`<td class="c-channel">${esc(t.channel)}</td>`:'')+'</tr>'}
function tickets(){const s=stats();const a=filtered();const ncol=2+Object.values(S.cols).filter(Boolean).length;
  const gk={status:'status',priority:'priority',officer:'officer',type:'type'}[S.group];let body='';
  if(!T.length)body=`<tr><td colspan="${ncol}"><div class="empty">No tickets yet. Requests submitted through the <a href="${esc(CFG.formUrl)}" target="_blank" rel="noopener">SSM Request Form</a> appear here.</div></td></tr>`;
  else if(!a.length)body=`<tr><td colspan="${ncol}"><div class="empty">No tickets match these filters.<br><br><button class="btn" id="clearAll">Clear filters</button></div></td></tr>`;
  else if(gk){const g={};a.forEach(t=>(g[t[gk]]=g[t[gk]]||[]).push(t));body=Object.entries(g).map(([k,v])=>`<tr class="grp"><td colspan="${ncol}">${esc(gk==='officer'?offName(k):k)} · ${v.length}</td></tr>`+v.map(rowHtml).join('')).join('')}
  else body=a.map(rowHtml).join('');
  const list=`<div class="scroll"><table><thead><tr><th>Ticket ID</th><th>Requester / unit</th>${COLS.filter(c=>S.cols[c[0]]).map(c=>`<th class="c-${c[0]}">${c[1]}</th>`).join('')}</tr></thead><tbody>${body}</tbody></table></div>`;
  const cols=(S.showRes?STATUSES:STATUSES.slice(0,3));
  const board=`<div class="board" style="grid-template-columns:repeat(${cols.length},minmax(240px,1fr))">${cols.map(st=>{const v=a.filter(t=>t.status===st);return `<div class="col"><header>${pill(sCls(st),st)}<span>${v.length}</span></header>${v.map(t=>{const c=t.tp;return `<button class="tk" data-id="${esc(t.id)}"><span class="id">${esc(t.id)}</span><b>${esc(t.type)}</b><span class="m">${esc(t.name)}</span><div class="hrow" style="margin:10px 0 6px">${pill('p-'+t.priority,t.priority)}<span class="m">${esc(offName(t.officer))} · ${esc(c.daysTxt.replace('elapsed','wd elapsed'))}<br><span class="pill ${c.cls}" style="padding:0;background:none">${esc(c.tpor)}</span></span></div><span class="m">Received ${sd(t.recv)}</span></button>`}).join('')||'<p class="m" style="text-align:center;padding:20px 0">No tickets</p>'}</div>`}).join('')}</div>`;
  const offLabel=S.officers.size?[...S.officers].slice(0,2).map(offName).join(', ')+(S.officers.size>2?' +'+(S.officers.size-2):''):'Officer';
  view.innerHTML=`<div class="top desk"><div><h1>All Tickets</h1><p class="sub">Every request. One organised workspace.</p></div><div class="hrow"><button class="btn" id="exp">↥ Export</button><a class="btn p" href="#new-ticket">+ New ticket</a></div></div>
  ${mobileHtml(s)}
  <div class="kpis desk"><div class="card kpi"><small>Total tickets</small><b>${s.total}</b><span class="g">${s.act} active · ${s.res} resolved</span></div>
  <div class="card kpi"><small>Open &amp; In Progress</small><b>${s.oi}</b><span>${s.esc} Escalated · ${s.act} active in total</span></div>
  <div class="card kpi"><small>Resolved</small><b>${s.res}</b><span>Avg turnaround: ${s.avg.toFixed(1)} working days</span></div>
  <div class="card kpi"><small>Within TPOR</small><b class="a">${s.pct.toFixed(1)}%</b><span class="g">${s.within} / ${s.res} resolved within TPOR</span></div></div>
  <div class="card desk"><div class="wsbar"><button class="btn ${S.list==='list'?'on':''}" data-v="list">☷ List view</button><button class="btn ${S.list==='board'?'on':''}" data-v="board">▥ Board view</button><span class="sub" style="margin:0 0 0 14px">${S.fStatus||S.fPrio||S.fTpor||S.q||S.officers.size?'Filtered requests':'All requests'}</span><button class="btn" id="reload" style="margin:0 0 0 auto" title="Load the latest tickets">↻ Refresh</button></div>
  <div class="toolbar"><label class="search">⌕<input id="q" placeholder="Search tickets…" value="${esc(S.q)}" aria-label="Search tickets"></label>
  <button class="btn ${S.fStatus||S.fPrio||S.fTpor?'soft':''}" data-pop id="fBtn">⚑ Filter${S.fStatus||S.fPrio||S.fTpor?' · '+[S.fStatus,S.fPrio,S.fTpor].filter(Boolean).length:''}</button><button class="btn" data-pop id="sBtn">↕ Sort</button><button class="btn ${S.group?'soft':''}" data-pop id="gBtn">≡ Group by${S.group?': '+S.group:''}</button>
  <button class="btn soft" id="resBtn" aria-pressed="${S.showRes}">${S.showRes?'☑':'□'} Show resolved</button><button class="btn ${S.officers.size?'soft':''}" data-pop id="oBtn">${esc(offLabel)} ⌄</button>
  <button class="btn" data-pop id="cBtn" style="margin-left:auto">▦ Columns</button></div>
  ${S.list==='list'?list:board}<div class="foot"><span>${a.length} ticket${a.length===1?'':'s'} shown</span></div></div>
  <p class="note">TPOR: ${SET.tpor_duration} working days (${dayNames()}${SET.holidays.length?', public holidays excluded':''}). Open tickets show elapsed working days; resolved tickets show final turnaround.</p>`;
  bindTickets()}
function bindTickets(){
  const q=$('#q');q.addEventListener('input',()=>{S.q=q.value;const pos=q.selectionStart;tickets();const n=$('#q');n.focus();n.setSelectionRange(pos,pos)});
  view.querySelectorAll('[data-v]').forEach(b=>b.onclick=()=>{S.list=b.dataset.v;saveView();tickets()});
  view.querySelectorAll('[data-id]').forEach(r=>{r.onclick=()=>openTicket(r.dataset.id);r.onkeydown=e=>{if(e.key==='Enter')openTicket(r.dataset.id)}});
  $('#resBtn').onclick=()=>{S.showRes=!S.showRes;saveView();tickets()};
  $('#reload').onclick=()=>loadTickets().then(()=>{tickets();toast('Tickets refreshed')},fail);
  const ca=$('#clearAll');if(ca)ca.onclick=()=>{S.q='';S.fStatus='';S.fPrio='';S.fTpor='';S.officers.clear();tickets()};
  $('#exp').onclick=()=>{const rows=[['Ticket ID','Requester','Unit','Request type','Officer','Priority','Status','Received','Resolved','Days','TPOR status','TPOR deadline','Channel']].concat(filtered().map(t=>{const c=t.tp;return[t.id,t.name,t.unit,t.type,t.officer,t.priority,t.status,fd(t.recv),fd(t.res),c.daysTxt,c.tpor,fd(c.dl),t.channel]}));
    const csv=rows.map(r=>r.map(v=>/[",\n]/.test(String(v))?'"'+String(v).replace(/"/g,'""')+'"':v).join(',')).join('\n');
    navigator.clipboard.writeText(csv).then(()=>toast('Copied '+(rows.length-1)+' tickets as CSV — paste into Excel'),()=>toast('Copy was blocked by the browser'))};
  $('#fBtn').onclick=e=>{const p=openPop(e.currentTarget,`<h3>Filter tickets</h3><p class="sub" style="margin:0">Match all of the following conditions</p><label for="fs">Status</label><select id="fs"><option value="">Any status</option>${STATUSES.map(s=>`<option ${S.fStatus===s?'selected':''}>${s}</option>`).join('')}</select><label for="fp">Priority</label><select id="fp"><option value="">Any priority</option>${PRIOS.map(s=>`<option ${S.fPrio===s?'selected':''}>${s}</option>`).join('')}</select><label for="ft">TPOR status</label><select id="ft"><option value="">Any TPOR status</option>${['On Track','Due Today','Overdue'].map(s=>`<option ${S.fTpor===s?'selected':''}>${s}</option>`).join('')}</select><p class="sub" id="fm"></p><div class="hrow" style="justify-content:space-between"><button class="btn" id="fc">Clear all</button><button class="btn p" id="fa">Apply filters</button></div>`);
    const upd=()=>{const st=p.querySelector('#fs').value,pr=p.querySelector('#fp').value,tp=p.querySelector('#ft').value;const n=T.filter(t=>(!st||t.status===st)&&(!pr||t.priority===pr)&&(!tp||t.tp.tpor===tp)&&(S.showRes||st==='Resolved'||t.status!=='Resolved')).length;p.querySelector('#fm').textContent=n+' ticket'+(n===1?'':'s')+' match this selection'};upd();
    p.querySelector('#fs').onchange=upd;p.querySelector('#fp').onchange=upd;p.querySelector('#ft').onchange=upd;
    p.querySelector('#fc').onclick=()=>{S.fStatus=S.fPrio=S.fTpor='';closePop();tickets()};
    p.querySelector('#fa').onclick=()=>{S.fStatus=p.querySelector('#fs').value;S.fPrio=p.querySelector('#fp').value;S.fTpor=p.querySelector('#ft').value;if(S.fStatus==='Resolved')S.showRes=true;closePop();tickets()}};
  const menu=(btn,title,opts,cur,set)=>{const p=openPop(btn,`<h3>${title}</h3>`+opts.map(([v,l])=>`<button class="opt ${cur===v?'on':''}" data-o="${v}">${cur===v?'●':'○'} ${l}</button>`).join(''),300);p.querySelectorAll('[data-o]').forEach(b=>b.onclick=()=>{set(b.dataset.o);closePop();tickets()})};
  $('#sBtn').onclick=e=>menu(e.currentTarget,'Sort tickets',[['id','Ticket ID · newest first'],['recv-desc','Received date · newest first'],['recv-asc','Received date · oldest first'],['prio','Priority · most urgent first'],['deadline','TPOR deadline · soonest first']],S.sort,v=>S.sort=v);
  $('#gBtn').onclick=e=>menu(e.currentTarget,'Group by',[['','No grouping'],['status','Status'],['priority','Priority'],['officer','Officer'],['type','Request type']],S.group,v=>{S.group=v;S.list='list'});
  $('#oBtn').onclick=e=>{const me=ME()?[ME().name]:[];const names=me.concat(OFFICERS().filter(o=>!me.includes(o))).concat('Unassigned');
    const p=openPop(e.currentTarget,`<h3>Filter by officer</h3>${names.map(o=>`<label class="opt" style="margin:0;color:inherit"><input type="checkbox" value="${esc(o)}" ${S.officers.has(o)?'checked':''}> ${esc(offName(o))}</label>`).join('')}<div class="hrow" style="justify-content:space-between;margin-top:8px"><button class="btn" id="oc">Clear</button><button class="btn p" id="oa">Apply</button></div>`,280);
    p.querySelector('#oc').onclick=()=>{S.officers.clear();closePop();tickets()};p.querySelector('#oa').onclick=()=>{S.officers=new Set([...p.querySelectorAll('input:checked')].map(i=>i.value));closePop();tickets()}};
  $('#cBtn').onclick=e=>{const p=openPop(e.currentTarget,`<h3>Columns</h3><p class="sub" style="margin:0 0 8px">Ticket ID and requester are always shown.</p>${COLS.map(([k,l])=>`<label class="opt" style="margin:0;color:inherit"><input type="checkbox" data-k="${k}" ${S.cols[k]?'checked':''}> ${l}</label>`).join('')}`,280);
    p.querySelectorAll('[data-k]').forEach(i=>i.onchange=()=>{S.cols[i.dataset.k]=i.checked?1:0;saveView();tickets()})};
  // Phone layout: its search, chips, Filter and More reuse the desktop handlers above (they open next to the button tapped)
  const mq=$('#mq');mq.addEventListener('input',()=>{S.q=mq.value;const pos=mq.selectionStart;tickets();const n=$('#mq');n.focus();n.setSelectionRange(pos,pos)});
  view.querySelectorAll('[data-qv]').forEach(b=>b.onclick=()=>{S.qv=b.dataset.qv;tickets()});
  $('#fBtnM').onclick=e=>$('#fBtn').onclick(e);
  $('#moreM').onclick=e=>{const btn=e.currentTarget;const p=openPop(btn,'<h3>More</h3>'+[['s','↕ Sort'],['o','Officer'],['x','↥ Export (copy as CSV)']].map(([k,l])=>`<button class="opt" data-m="${k}">${l}</button>`).join(''),280);
    p.querySelectorAll('[data-m]').forEach(b=>b.onclick=()=>{const k=b.dataset.m;closePop();const ev={currentTarget:btn};if(k==='s')$('#sBtn').onclick(ev);else if(k==='o')$('#oBtn').onclick(ev);else $('#exp').onclick(ev)})};
  const cm=$('#clearAllM');if(cm)cm.onclick=()=>{S.q='';S.fStatus='';S.fPrio='';S.fTpor='';S.officers.clear();tickets()}}

/* ---------- TICKET DRAWER ---------- */
let cur=null,dtab='details',busy=false;
/* Wide screens (over 1100px): the ticket opens BESIDE the list (body.ssm-split): no dark layer, the list stays clickable
   and narrows to ticket, requester, status and TPOR, the open ticket is highlighted, and ‹ › (or the up/down arrow keys)
   step through the tickets in the order shown. Narrower screens keep the panel over a dimmed page; phones, full screen. */
const SPLIT=matchMedia('(min-width:1101px)');
let BIG=false;try{BIG=localStorage.getItem('ssm-panel-big')==='1'}catch(e){}
// Side panel beside the list (wide screens), over a dimmed page (narrower), or expanded into a centred pop-up (BIG)
function panelLayout(){const split=SPLIT.matches&&!BIG;const hd=document.getElementById('header');document.body.style.setProperty('--ssm-top',(split&&hd?hd.offsetHeight:0)+'px');
  document.body.classList.toggle('ssm-split',split);document.body.classList.toggle('ssm-big',BIG);$('#scrim').classList.toggle('on',!split)}
const listIds=()=>[...view.querySelectorAll('tr.t[data-id],.mcard[data-id]')].filter(e=>e.offsetParent).map(e=>e.dataset.id);
const markSel=()=>view.querySelectorAll('tr.t[data-id]').forEach(r=>r.classList.toggle('sel',!!cur&&r.dataset.id===cur.ticket_no));
const closeDrawer=()=>{openSeq++;const was=cur&&cur.ticket_no;$('#drawer').classList.remove('on');$('#scrim').classList.remove('on');document.body.classList.remove('ssm-split','ssm-big');cur=null;markSel();
  const r=was&&view.querySelector(`tr.t[data-id="${CSS.escape(was)}"]`);if(r&&$('#drawer').contains(document.activeElement))r.focus()};
$('#scrim').onclick=closeDrawer;
const stepTicket=d=>{if(!cur)return;const ids=listIds(),i=ids.indexOf(cur.ticket_no);if(i>=0&&ids[i+d])openTicket(ids[i+d],dtab)};
document.addEventListener('keydown',e=>{if(!cur||!$('#drawer').classList.contains('on')||e.altKey||e.ctrlKey||e.metaKey)return;
  if(e.key!=='ArrowDown'&&e.key!=='ArrowUp')return;if(/^(INPUT|TEXTAREA|SELECT)$/.test(e.target.tagName)||e.target.isContentEditable)return;
  const ids=listIds(),i=ids.indexOf(cur.ticket_no),n=i+(e.key==='ArrowDown'?1:-1);if(i>=0&&ids[n]){e.preventDefault();openTicket(ids[n],dtab)}});
async function openTicket(id,tab){const t=T.find(x=>x.id===id);if(!t)return;dtab=tab||'details';
  // No "Loading…" screen: the panel keeps the ticket it shows (or stays shut) until the next one has arrived
  const my=++openSeq;try{const x=await api('/tickets/'+t.key);if(my!==openSeq)return;cur=x;panelLayout();drawer();$('#drawer').classList.add('on');markSel();$('#drawer').focus()}catch(e){if(my===openSeq){closeDrawer();fail(e)}}}
let openSeq=0;
// Save a change, then show the saved ticket and refresh the list behind it
async function save(body,msg){if(busy)return;busy=true;try{cur=await api('/tickets/'+cur.id,{method:'PATCH',body});const m=mapTicket(cur);const i=T.findIndex(x=>x.key===m.key);if(i>=0)T[i]=m;refresh();drawer();if(msg)toast(msg)}catch(e){fail(e);drawer()}finally{busy=false}}
function drawer(){const x=cur,t=mapTicket(x),c=t.tp,res=t.status==='Resolved',edit=canEdit(t);
  const sel=(id,arr,v,dis)=>`<select id="${id}" ${dis?'disabled':''}>${arr.map(([val,l])=>`<option value="${esc(val)}" ${String(val)===String(v)?'selected':''}>${esc(l)}</option>`).join('')}</select>`;
  const officerOpts=[['','Unassigned']].concat(MEMBERS().map(m=>[m.id,m.name]));
  const age=res?`Resolved ${fd(t.res)} · ${c.days} working day${c.days===1?'':'s'}`:`Age ${c.days} working day${c.days===1?'':'s'}`;
  const desc=(x.details||[]).map(d=>`<div><b style="font-weight:500;color:var(--ink)">${esc(d.label)}:</b> ${esc(d.value||'—')}</div>`).join('')||'<p class="sub">No details.</p>';
  const files=(x.attachments||[]).map(a=>`<a class="file" style="margin-top:10px;text-decoration:none;color:inherit" href="${esc(CFG.api)}/tickets/${x.id}/attachments/${a.id}"><span>▤ ${esc(a.original_name)}</span><span class="sub" style="margin:0">${Math.max(1,Math.round(a.size/1024))} KB · Download</span></a>`).join('');
  const who=x.audience?`<div class="sub" style="margin-bottom:6px">For: ${x.audience==='team'?'their team':'themselves'}</div>`:'';
  const det=`<div class="sec" style="padding-top:0"><small class="sub" style="font-size:11px;font-weight:600">REQUESTER INFORMATION</small><div class="top" style="margin-top:6px"><div><h3 style="font-size:16px">${esc(x.requester_name)}</h3><span class="sub">${esc(x.requester_position)} · ${esc(x.requester_unit)}</span></div><div style="font-size:13px"><span class="id">${esc(x.requester_email)}</span><br><span class="sub">${esc(x.requester_phone)} · IC: ${esc(x.requester_ic)}</span></div></div></div>
  <div class="dgrid">${ADMIN()?`<label for="dO">Assigned officer</label>${sel('dO',officerOpts,x.assignee?x.assignee.id:'',res)}`:`<span class="dlab">Assigned officer</span><span class="dval">${esc(t.officer)}</span>`}${ADMIN()?`<label for="dP">Priority</label>${sel('dP',PRIOS.map(p=>[p,p]),t.priority,res)}`:`<span class="dlab">Priority</span><span class="dval">${esc(t.priority)}</span>`}<label for="dS">Status</label>${sel('dS',STATUSES.map(s=>[s,s]),t.status,!edit)}<label>TPOR deadline</label><span>${fd(c.dl)}</span></div>
  ${edit?'':`<p class="note lock">${ADMIN()?'':'Only the assigned officer or an administrator can change this ticket.'}</p>`}
  <div class="sec"><h3>Request description</h3>${who}<div style="color:var(--mut);font-size:13px;display:grid;gap:4px">${desc}</div>${files}</div>
  <div class="sec"><h3>Internal comments</h3>${(x.comments||[]).map(m=>{const d=new Date(m.created_at);return `<div class="cmt"><small>${esc(m.author_name)} · ${sd(d)}, ${hm(d)}</small>${esc(m.body)}</div>`}).join('')||'<p class="sub">No comments yet.</p>'}<form id="cf" class="hrow" style="flex-wrap:nowrap"><input type="text" id="ci" placeholder="Write an internal comment…" aria-label="Internal comment"><button class="btn" aria-label="Post comment">↗</button></form></div>
  <div class="sec"><h3>Resolution notes</h3><textarea id="rn" placeholder="Record the action taken before resolving this ticket." ${res||!edit?'readonly':''}>${esc(x.resolution_notes||'')}</textarea>
  <p class="note" style="color:var(--${c.cls==='t-ok'?'grn':c.cls==='t-due'?'amb':'red'})">TPOR: ${esc(c.tpor)}${c.tpor==='On Track'?' · due '+fd(c.dl):''}</p></div>`;
  const act=`<div class="sec" style="padding-top:0"><h2>Complete activity history</h2><p class="sub">Every change, in chronological order.</p>${(x.activity||[]).map(l=>{const d=new Date(l.created_at);return `<div class="act"><time>${sd(d)} · ${hm(d)}</time><div><h3>${esc(l.event)}</h3><p>${esc(l.description||'')}</p></div></div>`}).join('')}</div>`;
  $('#drawer').innerHTML=`${VA?`<p class="dvas">Viewing as ${esc(vaLabel(VA))} · practice, nothing is saved</p>`:''}<div class="top"><button class="btn mback" id="dxm">← All tickets</button>${(()=>{const ids=listIds(),i=ids.indexOf(t.id);return i<0?'':`<span class="tnav"><button type="button" class="btn" data-step="-1" ${i<1?'disabled':''} aria-label="Previous ticket" title="Previous ticket (↑)">‹</button><span>${i+1} of ${ids.length}</span><button type="button" class="btn" data-step="1" ${i>=ids.length-1?'disabled':''} aria-label="Next ticket" title="Next ticket (↓)">›</button></span>`})()}<span class="id" style="font-weight:600">${esc(t.id)}</span><button type="button" class="btn" id="dexp" aria-label="${BIG?'Back to side panel':'Expand'}" title="${BIG?'Back to side panel':'Expand'}">${BIG?'⤡':'⤢'}</button><button class="btn" id="dx" aria-label="Close">×</button></div><h1 style="font-size:24px;margin-top:8px">${esc(t.title)}</h1><p class="sub">${esc(t.type)} · Received ${fd(t.recv)} · ${age} · ${esc(t.channel)}</p>
  <div class="hrow" style="margin:16px 0 20px"><button class="btn ${dtab==='details'?'on':''}" data-t="details" style="min-width:90px">Details</button><button class="btn ${dtab==='activity'?'on':''}" data-t="activity" style="min-width:90px">Activity</button></div>
  ${dtab==='details'?det:act}<div class="dfoot"><button class="btn" data-pop id="more">More actions ⌄</button>${!edit?'':res?`<button class="btn" id="reo">Reopen ticket</button>`:`<button class="btn p" id="mr" style="min-width:170px;justify-content:center">Mark as resolved</button>`}</div>`;
  const d=$('#drawer');d.tabIndex=-1;d.querySelectorAll('[data-step]').forEach(b=>b.onclick=()=>stepTicket(+b.dataset.step));$('#dx').onclick=closeDrawer;$('#dexp').onclick=()=>{BIG=!BIG;try{localStorage.setItem('ssm-panel-big',BIG?'1':'')}catch(e){}panelLayout();drawer();$('#dexp').focus()};$('#dxm').onclick=closeDrawer;d.querySelectorAll('[data-t]').forEach(b=>b.onclick=()=>{dtab=b.dataset.t;drawer()});
  const dO=$('#dO');if(dO)dO.onchange=()=>save({assigned_member_id:dO.value?(isNaN(+dO.value)?dO.value:+dO.value):null},dO.value?'Assigned to '+dO.options[dO.selectedIndex].text:'Ticket unassigned');
  const dP=$('#dP');if(dP)dP.onchange=()=>save({priority:dP.value},'Priority updated');
  const dS=$('#dS');if(dS)dS.onchange=()=>{if(dS.value==='Resolved'){dS.value=t.status;return resolve()}save({status:dS.value},'Status updated')};
  const cf=$('#cf');if(cf)cf.onsubmit=async e=>{e.preventDefault();const v=$('#ci').value.trim();if(!v||busy)return;busy=true;try{await api('/tickets/'+x.id+'/comments',{method:'POST',body:{body:v}});cur=await api('/tickets/'+x.id);drawer();toast('Comment added')}catch(er){fail(er)}finally{busy=false}};
  const mr=$('#mr');if(mr)mr.onclick=resolve;
  const reo=$('#reo');if(reo)reo.onclick=()=>save({status:'In Progress'},t.id+' reopened');
  $('#more').onclick=e=>{const p=openPop(e.currentTarget,`<h3>More actions</h3>${edit&&!res&&t.status!=='Escalated'?'<button class="opt" data-a="esc">⚠ Escalate ticket</button>':''}<button class="opt" data-a="mail">✉ Copy requester email</button><button class="opt" data-a="act">◷ View activity history</button>`,260);
    const es=p.querySelector('[data-a=esc]');if(es)es.onclick=()=>{closePop();save({status:'Escalated'},t.id+' escalated')};
    p.querySelector('[data-a=mail]').onclick=()=>{closePop();navigator.clipboard.writeText(x.requester_email).then(()=>toast('Copied '+x.requester_email),()=>toast(x.requester_email))};
    p.querySelector('[data-a=act]').onclick=()=>{closePop();dtab='activity';drawer()}}}
function resolve(){const r=$('#rn');const notes=r?r.value.trim():'';if(!notes){toast('Add resolution notes before resolving');if(r){r.focus();r.style.borderColor='var(--red)'}return}
  save({status:'Resolved',resolution_notes:notes},'Resolution saved · '+cur.ticket_no+' marked as resolved')}
const refresh=()=>{const r=route();welcomeRender();if(r==='tickets')tickets();else if(r==='overview')overview()};

/* ---------- NEW TICKET (officers logging a request: phone, WhatsApp, walk-in...) ---------- */
const NT={type:'',sub:'',who:'myself',vals:{}};
const fld=(l,name,ph,t,opts,req=true)=>{const id='n_'+name.replace(/\W+/g,'_');return `<div class="f" ${req?'data-req="1"':''} data-n="${esc(name)}"><label for="${id}">${esc(l)}${req?' *':''}</label>${t==='select'?`<select id="${id}" name="${esc(name)}"><option value="">${esc(ph)}</option>${opts.map(o=>`<option>${esc(o)}</option>`).join('')}</select>`:t==='area'?`<textarea id="${id}" name="${esc(name)}" placeholder="${esc(ph)}"></textarea>`:`<input type="${t||'text'}" id="${id}" name="${esc(name)}" placeholder="${esc(ph)}">`}<span class="err">Required</span></div>`};
function newTicket(){const ty=CAT.types[NT.type];const sub=ty?(ty.subcategories[NT.sub]||Object.values(ty.subcategories)[0]):null;
  let s1=`<div class="fg"><div class="f" data-req="1"><label for="nType">Request type *</label><select id="nType" name="request_type"><option value="">Select request type</option>${Object.entries(CAT.types).map(([k,v])=>`<option value="${esc(k)}" ${k===NT.type?'selected':''}>${esc(v.label)}</option>`).join('')}</select><span class="err">Required</span></div>`;
  if(ty){const subs=Object.entries(ty.subcategories);s1+=subs.length===1&&!subs[0][1].label?`<input type="hidden" name="subcategory" value="${esc(subs[0][0])}">`:`<div class="f"><label for="nSub">Subcategory *</label><select id="nSub" name="subcategory">${subs.map(([k,v])=>`<option value="${esc(k)}" ${k===NT.sub?'selected':''}>${esc(v.label||ty.label)}</option>`).join('')}</select></div>`}
  if(sub&&sub.guideline)s1+=`<div class="guide"><b>${esc(sub.guideline_title||'Request guidelines')}</b>${sub.guideline.map(esc).join('<br>')}</div>`;s1+='</div>';
  if(sub&&sub.outside_scope){view.innerHTML=shell(s1+`<div class="guide" style="margin-top:16px;background:var(--ambbg);border-color:transparent;color:var(--ink)"><b style="color:var(--amb)">Outside our service scope</b>Please contact the following unit for further assistance.<h3 style="margin:12px 0 6px">${esc(sub.outside_scope.unit)}</h3>${sub.outside_scope.lines.map(l=>`<div ${l.gap?'style="margin-top:8px"':''}>${l.icon==='telephone'?'☎ ':l.icon?'⌖ ':''}${esc(l.text)}</div>`).join('')}</div>`);return bindNew()}
  const s2=`<h2>02 Requester information</h2><div class="fg">${fld('Full name','requester_name','Enter full name')}${fld('IC number','requester_ic','XX-XXXXXX')}${fld('Position / designation','requester_position','Select position','select',CAT.positions)}${fld('Department / unit / school','requester_unit','Select department / unit / school','select',CAT.departments)}${fld('Government email','requester_email','Enter active government email','email')}${fld('Contact number','requester_phone','+673','tel')}${fld('Communication channel','channel','Select channel','select',CAT.channels)}${fld('Priority','priority','Normal','select',PRIOS,false)}</div>`;
  let s3='<h2>03 Request details</h2>';
  if(!sub)s3+='<p class="sub">Select a request type to continue.</p>';
  else{let set=sub;let head='';
    if(sub.audience){set=sub.audience[NT.who];head=`<input type="hidden" name="audience" value="${NT.who}"><div style="grid-column:1/-1"><label style="font-size:13px;font-weight:500;display:block;margin-bottom:6px">Who is this request for?</label><div class="seg"><button type="button" class="btn ${NT.who==='myself'?'on':''}" data-w="myself">For myself</button><button type="button" class="btn ${NT.who==='team'?'on':''}" data-w="team">For my team</button></div></div>`+(set.template?`<a class="btn soft" style="grid-column:1/-1;justify-content:center" href="${esc(CFG.templateUrl)}" download>↓ Download Appraisal List Template (.xlsx)</a>`:'')}
    const up=set.upload;
    s3+=`<div class="fg">`+head+(set.fields||[]).map(f=>fld(f.label,'details['+f.key+']',f.placeholder||(f.type==='date'?'':'Enter details'),/^(Description|Purpose)/.test(f.label)?'area':f.type==='date'?'date':'text',null,f.required!==false)).join('')+
    (up?`<div style="grid-column:1/-1" class="f" data-n="files"><label style="font-size:13px;font-weight:500;display:block;margin-bottom:5px">${esc(up.excel?'Completed Excel template':up.label)}${up.required?' *':''}</label><label class="drop" id="drop">↑ ${up.excel?'Upload completed Excel template':'Upload documents'}<input type="file" id="nFile" name="files[]" multiple ${up.excel?'accept=".xlsx,.xls"':'accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx"'}></label><div id="flist" class="sub"></div><span class="err"></span></div>`:'')+
    `<div></div><button class="btn p" id="create" style="justify-content:center;min-height:42px">Create ticket</button></div>`}
  view.innerHTML=shell(s1+s2+s3);bindNew()}
const shell=inner=>`<h1>SSM Secretariat Support Ticket Form</h1><p class="sub">Unit Sumber Digital dan Inovasi (APD) · Ministry of Education · Log a request received by phone, WhatsApp, email, walk-in or letter. Requesters can also use the <a href="${esc(CFG.formUrl)}" target="_blank" rel="noopener">public form</a>.</p>
  <div class="grid2"><form class="card form" id="nf" novalidate><h2>01 Request information</h2>${inner}</form>
  <div><div class="card side"><h3>Submission and follow-up guidelines</h3><p class="sub" style="font-size:12px">Provide complete and accurate information to help us process your request efficiently.</p><ol><li><b>Provide requester details</b>Use an active government email address and contact number.</li><li><b>Categorise your request</b>Select the appropriate request type and subcategory.</li><li><b>Include supporting documents</b>Attach relevant documents, where applicable.</li><li><b>Keep your Ticket ID</b>Check your email or WhatsApp notification for your Ticket ID. Quote this ID when following up on your request.</li></ol><p style="font-size:12px;color:var(--ac);margin:0">A unique Ticket ID is automatically generated upon submission.</p></div>
  <div class="safe"><b>Your information stays protected</b>We value your privacy. Your personal information is used for request verification and processing by authorised officers.</div></div></div>`;
function bindNew(){const form=$('#nf');
  form.querySelectorAll('input:not([type=file]):not([type=hidden]),select,textarea').forEach(e=>{if(e.name&&e.name!=='request_type'&&e.name!=='subcategory'&&NT.vals[e.name]!=null)e.value=NT.vals[e.name];e.addEventListener('input',()=>{NT.vals[e.name]=e.value;const f=e.closest('.f');if(f)f.classList.remove('bad')})});
  ['requester_position','requester_unit'].forEach(n=>SearchSelect.enhance(form.querySelector(`select[name="${n}"]`)));
  $('#nType').onchange=e=>{NT.type=e.target.value;NT.sub=NT.type?Object.keys(CAT.types[NT.type].subcategories)[0]:'';NT.who='myself';newTicket()};
  const sub=$('#nSub');if(sub)sub.onchange=()=>{NT.sub=sub.value;NT.who='myself';newTicket()};
  view.querySelectorAll('[data-w]').forEach(b=>b.onclick=()=>{NT.who=b.dataset.w;newTicket()});
  const fi=$('#nFile');if(fi)fi.onchange=()=>{$('#flist').innerHTML=[...fi.files].map(f=>'▤ '+esc(f.name)+' · '+Math.max(1,Math.round(f.size/1024))+' KB').join('<br>')};
  form.onsubmit=async e=>{e.preventDefault();if(busy)return;let bad=null;
    form.querySelectorAll('.f[data-req]').forEach(f=>{const i=f.querySelector('input,select,textarea');const ok=i.value.trim()&&(i.type!=='email'||/^\S+@\S+\.\S+$/.test(i.value));f.classList.toggle('bad',!ok);if(!ok){f.querySelector('.err').textContent='Required';if(!bad)bad=i}});
    if(bad){bad.focus();toast('Please complete the required fields');return}
    const fdata=new FormData(form);if(!fdata.get('priority'))fdata.set('priority','Normal');
    const btn=$('#create');busy=true;btn.disabled=true;btn.textContent='Creating…';
    try{const x=await api('/tickets',{method:'POST',body:fdata});NT.type='';NT.sub='';NT.who='myself';NT.vals={};await loadTickets();location.hash='tickets';setTimeout(()=>{toast('Ticket '+x.ticket_no+' created');openTicket(x.ticket_no)},60)}
    catch(er){if(er.errors){let first=null;Object.entries(er.errors).forEach(([k,m])=>{const n=k.replace(/\.(\w+)$/,'[$1]').replace(/^files\[\d+\]$/,'files').replace(/^files\.\d+$/,'files');const f=form.querySelector(`.f[data-n="${CSS.escape(n)}"]`);if(f){f.classList.add('bad');const s=f.querySelector('.err');if(s)s.textContent=m[0];if(!first)first=f}});if(first)first.scrollIntoView({block:'center'})}fail(er)}
    finally{busy=false;if(btn.isConnected){btn.disabled=false;btn.textContent='Create ticket'}}}}

/* ---------- SETTINGS ---------- */
let editTpl=-1,holDraft=null;
/* ---------- Settings > Templates: the editor with its live preview ----------
   Left: subject and message, placeholder buttons (inserted where the cursor is), a warning for anything in {{ }} that is
   not a placeholder. Right: the finished email in MESH's email layout (same rules as resources/views/mails/ssm-service-desk:
   greeting and name, "Label: value" lines become the summary table, button, helpline, Best Regards), filled in from a real
   ticket picked from the list; and the WhatsApp message for the same event (fixed wording, Notifier::whatsappText).
   "Send me a test" emails the unsaved text to the signed-in person (POST /templates/{id}/test). */
const TPL_KEYS=['ticket_id','requester_name','request_type','received_date','tpor_deadline','status'];
const TPL_STAT={received:'Open',in_progress:'In Progress',escalated:'Escalated',resolved:'Resolved'};
const TPL_EV={received:'Request received',in_progress:'In Progress',escalated:'Escalated',resolved:'Resolved'};
let tplCh='email',tplTk=null,tplMark=true;
const tplLong=d=>d?`${d.getDate()} ${['January','February','March','April','May','June','July','August','September','October','November','December'][d.getMonth()]} ${d.getFullYear()}`:'';
const tplTime=d=>{let h=d.getHours();const m=String(d.getMinutes()).padStart(2,'0'),ap=h<12?'AM':'PM';h=h%12||12;return h+':'+m+' '+ap};
function tplSamples(){return T.slice().sort((a,b)=>b.recv-a.recv).slice(0,8)}
function tplVals(ev){const t=T.find(x=>x.key===tplTk)||tplSamples()[0];
  if(!t)return{ticket_id:'SSM-0000',requester_name:'Sample Requester',request_type:'Password / Email',received_date:tplLong(today())+', 9:00 AM',received_short:fd(today())+', 9:00 AM',tpor_deadline:tplLong(today()),status:TPL_STAT[ev]||'Open',key:null};
  const x=t.raw,sub=x.subcategory_label&&x.subcategory_label!==x.request_type_label?' – '+x.subcategory_label:'';const dl=ymd(x.deadline);
  return{ticket_id:t.id,requester_name:t.name||'',request_type:(x.request_type_label||t.type||'')+sub,received_date:tplLong(t.recv)+', '+tplTime(t.recv),received_short:fd(t.recv)+', '+tplTime(t.recv),
    tpor_deadline:dl?tplLong(dl):'',status:TPL_STAT[ev]||t.status,key:t.key}}
function tplFill(s,v,mark){return esc(s).replace(/\{\{\s*([a-z_]+)\s*\}\}/gi,(m,k)=>{k=k.toLowerCase();
  if(TPL_KEYS.includes(k))return mark?`<span class="tpe-ph">${esc(v[k])}</span>`:esc(v[k]);
  return`<span class="tpe-ph bad" title="Not a placeholder: this would be sent as it is">${m}</span>`})}
function tplEmail(subj,body,v){const KV=/^([A-Za-z][A-Za-z \/()-]{1,28}):\s+(.+)$/,mk=tplMark;
  const msg=body.replace(/\r/g,'').trim().split(/\n{2,}/).filter(Boolean).map(b=>{const L=b.split('\n');
    if(L.length>=2&&L.every(l=>KV.test(l)))return'<table>'+L.map(l=>{const m=l.match(KV);return`<tr><td>${tplFill(m[1],v,mk)}</td><td>${tplFill(m[2].trim(),v,mk)}</td></tr>`}).join('')+'</table>';
    return'<p>'+tplFill(b,v,mk).replace(/\n/g,'<br>')+'</p>'}).join('');
  return`<div class="tpe-inbox"><div class="tpe-meta"><b>${subj.trim()?tplFill(subj,v,mk):'<i class="tpe-bad">No subject</i>'}</b><span>To: ${esc(v.requester_name)}</span></div><div class="tpe-bg"><div class="tpe-mail">
<div class="tpe-logo"><p class="w">MESH</p><p class="s">MOE Employee and Services Hub</p></div>
<p>Yang Mulia Pengiran / Tuan / Puan,</p><p style="font-weight:600">${esc(v.requester_name)}</p>
<div class="tpe-msg">${msg||'<p class="tpe-bad"><i>The message is empty.</i></p>'}<span class="tpe-btn">CHECK REQUEST STATUS</span>
<p class="tpe-gap">If you have any questions or require further assistance, please contact <b>+673 238 3098</b> and quote your Ticket ID. To check your request status, use your Ticket ID and IC number.</p></div>
<div class="tpe-gap"><p>Best Regards,</p><p>SSM Secretariat</p><p>Unit Sumber Digital dan Inovasi (APD), Ministry of Education</p><p class="tpe-auto">This email was generated automatically by Tiket Aduan SSM (SSM Helpdesk), MESH. Please do not reply to this email.</p></div></div></div></div>`}
function tplWa(ev,v){const dear=`Dear ${v.requester_name}, your SSM request *${v.ticket_id}* (${v.request_type})`;
  const st=`Check your request status any time at ${CFG.formUrl||'the SSM request form'} using your Ticket ID and IC number.`,auto='This is an automated message. Please do not reply.';
  const m={received:[`SSM Request Received: ${v.ticket_id}`,`${dear} has been received on ${v.received_short}. Status: Open. Our team will review it and update you.`,`Please quote your Ticket ID when following up. ${st} ${auto}`],
    in_progress:[`SSM Request In Progress: ${v.ticket_id}`,`${dear} is now being processed by our team. Status: In Progress.`,`We will message you again when there is an update. ${st} ${auto}`],
    escalated:[`SSM Request Escalated: ${v.ticket_id}`,`${dear} has been escalated for further assistance. Status: Escalated.`,`We will message you again when there is an update. ${st} ${auto}`],
    resolved:[`SSM Request Resolved: ${v.ticket_id}`,`${dear} has been resolved. Status: Resolved.`,`If you need further help, contact +673 238 3098 and quote your Ticket ID. ${auto}`]}[ev];
  if(!m)return'<p class="sub">No WhatsApp message is sent for this event.</p>';
  const bold=s=>esc(s).replace(/\*([^*]+)\*/g,'<b>$1</b>');const wa=SET.whatsapp||{};
  return`<div class="tpe-phone"><div class="tpe-wah"><i></i><span><b>MESH notifications (MNS)</b><small>WhatsApp business account</small></span></div>
<div class="tpe-bub"><p><b>SSM Secretariat, Unit Sumber Digital dan Inovasi (APD)</b></p><p><b>${esc(m[0])}</b></p><p>${bold(m[1])}</p><p>${bold(m[2])}</p><time>${tplTime(new Date())}</time></div></div>
<p class="tpe-lock">WhatsApp can't be edited here: it must use MESH's approved WhatsApp template (department, title and two short paragraphs, no line breaks), so its wording is set in the system. This is what goes out for <b>${esc(TPL_EV[ev]||ev)}</b>${wa.enabled?'':', when WhatsApp is switched on (it is off now)'}.</p>`}
function tplEditor(t){const opts=tplSamples();if(tplTk===null||!opts.some(x=>x.key===tplTk))tplTk=opts[0]?opts[0].key:null;
  return`<div class="tpl tpe" id="tpe"><div class="tpe-ed"><h3>${esc(t.name)}</h3>
<label class="sub" for="ts">Email subject</label><input type="text" id="ts" value="${esc(t.subject)}" maxlength="255">
<label class="sub" for="tb">Message</label><textarea id="tb" rows="12" maxlength="10000">${esc(t.body)}</textarea>
<div class="tpe-chips" aria-label="Insert a placeholder">${TPL_KEYS.map(k=>`<button type="button" data-ins="{{${k}}}">{{${k}}}</button>`).join('')}</div>
<p class="tpe-warn" id="tpw" role="status"></p>
<p class="note">Click a placeholder to put it where the cursor is. The greeting, the Check request status button, the helpline and "Best Regards, SSM Secretariat" are added for you. Lines such as Ticket ID: {{ticket_id}}, one under another, become the summary table.</p>
<div class="hrow" style="margin-top:10px"><button class="btn p" id="tsv">Save template</button><button class="btn" id="tst">Send me a test</button><button class="btn" id="tcx">Cancel</button></div></div>
<div class="tpe-pv"><div class="tpe-pvh"><h3>Preview</h3><div class="tpe-tabs" role="group" aria-label="Channel"><button type="button" data-ch="email" aria-pressed="${tplCh==='email'}">Email</button><button type="button" data-ch="wa" aria-pressed="${tplCh==='wa'}">WhatsApp</button></div></div>
<p class="tpe-samp">${opts.length?`<label for="tpk">Filled in with</label> <select id="tpk">${opts.map(x=>`<option value="${x.key}"${x.key===tplTk?' selected':''}>${esc(x.id)} · ${esc(x.name||'')}</option>`).join('')}</select>`:'Filled in with a sample ticket'}
<label class="tpe-mk"><input type="checkbox" id="tpm"${tplMark?' checked':''}> Highlight filled-in values</label></p><div id="tpv"></div></div></div>`}
function tplDraw(t){const pv=$('#tpv');if(!pv)return;const v=tplVals(t.event);
  pv.innerHTML=tplCh==='wa'?tplWa(t.event,v):tplEmail($('#ts').value,$('#tb').value,v);
  const mk=$('.tpe-mk');if(mk)mk.style.visibility=tplCh==='email'?'visible':'hidden';
  const bad=[...($('#ts').value+' '+$('#tb').value).matchAll(/\{\{\s*([a-z_]+)\s*\}\}/gi)].map(m=>m[1]).filter(k=>!TPL_KEYS.includes(k.toLowerCase()));
  $('#tpw').textContent=bad.length?'Not a placeholder: {{'+[...new Set(bad)].join('}}, {{')+'}}. It would be sent as typed. Use the placeholder buttons to insert one.':''}
function tplWire(t){let last=$('#tb');
  [$('#ts'),$('#tb')].forEach(f=>{f.addEventListener('focus',()=>{last=f});f.addEventListener('input',()=>tplDraw(t))});
  document.querySelectorAll('#tpe [data-ins]').forEach(b=>b.onclick=()=>{const f=last,s=f.selectionStart??f.value.length,e=f.selectionEnd??s,ins=b.dataset.ins;
    f.value=f.value.slice(0,s)+ins+f.value.slice(e);f.focus();f.selectionStart=f.selectionEnd=s+ins.length;tplDraw(t)});
  document.querySelectorAll('#tpe [data-ch]').forEach(b=>b.onclick=()=>{tplCh=b.dataset.ch;document.querySelectorAll('#tpe [data-ch]').forEach(x=>x.setAttribute('aria-pressed',x===b));tplDraw(t)});
  const k=$('#tpk');if(k)k.onchange=()=>{tplTk=+k.value;tplDraw(t)};
  $('#tpm').onchange=e=>{tplMark=e.target.checked;tplDraw(t)};
  $('#tst').onclick=async e=>{const b=e.currentTarget;b.disabled=true;
    try{const r=await api('/templates/'+t.id+'/test',{method:'POST',body:{subject:$('#ts').value,body:$('#tb').value,ticket_id:tplTk}});toast('Test email sent to '+r.sent_to)}catch(er){fail(er)}finally{b.disabled=false}};
  tplDraw(t)}
function settings(){const tab=S.stab,adm=ADMIN(),dis=adm?'':'disabled';let body='';
  if(tab==='members')body=`<div class="top"><div><h2>Members &amp; roles</h2><p class="sub">Control who can manage, assign and resolve requests. Add people from their MESH account and give them a role, so "Me" and their permissions work.</p></div>${adm?'<button class="btn p" id="inv">+ Add member</button>':''}</div><div id="invf"></div>
   <div style="margin-top:16px;max-height:420px;overflow:auto">${SET.members.length?SET.members.map(m=>`<div class="mem${SET.can_view_as&&!VA?' va4':''}"><div><b style="font-weight:500">${esc(m.name)}${ME()&&ME().id===m.id?' (you)':''}</b><small>${esc(m.email||'No email')} · ${m.user_id?'Linked to MESH account':'Not linked to a MESH account'}</small></div><select data-m="${m.id}" aria-label="Role for ${esc(m.name)}" ${dis}><option value="admin" ${m.role==='admin'?'selected':''}>Admin</option><option value="member" ${m.role==='member'?'selected':''}>Member</option></select><button class="btn" data-act="${m.id}" ${dis} style="color:var(--${m.is_active?'grn':'mut'})">${m.is_active?'Active':'Inactive'}</button>${SET.can_view_as&&!VA?(m.is_active?`<button type="button" class="valink" data-vam="${m.id}" aria-label="View the page as ${esc(m.name)}">${EYE}View as</button>`:'<span></span>'):''}</div>`).join(''):'<p class="sub">No members yet. Add the SSM officers who handle requests.</p>'}</div>
   <div class="roles"><div><h2 style="color:var(--ac)">Admin</h2><p>Full module access</p><ul><li>Assign and reassign any ticket</li><li>Reporting, dashboards and configuration</li><li>Manage members and service policies</li></ul></div><div><h2>Member</h2><p>Focused service delivery</p><ul><li>View assigned tickets and tasks</li><li>Update ticket status and add comments</li><li>Record resolutions and communicate</li></ul></div></div>`;
  else if(tab==='tpor'){const hol=holDraft||(SET.holidays||[]).map(h=>({date:String(h.date).slice(0,10),name:h.name}));holDraft=hol;
   body=`<h2>TPOR policies</h2><p class="sub">Configure the service turnaround period and working calendar. Admin only.</p>
   <h3 style="margin:24px 0 8px">TPOR duration (working days)</h3><input type="number" id="tp" min="1" max="60" step="1" value="${SET.tpor_duration}" style="width:160px" aria-label="TPOR duration in working days" ${dis}><p class="note">A positive whole number. The received date counts as day 1 if it is a working day.</p>
   <h3 style="margin:24px 0 8px">Working days</h3><div class="days">${['Mon','Tue','Wed','Thu','Fri','Sat','Sun'].map((d,i)=>{const k=(i+1)%7,on=(SET.working_days||[]).includes(k);return `<button class="btn ${on?'soft':''}" data-d="${k}" aria-pressed="${on}" ${dis}>${on?'✓':'○'} ${d}</button>`}).join('')}</div>
   <h3 style="margin:24px 0 8px">Public holidays</h3><p class="sub" style="margin-top:0">Not counted as working days, even on a working weekday.</p><div id="hols">${hol.map((h,i)=>`<div class="hrow" style="margin-bottom:6px;flex-wrap:nowrap"><input type="date" data-hd="${i}" value="${esc(h.date)}" style="width:170px" ${dis}><input type="text" data-hn="${i}" value="${esc(h.name)}" placeholder="Holiday name" ${dis}>${adm?`<button class="btn" data-hx="${i}" aria-label="Remove">×</button>`:''}</div>`).join('')||'<p class="sub">No public holidays added.</p>'}</div>${adm?'<button class="btn" id="hadd" style="margin-top:6px">+ Add holiday</button>':''}
   ${adm?'<div style="margin-top:24px"><button class="btn p" id="tsave">Save settings</button></div><p class="note">Changes apply to tickets received from now on. Existing tickets keep the deadline they were given.</p>':'<p class="id" style="margin:24px 0 0;font-size:13px">Only administrators can change these settings.</p>'}`}
  else{const wa=SET.whatsapp||{};const waState=!wa.enabled?['Off','mut','No WhatsApp messages are sent.']:!wa.live?['Test mode','amb','This is not the live server, so each WhatsApp is written to the log instead of sent. The ticket history shows "WhatsApp test mode".']:!wa.configured?['Not set up','red','MNS is not set up on this server: MESH DevOps needs to add the ONS settings (SSM_ONS_* or TPAWSE_ONS_*) to its .env.']:['Sending','grn','WhatsApp messages go out through MNS.'];
   body=`<h2>Templates</h2><p class="sub">Messages sent automatically for each ticket event, by email and by WhatsApp. Every message appears in the ticket's activity history. Switching an event off stops both. Active members also get a "New SSM request" email, and a WhatsApp on the mobile number of their linked MESH account, for each new ticket.</p>
   <div class="tpl" style="margin-top:16px;display:grid;grid-template-columns:minmax(0,1fr) auto;gap:12px;align-items:center"><div><h3>WhatsApp through MNS</h3>Same events as the emails, using MESH's approved ONS message template. Sent to the contact number on the ticket (a Brunei mobile number).<small style="color:var(--${waState[1]})"><b>${waState[0]}</b> · ${esc(waState[2])}</small></div>${adm?`<button class="btn" id="waT" aria-pressed="${!!wa.enabled}" style="color:var(--${wa.enabled?'grn':'mut'})">${wa.enabled?'On':'Off'}</button>`:''}</div>
   <div style="margin-top:8px">${SET.templates.map((t,i)=>editTpl===i?tplEditor(t):`<div class="tpl"><div><h3>${esc(t.name)}</h3>${esc(t.subject)}<small>${t.is_active?'Automatic · To requester':'Off · Not sent'}</small></div>${adm?`<div class="hrow"><button class="btn" data-on="${i}" aria-pressed="${!!t.is_active}" style="color:var(--${t.is_active?'grn':'mut'})">${t.is_active?'On':'Off'}</button><button class="btn soft" data-e="${i}" style="min-width:64px;justify-content:center">Edit</button></div>`:''}</div>`).join('')}</div>`;}
  view.innerHTML=`<h1>Settings</h1><p class="sub">Manage your workspace, access and service standards.</p><div class="card ssm-set" style="margin-top:24px"><div class="stabs">${[['members','Members & Roles'],['tpor','TPOR Policies'],['templates','Templates']].map(([k,l])=>`<button class="btn ${tab===k?'on':''}" data-s="${k}">${l}</button>`).join('')}</div><div style="padding:8px 18px 22px">${body}</div></div>`;
  view.querySelectorAll('[data-s]').forEach(b=>b.onclick=()=>{S.stab=b.dataset.s;editTpl=-1;holDraft=null;settings()});
  const member=async(id,body,msg)=>{try{await api('/members/'+id,{method:'PATCH',body});await loadSettings();settings();toast(msg)}catch(e){fail(e);settings()}};
  view.querySelectorAll('[data-vam]').forEach(b=>b.onclick=()=>vaSet(SET.members.find(x=>String(x.id)===b.dataset.vam)));
  view.querySelectorAll('[data-m]').forEach(s=>s.onchange=()=>member(s.dataset.m,{role:s.value},'Role updated'));
  view.querySelectorAll('[data-act]').forEach(b=>b.onclick=()=>{const m=SET.members.find(x=>String(x.id)===b.dataset.act);member(m.id,{is_active:!m.is_active},m.name+(m.is_active?' deactivated':' activated'))});
  /* Add member: search MESH accounts (GET /accounts), pick one, give a role, add (POST /members with user_id) */
  const inv=$('#inv');if(inv)inv.onclick=()=>{let tmr=null,seq=0;
    $('#invf').innerHTML=`<div class="card" style="padding:14px;margin-top:14px"><label class="sub" for="ivq">Find a MESH account</label><div class="search" style="width:100%;margin-top:4px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><input type="text" id="ivq" placeholder="Search by name or email" autocomplete="off" aria-controls="ivres"></div><div id="ivres" class="ivres" aria-live="polite"></div><div id="ivpick"></div></div>`;
    const q=$('#ivq'),res=$('#ivres'),pickEl=$('#ivpick');q.focus();
    const choose=a=>{res.innerHTML='';q.value='';pickEl.innerHTML=`<div class="ivsel"><div><b>${esc(a.name)}</b><small>${esc(a.email||'No email on the account')}</small></div><label class="sub" for="ivr" style="margin:0">Role</label><select id="ivr"><option value="member">Member</option><option value="admin">Admin</option></select><button class="btn p" id="ivadd">Add member</button><button class="btn" id="ivx">Cancel</button></div>`;
      $('#ivx').onclick=()=>{pickEl.innerHTML='';q.focus()};
      $('#ivadd').onclick=async e=>{e.currentTarget.disabled=true;const role=$('#ivr').value;
        try{await api('/members',{method:'POST',body:{user_id:a.id,role}});await loadSettings();settings();toast(a.name+' added as '+(role==='admin'?'Admin':'Member'))}catch(er){fail(er);const b=$('#ivadd');if(b)b.disabled=false}}};
    q.oninput=()=>{clearTimeout(tmr);const v=q.value.trim();if(v.length<2){res.innerHTML=v?'<p class="note">Type at least 2 letters.</p>':'';return}
      tmr=setTimeout(async()=>{const my=++seq;
        try{const r=await api('/accounts?q='+encodeURIComponent(v));if(my!==seq)return;const list=r.accounts||[];
          res.innerHTML=list.length?list.map((a,i)=>`<button type="button" class="opt" data-ia="${i}" ${a.is_member?'disabled':''}><span><b style="font-weight:500">${esc(a.name)}</b><small>${esc(a.email||'No email')}${a.is_member?' · Already a member':''}</small></span></button>`).join(''):'<p class="note">No MESH account matches "'+esc(v)+'".</p>';
          res.querySelectorAll('[data-ia]').forEach(b=>b.onclick=()=>choose(list[+b.dataset.ia]))}catch(er){if(my===seq)res.innerHTML='<p class="note">'+esc(er.message)+'</p>'}},250)};
    q.onkeydown=e=>{if(e.key==='Enter'){e.preventDefault();const f=res.querySelector('[data-ia]:not([disabled])');if(f)f.click()}}};
  const keepHol=()=>{view.querySelectorAll('[data-hd]').forEach(i=>holDraft[+i.dataset.hd].date=i.value);view.querySelectorAll('[data-hn]').forEach(i=>holDraft[+i.dataset.hn].name=i.value)};
  const ha=$('#hadd');if(ha)ha.onclick=()=>{keepHol();holDraft.push({date:'',name:''});const tp=$('#tp').value,days=[...view.querySelectorAll('[data-d][aria-pressed=true]')].map(b=>+b.dataset.d);settings();$('#tp').value=tp;view.querySelectorAll('[data-d]').forEach(b=>{const on=days.includes(+b.dataset.d);b.classList.toggle('soft',on);b.setAttribute('aria-pressed',on);b.firstChild.textContent=(on?'✓':'○')+b.textContent.slice(1)})};
  view.querySelectorAll('[data-hx]').forEach(b=>b.onclick=()=>{keepHol();holDraft.splice(+b.dataset.hx,1);settings()});
  view.querySelectorAll('[data-d]').forEach(b=>b.onclick=()=>{b.classList.toggle('soft');const on=b.classList.contains('soft');b.setAttribute('aria-pressed',on);b.firstChild.textContent=(on?'✓':'○')+b.textContent.slice(1)});
  const ts=$('#tsave');if(ts)ts.onclick=async()=>{keepHol();const v=+$('#tp').value;if(!(v>=1&&Number.isInteger(v)))return toast('TPOR must be a positive whole number');const ds=[...view.querySelectorAll('[data-d][aria-pressed=true]')].map(b=>+b.dataset.d);if(!ds.length)return toast('Choose at least one working day');
    const hols=holDraft.filter(h=>h.date||h.name);if(hols.some(h=>!h.date||!h.name.trim()))return toast('Give every holiday a date and a name');
    try{SET=await api('/settings',{method:'PUT',body:{tpor_duration:v,working_days:ds,holidays:hols}});holDraft=null;await loadTickets();settings();toast('TPOR settings saved')}catch(e){fail(e)}};
  view.querySelectorAll('[data-e]').forEach(b=>b.onclick=()=>{editTpl=+b.dataset.e;settings()});
  const waT=$('#waT');if(waT)waT.onclick=async()=>{const on=!(SET.whatsapp||{}).enabled;try{SET=await api('/settings',{method:'PUT',body:{whatsapp_enabled:on}});settings();toast('WhatsApp messages '+(on?'switched on':'switched off'))}catch(e){fail(e)}};
  view.querySelectorAll('[data-on]').forEach(b=>b.onclick=async()=>{const t=SET.templates[+b.dataset.on];try{await api('/templates/'+t.id,{method:'PATCH',body:{is_active:!t.is_active}});await loadSettings();settings();toast(t.name+' email '+(t.is_active?'switched off':'switched on'))}catch(e){fail(e)}});
  if($('#tpe'))tplWire(SET.templates[editTpl]);
const tsv=$('#tsv');if(tsv){tsv.onclick=async()=>{const t=SET.templates[editTpl];try{await api('/templates/'+t.id,{method:'PATCH',body:{subject:$('#ts').value,body:$('#tb').value}});await loadSettings();editTpl=-1;settings();toast('Template saved')}catch(e){fail(e)}};$('#tcx').onclick=()=>{editTpl=-1;settings()}}}

/* ---------- OVERVIEW ---------- */
const OV={range:'this-month',type:'',officer:'',status:'',teamAll:false};
const RANGES=[['this-month','This month'],['last-30','Last 30 days'],['this-year','This year'],['all','All time']];
function rangeStart(r){const d=today();if(r==='this-month')return new Date(d.getFullYear(),d.getMonth(),1);if(r==='last-30'){d.setDate(d.getDate()-29);return d}if(r==='this-year')return new Date(d.getFullYear(),0,1);return null}
function lineChart(el,labels,series){const draw=()=>{const W=el.clientWidth,H=el.clientHeight;if(!W)return;const p={l:30,r:16,t:16,b:26};const mx=Math.ceil(Math.max(...series.flatMap(s=>s.v),4)/5)*5;
  const x=i=>p.l+(labels.length===1?0:i*(W-p.l-p.r)/(labels.length-1)),y=v=>p.t+(H-p.t-p.b)*(1-v/mx);let g='';
  for(let k=0;k<=4;k++){const v=mx*k/4;g+=`<line x1="${p.l}" x2="${W-p.r}" y1="${y(v)}" y2="${y(v)}" stroke="var(--line)"/>`+(W>420||k%2===0?`<text x="${p.l-8}" y="${y(v)+4}" text-anchor="end" font-size="11" fill="var(--mut)">${Math.round(v)}</text>`:'')}
  labels.forEach((l,i)=>{if(W<520&&labels.length>6&&i%2)return;g+=`<text x="${x(i)}" y="${H-6}" text-anchor="${i===0?'start':i===labels.length-1?'end':'middle'}" font-size="11" fill="var(--mut)">${esc(l)}</text>`});
  series.forEach((s,si)=>{g+=`<polyline fill="none" stroke="${s.c}" stroke-width="2" points="${s.v.map((v,i)=>x(i)+','+y(v)).join(' ')}"/>`+s.v.map((v,i)=>`<circle cx="${x(i)}" cy="${y(v)}" r="3.5" fill="${s.hollow?'var(--panel)':s.c}" stroke="${s.c}" stroke-width="1.5"/>`+(v?`<text x="${x(i)+(i===s.v.length-1?-4:0)}" y="${y(v)+(si&&y(v)+15<H-p.b-4?15:-8)}" text-anchor="${i===s.v.length-1?'end':'middle'}" font-size="11" fill="${s.c}">${v}</text>`:'')).join('')});
  el.innerHTML=`<svg width="${W}" height="${H}" viewBox="0 0 ${W} ${H}" role="img" aria-label="${esc(series.map(s=>s.n+': '+s.v.join(', ')).join('; '))}">${g}</svg>`};
  draw();new ResizeObserver(draw).observe(el.parentNode)}
/* ---------- WELCOME STRIP (above the tabs, on every tab; Overview only on phones) ----------
   Greets the person and says what needs them today, with shortcuts to filtered ticket lists.
   Counts use every ticket, not the Overview filters. Admins see the whole desk; officers see their own tickets.
   Always shown (no close button). Old "hidden" settings from the earlier close button are cleared once. */
let welReady=false;
try{Object.keys(localStorage).filter(k=>k.indexOf('ssm-welcome-hidden')===0).forEach(k=>localStorage.removeItem(k))}catch(e){}
function welcomeCounts(){const me=ME(),admin=ADMIN(),act=T.filter(t=>t.status!=='Resolved'),mine=me?act.filter(t=>t.officerId===me.id):[],pool=admin?act:mine;
  return {me,admin,mine:mine.length,over:pool.filter(t=>t.tp.tpor==='Overdue').length,due:pool.filter(t=>t.tp.tpor==='Due Today').length,un:admin?act.filter(t=>!t.officerId).length:0}}
function welcomeCard(){const {me,admin,mine,over,due,un}=welcomeCounts(),t0=today();
  const h=new Date().getHours(),hi=h<12?'Good morning':h<18?'Good afternoon':'Good evening';
  const name=String((VA&&VA.name)||CFG.userName||(me&&me.name)||'').split(/\s+(?:binti|bin|bte|bt)\s+/i)[0].trim();
  const n=(k,w)=>`<b>${k} ${w}</b>`,list=a=>a.length>1?a.slice(0,-1).join(', ')+' and '+a[a.length-1]:a[0];
  const todo=[over&&n(over,'overdue'),due&&n(due,'due today'),un&&n(un,'waiting to be assigned')].filter(Boolean);
  let say;
  if(admin)say=todo.length?`Today on the desk: ${list(todo)}.`:`All caught up. Nothing is overdue, due today or waiting to be assigned.`;
  else say=!mine?`You have no active tickets right now.`:`You have ${n(mine,'active ticket'+(mine===1?'':'s'))}${todo.length?`: ${list(todo)}.`:', all on track.'}`;
  if(admin&&mine)say+=` You have ${mine} yourself.`;
  const go=[me&&mine&&['mine','My tickets',mine],over&&['over','Overdue',over],due&&['due','Due today',due],un&&['un','Waiting to be assigned',un]].filter(Boolean);
  const day=['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'][t0.getDay()];
  return `<section class="wel" aria-label="Welcome"><div class="wtxt"><h2>${hi}${name?', '+esc(name):''}<small>${day}, ${fd(t0)} · ${admin?'Admin':'Service officer'}</small></h2><p class="wsay">${say}</p></div>
  ${go.length?`<div class="wgo" role="group" aria-label="Shortcuts">${go.map(([k,l,v])=>`<button type="button" class="wb${k==='over'?' hot':k==='due'?' due':''}" data-wgo="${k}">${l}<span>${v}</span></button>`).join('')}</div>`:''}</section>`}
function welcomeRender(){const host=$('#welHost');if(!host)return;host.innerHTML=welcomeCard();
  host.querySelectorAll('[data-wgo]').forEach(b=>b.onclick=()=>{const k=b.dataset.wgo;S.q='';S.fStatus='';S.fPrio='';S.fTpor='';S.officers=new Set(k==='un'?['Unassigned']:[]);S.qv=k==='un'?'open':k;if(route()==='tickets')tickets();else location.hash='tickets'});}
function overview(){const from=rangeStart(OV.range);const base=T.filter(t=>(!OV.type||t.type===OV.type)&&(!OV.officer||t.officer===OV.officer)&&(!OV.status||t.status===OV.status));
  const D=base.filter(t=>!from||t.recv>=from);
  const res=D.filter(t=>t.status==='Resolved'),cnt=s=>D.filter(t=>t.status===s).length;const within=res.filter(t=>t.tp.tpor==='Within TPOR').length;const avg=res.length?res.reduce((a,t)=>a+t.tp.days,0)/res.length:0;
  const act=D.filter(t=>t.status!=='Resolved');const high=act.filter(t=>t.priority==='High').length,urg=act.filter(t=>t.priority==='Urgent').length,over=act.filter(t=>t.tp.tpor==='Overdue').length;
  // Last four weeks, Monday to Sunday, ending with this week
  const t0=today();const mon=new Date(t0);mon.setDate(mon.getDate()-((mon.getDay()+6)%7));
  const weeks=[3,2,1,0].map(n=>{const A=new Date(mon);A.setDate(A.getDate()-7*n);const B=new Date(A);B.setDate(B.getDate()+6);B.setHours(23,59,59);return[A,B]});
  const wk=weeks.map(([A,B])=>[base.filter(t=>t.recv>=A&&t.recv<=B).length,base.filter(t=>t.res&&t.res>=A&&t.res<=B).length]);
  const year=t0.getFullYear(),months=MON.slice(0,t0.getMonth()+1);
  const mRecv=months.map((m,i)=>base.filter(t=>t.recv.getFullYear()===year&&t.recv.getMonth()===i).length),mRes=months.map((m,i)=>base.filter(t=>t.res&&t.res.getFullYear()===year&&t.res.getMonth()===i).length);
  // Requires attention list: the active High / Urgent / Overdue tickets themselves, overdue first, then urgent, then high
  const attnList=act.filter(t=>t.tp.tpor==='Overdue'||t.priority==='High'||t.priority==='Urgent').sort((a,b)=>(b.tp.tpor==='Overdue')-(a.tp.tpor==='Overdue')||PR[a.priority]-PR[b.priority]||a.tp.dl-b.tp.dl);
  // With very few tickets a trend line is flat and empty-looking: show a short note instead
  const yearTotal=mRecv.reduce((a,b)=>a+b,0),fewYear=yearTotal<3||mRecv.filter(Boolean).length<2,wkTotal=wk.reduce((a,w)=>a+w[0]+w[1],0);
  const types=Object.values(CAT.types).map(v=>v.label);
  const tc=types.map(k=>[k,D.filter(t=>t.type===k)]);const mxT=Math.max(1,...tc.map(x=>x[1].length));
  const chans=CAT.channels.map(c=>[c,D.filter(t=>t.channel===c).length]).filter(c=>c[1]);
  const ccol=['#6657a5','#9b8fd0','#b9b0de','#ddd8f0','#8aa0c8','#c4a7e0'];let acc=0;const R=60,C=2*Math.PI*R;
  const donut=`<svg width="170" height="170" viewBox="0 0 170 170" role="img" aria-label="Tickets by channel"><circle cx="85" cy="85" r="${R}" fill="none" stroke="var(--line)" stroke-width="30"/><g transform="rotate(-90 85 85)">${chans.map(([c,n],i)=>{const len=D.length?n/D.length*C:0;const s=`<circle cx="85" cy="85" r="${R}" fill="none" stroke="${ccol[i%ccol.length]}" stroke-width="30" stroke-dasharray="${len} ${C-len}" stroke-dashoffset="${-acc}"/>`;acc+=len;return s}).join('')}</g><text x="85" y="88" text-anchor="middle" font-size="24" font-weight="600" fill="var(--ink)">${D.length}</text><text x="85" y="106" text-anchor="middle" font-size="11" fill="var(--mut)">tickets</text></svg>`;
  // Team workload (Figma cards): officers with no active tickets fold behind "Show all" so the grid is not a wall of zeros
  const teamAll=OFFICERS().concat('Unassigned'),teamBusy=teamAll.filter(o=>act.some(t=>t.officer===o)),teamShown=OV.teamAll?teamAll:teamBusy,teamHidden=teamAll.length-teamBusy.length;
  const team=teamShown.map(o=>{const a=act.filter(t=>t.officer===o);return `<div class="card"><h3>${esc(offName(o))}</h3><span class="sub" style="font-size:12px">${o==='Unassigned'?'Awaiting assignment':(SET.members.find(m=>m.name===o)||{}).role==='admin'?'Admin':'Service officer'}</span><div style="margin-top:10px;display:flex;align-items:center"><span class="big">${a.length}</span><span class="sub" style="margin:0;font-size:12px">active tickets</span></div><div class="tri"><span>High<b>${a.filter(t=>t.priority==='High').length}</b></span><span>Urgent<b>${a.filter(t=>t.priority==='Urgent').length}</b></span><span>Overdue<b>${a.filter(t=>t.tp.tpor==='Overdue').length}</b></span></div></div>`}).join('');
  const offT=OFFICERS().filter(o=>D.some(t=>t.officer===o)).map(o=>{const r=res.filter(t=>t.officer===o);const av=r.length?(r.reduce((a,t)=>a+t.tp.days,0)/r.length).toFixed(1):'—';const w=r.length?(r.filter(t=>t.tp.tpor==='Within TPOR').length/r.length*100).toFixed(1)+'%':'—';return `<tr><td>${esc(offName(o))}</td><td class="r id">${r.length}</td><td class="r id">${av}</td><td class="r id">${w}</td></tr>`}).join('');
  const sel=(k,ph,arr)=>`<select data-ov="${k}" aria-label="${ph}">${ph?`<option value="">${ph}</option>`:''}${arr.map(a=>{const[v,l]=Array.isArray(a)?a:[a,a];return `<option value="${esc(v)}" ${OV[k]===v?'selected':''}>${esc(l)}</option>`}).join('')}</select>`;
  const rangeLabel=RANGES.find(r=>r[0]===OV.range)[1];
  view.innerHTML=`<div class="top"><div><h1>SSM Overview</h1><p class="sub">${rangeLabel} · ${D.length} ticket${D.length===1?'':'s'} · TPOR: ${SET.tpor_duration} working days · ${dayNames()} · As of ${fd(t0)}</p></div><button class="btn" id="ovx">↥ Copy report summary</button></div>
  <div class="ov-f">${sel('range','',RANGES)}${sel('type','All request types',types)}${sel('officer','All officers',OFFICERS().concat('Unassigned'))}${sel('status','All statuses',STATUSES)}${OV.type||OV.officer||OV.status?'<button class="btn" id="ovc">Clear</button>':''}</div>
  <div class="kpis kpi7" style="margin-top:0"><div class="card kpi"><small>Within TPOR</small>${res.length?`<b class="a">${(within/res.length*100).toFixed(1)}%</b><span>${within}/${res.length} within TPOR</span>`:'<b class="z">—</b><span>No resolved tickets yet</span>'}</div>${[['Total tickets',D.length],['Open',cnt('Open')],['In Progress',cnt('In Progress')],['Escalated',cnt('Escalated')],['Resolved',res.length]].map(([l,v])=>`<div class="card kpi"><small>${l}</small><b${v?'':' class="z"'}>${v}</b></div>`).join('')}<div class="card kpi"><small>Avg. turnaround</small>${res.length?`<b>${avg.toFixed(1)} days</b>`:'<b class="z">—</b><span>No resolved tickets yet</span>'}</div></div>
  <div class="card attn"><h3>Requires attention</h3>${[['prio','High','p-High',high,'high-priority'],['prio','Urgent','p-Urgent',urg,'urgent'],['tpor','Overdue','t-late',over,'overdue']].map(([k,v,c,n,w])=>`<button type="button" class="go" data-attn="${k}" data-val="${v}" aria-label="Show the ${n} ${w} active ticket${n===1?'':'s'} in All Tickets"><span class="cnt ${c}">${n}</span>${v}<span class="arr" aria-hidden="true">→</span></button>`).join('')}<a class="btn" href="#tickets" style="margin-left:auto">View all tickets →</a>
  ${attnList.length?`<div class="alist">${attnList.slice(0,5).map(t=>`<button type="button" class="arow" data-ot="${esc(t.id)}"><span class="id">${esc(t.id)}</span><span class="aw"><b>${esc(t.name)}</b><small>${esc(t.type)} · ${esc(t.officerId?offName(t.officer):'Not assigned')} · ${esc(t.tp.daysTxt)}</small></span><span class="ar">${t.tp.tpor==='Overdue'?pill('t-late','Overdue'):''}${t.priority==='High'||t.priority==='Urgent'?pill('p-'+t.priority,t.priority):''}</span></button>`).join('')}${attnList.length>5?`<p class="sub" style="margin:6px 0 0;font-size:12.5px">and ${attnList.length-5} more · View all tickets</p>`:''}</div>`:`<p class="aok">✓ Nothing needs attention${act.length?`: ${act.length} active ticket${act.length===1?' is':'s are'} on track`:''}.</p>`}</div>
  <div class="card chart"><div class="top"><div><h3>Monthly ticket trends</h3><p class="sub" style="font-size:12px;margin-top:2px">${year} · Jan–${MON[t0.getMonth()]} · received and resolved per month</p></div><div class="leg"><span><i style="background:var(--ac)"></i>Received</span><span><i style="background:var(--grn)"></i>Resolved</span></div></div>${fewYear?`<div class="cempty"><b>${yearTotal} ticket${yearTotal===1?'':'s'} received this year so far</b><span>The trend appears once there are tickets across a few months.</span></div>`:'<div class="fig" style="min-height:200px"><div id="ch1" style="position:absolute;inset:0"></div></div>'}</div>
  <div class="two"><div class="card chart"><div class="top"><h3>Received vs resolved</h3><div class="leg"><span><i style="background:var(--ac)"></i>Received</span><span><i style="background:var(--grn)"></i>Resolved</span></div></div>${wkTotal?'<div class="fig" style="min-height:200px"><div id="ch2" style="position:absolute;inset:0"></div></div>':'<div class="cempty"><b>No tickets in the last four weeks</b></div>'}<p class="note">Last four weeks, Monday to Sunday</p></div>
  <div class="card chart"><h3 style="margin-bottom:10px">Tickets by request type</h3>${tc.map(([k,v])=>`<div class="bar"><span>${esc(k)}</span><div><i style="width:${v.length/mxT*100}%"></i></div><b>${v.length}</b></div>`).join('')}</div></div>
  <div class="top" style="margin:28px 0 0;align-items:center"><h2 style="margin:0">Team workload</h2>${OFFICERS().length&&teamHidden?`<button type="button" class="btn" id="teamT">${OV.teamAll?'Show officers with active tickets only':'Show all '+teamAll.length+' (incl. '+teamHidden+' with no active tickets)'}</button>`:''}</div>${OFFICERS().length?'':'<p class="sub">No officers yet. Add them in Settings → Members &amp; Roles.</p>'}${OFFICERS().length&&!teamShown.length?'<p class="sub">No active tickets for anyone right now.</p>':''}<div class="team">${team}</div>
  <h2>Detailed reporting</h2><div class="card chart" style="margin-top:12px"><h3>Request type and status</h3><p class="sub" style="font-size:12px">${D.length} tickets · ${rangeLabel.toLowerCase()}</p><div class="scroll"><table><thead><tr><th>Request type</th><th class="r">Total</th>${STATUSES.map(s=>`<th class="r">${s}</th>`).join('')}</tr></thead><tbody>${tc.map(([k,v])=>`<tr><td>${esc(k)}</td><td class="r"><b>${v.length}</b></td>${STATUSES.map(s=>`<td class="r">${v.filter(t=>t.status===s).length}</td>`).join('')}</tr>`).join('')}<tr><td><b>Total</b></td><td class="r"><b>${D.length}</b></td>${STATUSES.map(s=>`<td class="r"><b>${cnt(s)}</b></td>`).join('')}</tr></tbody></table></div></div>
  <div class="two"><div class="card chart"><h3 style="margin-bottom:12px">Tickets by communication channel</h3><div class="donut">${donut}<div>${chans.map(([c,n],i)=>`<div class="leg" style="margin:10px 0"><span style="color:var(--ink);min-width:80px"><i style="background:${ccol[i%ccol.length]}"></i>${esc(c)}</span><span>${n} · ${D.length?Math.round(n/D.length*100):0}%</span></div>`).join('')||'<p class="sub">No tickets in this selection</p>'}</div></div></div>
  <div class="card chart"><h3 style="margin-bottom:12px">Officer turnaround and TPOR</h3><div class="scroll"><table><thead><tr><th>Officer</th><th class="r">Resolved</th><th class="r">Avg days (wd)</th><th class="r">Within TPOR</th></tr></thead><tbody>${offT||'<tr><td colspan="4" class="sub">No officers in this selection</td></tr>'}</tbody></table></div></div></div>`;
  view.querySelectorAll('[data-ot]').forEach(b=>b.onclick=()=>{const id=b.dataset.ot;location.hash='tickets';setTimeout(()=>openTicket(id),60)});
  const tt=$('#teamT');if(tt)tt.onclick=()=>{OV.teamAll=!OV.teamAll;overview()};
  if($('#ch1'))lineChart($('#ch1'),months,[{n:'Received',c:'var(--ac)',v:mRecv},{n:'Resolved',c:'var(--grn)',v:mRes}]);
  if($('#ch2'))lineChart($('#ch2'),weeks.map(([A,B])=>`${A.getDate()}–${sd(B)}`),[{n:'Received',c:'var(--ac)',v:wk.map(w=>w[0]),hollow:1},{n:'Resolved',c:'var(--grn)',v:wk.map(w=>w[1]),hollow:1}]);
  view.querySelectorAll('[data-ov]').forEach(s=>s.onchange=()=>{OV[s.dataset.ov]=s.value;overview()});
  // Requires attention: open All Tickets filtered to the same active tickets (officer and status filters carry over)
  view.querySelectorAll('[data-attn]').forEach(b=>b.onclick=()=>{S.q='';S.fPrio='';S.fTpor='';S.fStatus=OV.status==='Resolved'?'':OV.status;S.showRes=false;S.group='';
    S.officers=OV.officer?new Set([OV.officer]):new Set();if(b.dataset.attn==='prio')S.fPrio=b.dataset.val;else S.fTpor=b.dataset.val;location.hash='#tickets'});const oc=$('#ovc');if(oc)oc.onclick=()=>{OV.type=OV.officer=OV.status='';overview()};
  $('#ovx').onclick=()=>{const txt=['SSM Overview · '+rangeLabel+' · As of '+fd(t0),`Total ${D.length} · Open ${cnt('Open')} · In Progress ${cnt('In Progress')} · Escalated ${cnt('Escalated')} · Resolved ${res.length}`,`Within TPOR ${within}/${res.length} · Avg turnaround ${avg.toFixed(1)} wd`,'',...tc.map(([k,v])=>k+': '+v.length)].join('\n');navigator.clipboard.writeText(txt).then(()=>toast('Report summary copied'),()=>toast('Copy was blocked by the browser'))}}

/* ---------- REPORT BUILDER ---------- */
/* Officers make their own charts from the tickets already loaded (T) and lay them out on A4 pages.
   Saved reports keep only their settings (SsmServiceDeskReportController, ssm_desk_reports), so numbers are always current.
   PDF: the browser's Save as PDF of the A4 pages (print styles below). Excel: the page sends its tables to /reports/excel. */
const RB={id:null,name:'',sub:'',by:'',orient:'portrait',per:'month',from:'',to:'',items:[],sel:null,seq:1,saved:[],dirty:false,ready:false,
  nf:{fStatus:'all',fType:'All',fOff:'All'}}; // nf: step 2 filters, copied into each new chart or table
const RB_SERIES=['#257de0','#f47230','#00b894','#f2a600','#ee7fac','#008a17','#6a4ce2','#ec4647'];
const RB_FIXED={status:{'Open':'#3730a3','In Progress':'#e0a526','Escalated':'#c2412d','Resolved':'#1f8a4c'},
  tpor:{'On Track':'#5fb585','Due Today':'#e0a526','Overdue':'#c2412d','Within TPOR':'#1f8a4c','Beyond TPOR':'#8e2a1c'},
  priority:{'Low':'#b9bfd3','Normal':'#7a80a6','High':'#e0a526','Urgent':'#c2412d'}};
const rbColor=(dim,key,i)=>(RB_FIXED[dim]&&RB_FIXED[dim][key])||RB_SERIES[i%RB_SERIES.length];
const RB_PERS=[['month','This month'],['last-month','Last month'],['3m','Last 3 months'],['year','This year'],['12m','Last 12 months'],['custom','Custom dates…']];
const RB_MEAS={count:['Number of tickets','Tickets'],within:['% resolved within TPOR','% within TPOR'],avg:['Average turnaround (working days)','Average turnaround']};
const RB_CT=[['bar','Bars'],['col','Columns'],['stack','Stacked bars'],['line','Line'],['donut','Donut'],['table','Table']];
const RB_ICON={bar:'<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="14" height="3" rx="1"/><rect x="3" y="10.5" width="18" height="3" rx="1"/><rect x="3" y="16" width="9" height="3" rx="1"/></svg>',
  col:'<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="9" width="4" height="11" rx="1"/><rect x="10" y="4" width="4" height="16" rx="1"/><rect x="16" y="12" width="4" height="8" rx="1"/></svg>',
  stack:'<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="9" height="3" rx="1"/><rect x="13" y="5" width="6" height="3" rx="1" opacity=".5"/><rect x="3" y="10.5" width="6" height="3" rx="1"/><rect x="10" y="10.5" width="11" height="3" rx="1" opacity=".5"/><rect x="3" y="16" width="11" height="3" rx="1"/><rect x="15" y="16" width="3" height="3" rx="1" opacity=".5"/></svg>',
  line:'<svg viewBox="0 0 24 24" aria-hidden="true"><polyline points="3,17 9,11 14,14 21,6" fill="none" stroke="currentColor" stroke-width="2"/></svg>',
  donut:'<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="7" fill="none" stroke="currentColor" stroke-width="4" stroke-dasharray="28 16"/></svg>',
  table:'<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="1" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M3 10h18M3 14.5h18M10 5v14" stroke="currentColor" stroke-width="1.6"/></svg>'};
const rbChart=o=>Object.assign({kind:'chart',title:'',ctype:'bar',m:'count',by:'type',split:'none',fStatus:'all',fType:'All',fOff:'All',sort:'desc',top:'all',values:true},o||{});
const RB_STARTER=()=>[{kind:'figs'},rbChart({by:'type'}),rbChart({ctype:'stack',by:'officer',split:'status'}),rbChart({ctype:'line',by:'time',split:'channel'})];

function rbRange(){const t=today();let a,b=t;
  if(RB.per==='last-month'){a=new Date(t.getFullYear(),t.getMonth()-1,1);b=new Date(t.getFullYear(),t.getMonth(),0)}
  else if(RB.per==='3m')a=new Date(t.getFullYear(),t.getMonth()-2,1);
  else if(RB.per==='year')a=new Date(t.getFullYear(),0,1);
  else if(RB.per==='12m')a=new Date(t.getFullYear(),t.getMonth()-11,1);
  else if(RB.per==='custom'){a=ymd(RB.from)||new Date(t.getFullYear(),t.getMonth(),1);b=ymd(RB.to)||t;if(a>b){const x=a;a=b;b=x}}
  else a=new Date(t.getFullYear(),t.getMonth(),1);
  const e=new Date(b);e.setHours(23,59,59,999);return{a,b,e}}
const rbPeriod=()=>{const r=rbRange();return(RB.per==='custom'?'':RB_PERS.find(p=>p[0]===RB.per)[1]+': ')+fd(r.a)+' – '+fd(r.b)};
const rbBase=()=>{const r=rbRange();return T.filter(t=>t.recv>=r.a&&t.recv<=r.e)};
function rbBuckets(){const r=rbRange();const days=(r.b-r.a)/864e5;
  if(days<=62){const out=[];for(let d=new Date(r.a);d<=r.b;d=new Date(d.getFullYear(),d.getMonth(),d.getDate()+7))out.push(sd(d));
    return{keys:out,of:t=>out[Math.min(out.length-1,Math.floor((t.recv-r.a)/(7*864e5)))],label:'Week received'}}
  const out=[];for(let d=new Date(r.a.getFullYear(),r.a.getMonth(),1);d<=r.b;d=new Date(d.getFullYear(),d.getMonth()+1,1))out.push(MON[d.getMonth()]+' '+d.getFullYear());
  return{keys:out,of:t=>MON[t.recv.getMonth()]+' '+t.recv.getFullYear(),label:'Month received'}}
const rbUniq=(B,f,first)=>{const s=new Set(first||[]);B.forEach(t=>s.add(f(t)));return[...s].filter(Boolean)};
function rbDims(){const B=rbBase(),tb=rbBuckets();return{
  type:['Request type',t=>t.type,rbUniq(B,t=>t.type).sort(),false],
  status:['Status',t=>t.status,STATUSES,true],
  officer:['Officer',t=>t.officer,rbUniq(B,t=>t.officer,OFFICERS()),false],
  channel:['Channel',t=>t.channel||'Not set',rbUniq(B,t=>t.channel||'Not set').sort(),false],
  priority:['Priority',t=>t.priority,['Low','Normal','High','Urgent'],true],
  tpor:['TPOR status',t=>t.tp.tpor,['On Track','Due Today','Overdue','Within TPOR','Beyond TPOR'],true],
  unit:['Requester unit',t=>t.unit||'Not set',rbUniq(B,t=>t.unit||'Not set').sort(),false],
  time:[tb.label,tb.of,tb.keys,true]}}
const rbMeasure=(arr,m)=>{if(m==='count')return arr.length;const r=arr.filter(t=>t.status==='Resolved');if(!r.length)return null;
  if(m==='within')return Math.round(r.filter(t=>t.tp.tpor==='Within TPOR').length/r.length*1000)/10;
  return Math.round(r.reduce((a,t)=>a+(+t.tp.days||0),0)/r.length*10)/10};
const rbFmt=(v,m)=>v===null||v===undefined?'—':m==='within'?v+'%':m==='avg'?Number(v).toFixed(1)+' d':String(v);
const rbN=rows=>rows.filter(t=>t.status==='Resolved').length;
const rbVal=(x,c)=>rbFmt(x.v,c.m)+(c.m==='count'||x.v===null?'':' ('+rbN(x.rows)+')');
const rbFiltered=(c,B)=>(B||rbBase()).filter(t=>(c.fStatus==='all'||(c.fStatus==='active'?t.status!=='Resolved':t.status==='Resolved'))&&(c.fType==='All'||t.type===c.fType)&&(c.fOff==='All'||t.officer===c.fOff));
const rbCanSplit=c=>c.m==='count'&&c.ctype!=='donut';
function rbGroups(c,F,D){const d=D[c.by];
  let g=d[2].map(k=>({label:k,rows:F.filter(t=>d[1](t)===k)})).filter(x=>x.rows.length||(d[3]&&c.m==='count'&&c.by!=='tpor'));
  g.forEach(x=>{x.v=rbMeasure(x.rows,c.m)});
  if(!(d[3]||c.ctype==='line')&&c.sort!=='az')g.sort((a,b)=>((b.v===null?-1:b.v)-(a.v===null?-1:a.v))*(c.sort==='asc'?-1:1));
  if(c.top==='5'&&g.length>5){if(c.m==='count'){const rest=g.slice(5).reduce((a,x)=>a.concat(x.rows),[]);g=g.slice(0,5).concat([{label:'Other',rows:rest,v:rest.length}])}else g=g.slice(0,5)}
  return g}
function rbSeries(c,F,D){if(!rbCanSplit(c)||c.split==='none'||!D[c.split])return null;const d=D[c.split];
  return d[2].map((k,i)=>({key:k,color:rbColor(c.split,k,i),fn:t=>d[1](t)===k})).filter(s=>F.some(s.fn))}
const rbAuto=(c,D)=>(c.m==='count'?'Tickets':RB_MEAS[c.m][1])+' by '+D[c.by][0].toLowerCase()+(rbCanSplit(c)&&c.split!=='none'&&D[c.split]?' and '+D[c.split][0].toLowerCase():'');
// Every item's heading can be typed over on the page; an empty or unchanged one falls back to the automatic name
const rbHeadAuto=(c,D)=>c.kind==='chart'?rbAuto(c,D||rbDims()):c.kind==='figs'?'Key figures':'Notes';
const rbHeadText=(c,D)=>c.title||rbHeadAuto(c,D);
// Plain-text typing where the browser offers it (no pasted formatting); otherwise paste is made plain in rbPasteText
const RB_CE=(()=>{try{const d=document.createElement('div');d.contentEditable='plaintext-only';return d.contentEditable==='plaintext-only'?'plaintext-only':'true'}catch(e){return'true'}})();
const rbScope=c=>[c.fStatus==='all'?'All statuses':c.fStatus==='active'?'Active only':'Resolved only',c.fType==='All'?'all types':c.fType,c.fOff==='All'?'all officers':c.fOff].join(' · ')+(c.m==='count'?'':' · (n) = resolved tickets behind each figure');
const rbLegend=ser=>ser?`<div class="rb-legend">${ser.map(s=>`<span><i style="background:${s.color}"></i>${esc(s.key)}</span>`).join('')}</div>`:'';
function rbBar(c,g,ser){const max=Math.max(1,...g.map(x=>ser?x.rows.length:(x.v||0)));
  return rbLegend(ser)+g.map(x=>{const inner=ser?ser.map(s=>{const n=x.rows.filter(s.fn).length;return n?`<span title="${esc(x.label)} · ${esc(s.key)}: ${n}" style="width:${n/max*100}%;background:${s.color}"></span>`:''}).join('')
    :`<span title="${esc(x.label)}: ${esc(rbVal(x,c))}" style="width:${(x.v||0)/max*100}%;background:#3730a3"></span>`;
    return`<div class="rb-hb"><span class="rb-hl" title="${esc(x.label)}">${esc(x.label)}</span><span class="rb-ht">${inner}</span><b>${c.values?esc(ser?x.rows.length:rbVal(x,c)):''}</b></div>`}).join('')}
function rbCol(c,g,ser){const max=Math.max(1,...g.map(x=>ser?x.rows.length:(x.v||0)));
  return rbLegend(ser)+`<div class="rb-cols">${g.map(x=>{const inner=ser?ser.slice().reverse().map(s=>{const n=x.rows.filter(s.fn).length;return n?`<span title="${esc(x.label)} · ${esc(s.key)}: ${n}" style="height:${n/max*100}%;background:${s.color}"></span>`:''}).join('')
    :`<span title="${esc(x.label)}: ${esc(rbVal(x,c))}" style="height:${(x.v||0)/max*100}%;background:#3730a3"></span>`;
    return`<div class="rb-col"><b>${c.values?esc(ser?x.rows.length:rbVal(x,c)):''}</b><span class="rb-cb">${inner}</span><span class="rb-cl" title="${esc(x.label)}">${esc(x.label)}</span></div>`}).join('')}</div>`}
function rbLine(c,g,ser,D){const W=540,H=190,L=38,R=12,Tp=12,Bt=26;
  const lines=ser?ser.map(s=>({key:s.key,color:s.color,pts:g.map(x=>x.rows.filter(s.fn).length)})):[{key:RB_MEAS[c.m][1],color:'#3730a3',pts:g.map(x=>x.v)}];
  const max=Math.max(1,...lines.map(l=>Math.max(0,...l.pts.filter(v=>v!==null))));
  const xs=i=>L+(g.length<2?(W-L-R)/2:i*(W-L-R)/(g.length-1)),ys=v=>Tp+(H-Tp-Bt)*(1-v/max);
  const step=Math.ceil(g.length/8);
  const ticks=[0,max/2,max].map(v=>`<line x1="${L}" x2="${W-R}" y1="${ys(v)}" y2="${ys(v)}" stroke="#eef0f5"/><text x="${L-6}" y="${ys(v)+4}" text-anchor="end">${esc(rbFmt(Math.round(v*10)/10,ser?'count':c.m))}</text>`).join('');
  const xl=g.map((x,i)=>i%step&&i!==g.length-1?'':`<text x="${xs(i)}" y="${H-8}" text-anchor="${g.length>1&&i===0?'start':g.length>1&&i===g.length-1?'end':'middle'}">${esc(x.label)}</text>`).join('');
  const paths=lines.map(l=>{const p=l.pts.map((v,i)=>v===null?null:[xs(i),ys(v),v,g[i].label]).filter(Boolean);
    return`<polyline fill="none" stroke="${l.color}" stroke-width="2" stroke-linejoin="round" points="${p.map(q=>q[0]+','+q[1]).join(' ')}"/>`+
      p.map(q=>`<circle cx="${q[0]}" cy="${q[1]}" r="4" fill="${l.color}" stroke="#fff" stroke-width="2"><title>${esc(q[3])} · ${esc(l.key)}: ${esc(rbFmt(q[2],ser?'count':c.m))}</title></circle>`).join('')}).join('');
  return rbLegend(ser)+`<svg class="rb-lc" viewBox="0 0 ${W} ${H}" role="img" aria-label="${esc(c.title||rbAuto(c,D))}">${ticks}${xl}${paths}</svg>`}
function rbDonut(c,g){const sum=g.reduce((a,x)=>a+(x.v||0),0),tot=sum||1;let acc=0;
  const segs=g.map((x,i)=>{const a=acc;acc+=(x.v||0)/tot*100;return`${rbColor(c.by,x.label,i)} ${a}% ${Math.max(a,acc-.6)}%, #fff ${Math.max(a,acc-.6)}% ${acc}%`}).join(',');
  return`<div class="rb-donut"><div class="rb-ring" style="background:conic-gradient(${segs||'#eef0f5 0 100%'})"><span><b>${sum}</b><small>tickets</small></span></div><div class="rb-dl">${g.map((x,i)=>`<div><i style="background:${rbColor(c.by,x.label,i)}"></i><span>${esc(x.label)}</span><b>${x.v}</b><span class="rb-m">${Math.round((x.v||0)/tot*100)}%</span></div>`).join('')}</div></div>`}
function rbTableData(c,g,ser,D){const head=[D[c.by][0]].concat(ser?ser.map(s=>s.key).concat(['Total']):[RB_MEAS[c.m][1]].concat(c.m==='count'?[]:['Resolved tickets (n)']));
  const rows=g.map(x=>[x.label].concat(ser?ser.map(s=>x.rows.filter(s.fn).length).concat([x.rows.length]):[x.v===null?'':x.v].concat(c.m==='count'?[]:[rbN(x.rows)])));
  return{head,rows}}
function rbTable(c,g,ser,D){const cols=ser?ser.map(s=>s.key):[];const tmpl=`grid-template-columns:1.5fr ${cols.map(()=>'1fr').join(' ')} 1fr`;
  return`<div class="rb-tbl"><div class="rb-tr rb-th" style="${tmpl}"><span>${esc(D[c.by][0])}</span>${cols.map(k=>`<span>${esc(k)}</span>`).join('')}<span>${ser?'Total':esc(RB_MEAS[c.m][1])}</span></div>`+
    g.map(x=>`<div class="rb-tr" style="${tmpl}"><span>${esc(x.label)}</span>${ser?ser.map(s=>`<span>${x.rows.filter(s.fn).length}</span>`).join(''):''}<span><b>${esc(ser?x.rows.length:rbVal(x,c))}</b></span></div>`).join('')+'</div>'}
function rbChartHtml(c,B,D){const F=rbFiltered(c,B);if(!F.length)return'<p class="rb-m" style="font-size:12px;padding:16px 0;margin:0">No tickets match these filters in this period.</p>';
  const g=rbGroups(c,F,D),ser=rbSeries(c,F,D);
  if(c.ctype==='bar'||c.ctype==='stack')return rbBar(c,g,ser);if(c.ctype==='col')return rbCol(c,g,ser);
  if(c.ctype==='line')return rbLine(c,g,ser,D);if(c.ctype==='donut')return rbDonut(c,g);return rbTable(c,g,ser,D)}
function rbFigs(B){const res=B.filter(t=>t.status==='Resolved'),act=B.filter(t=>t.status!=='Resolved');
  return[['Tickets',B.length],['Within TPOR',rbFmt(rbMeasure(B,'within'),'within')],['Avg. turnaround',rbFmt(rbMeasure(B,'avg'),'avg')],['Overdue now',act.filter(t=>t.tp.tpor==='Overdue').length],['Resolved',res.length],['Still open',act.length]]}
function rbItem(it,i,B,D){const ctl=(dup)=>`<span class="rb-ictl"><button type="button" data-mv="${i}" data-d="-1" aria-label="Move up">↑</button><button type="button" data-mv="${i}" data-d="1" aria-label="Move down">↓</button>${dup?`<button type="button" data-dup="${i}" aria-label="Duplicate">⧉</button>`:''}<button type="button" data-rm="${i}" aria-label="Remove" class="rb-x">×</button></span>`;
  const on=it.id===RB.sel?' on':'';
  if(it.kind==='break')return`<div class="rb-item rb-pbreak${on}" data-pick="${it.id}"><span>Page break</span>${ctl(false)}</div>`;
  const tl=`<b data-ed="title" data-ph="${esc(rbHeadAuto(it,D))}" contenteditable="${RB_CE}" spellcheck="true">${esc(rbHeadText(it,D))}</b>`;
  const head=`<span class="rb-itl">${tl}${it.kind==='chart'?`<small>${esc(rbScope(it))}</small>`:''}</span>`;
  // Under every chart, table and key figures: the officer's own analysis, typed on the page (the hint is not printed)
  const note=it.kind==='text'?'':`<p class="rb-note" data-ed="note" data-ph="Click to write your analysis (this hint is not printed)" contenteditable="${RB_CE}" spellcheck="true">${esc(it.note||'')}</p>`;
  const body=it.kind==='chart'?rbChartHtml(it,B,D):it.kind==='figs'?`<div class="rb-figs">${rbFigs(B).slice(0,4).map(f=>`<div><small>${f[0]}</small><b>${esc(f[1])}</b></div>`).join('')}</div><small class="rb-m">${rbFigs(B)[4][1]} resolved, ${rbFigs(B)[5][1]} still open</small>`
    :`<p class="rb-text" data-ed="text" data-ph="Click here and type your notes." contenteditable="${RB_CE}" spellcheck="true">${esc(it.text||'')}</p>`;
  return`<div class="rb-item${on}" data-pick="${it.id}"><div class="rb-ihead">${head}${ctl(true)}</div>${body}${note}</div>`}

const rbBy=()=>RB.by.trim()||CFG.userName||(ME()&&ME().name)||'';
const rbHeadFirst=()=>{const n=new Date();return`<div class="rb-phead"><div class="rb-plogo">${window.SSM_LOGO?`<img src="${esc(window.SSM_LOGO)}" alt="" onerror="this.remove()">`:''}<div style="min-width:0"><small>MINISTRY OF EDUCATION · TIKET ADUAN SSM · SSM HELPDESK</small><div class="rb-ptitle" data-ed="name" data-ph="Untitled report" contenteditable="${RB_CE}" spellcheck="true">${esc(RB.name||'Untitled report')}</div>${RB.sub.trim()?`<div class="rb-psub">${esc(RB.sub.trim())}</div>`:''}<span>${esc(rbPeriod())} · Prepared by ${esc(rbBy())} · ${esc(fd(n))}, ${esc(hm(n))}</span></div></div></div>`};
const rbHeadNext=()=>`<div class="rb-phead rb-small"><span class="rb-ptitle">${esc(RB.name||'Untitled report')}</span><span>${esc(rbPeriod())}</span></div>`;
const rbFoot=(n,of)=>`<div class="rb-pfoot"><span>Tiket Aduan SSM · SSM Helpdesk · Ministry of Education</span><span>Page ${n} of ${of}</span></div>`;
function rbPages(){const B=rbBase(),D=rbDims();const m=$('#rbMeasure');m.style.width=(RB.orient==='landscape'?797:540)+'px';const blocks=RB.items.map((it,i)=>rbItem(it,i,B,D));
  m.innerHTML=rbHeadFirst()+rbHeadNext()+rbFoot(1,1)+blocks.join('');const kids=[...m.children];
  const room=(RB.orient==='landscape'?620:877)-72-kids[2].offsetHeight-14;const pages=[[]];let used=kids[0].offsetHeight;
  RB.items.forEach((it,i)=>{const h=kids[3+i].offsetHeight;const page=pages[pages.length-1];
    if(it.kind!=='break'&&page.some(x=>x.kind!=='break')&&used+14+h>room){pages.push([]);used=kids[1].offsetHeight}
    pages[pages.length-1].push({kind:it.kind,html:blocks[i]});used+=14+h;
    if(it.kind==='break'&&i<RB.items.length-1){pages.push([]);used=kids[1].offsetHeight}});
  m.innerHTML='';
  const land=RB.orient==='landscape';$('#rbPages').classList.toggle('land',land);
  $('#rbPages').innerHTML=pages.map((p,n)=>`<div class="rb-a4${land?' land':''}">${n?rbHeadNext():rbHeadFirst()}<div class="rb-pitems">${p.length?p.map(x=>x.html).join(''):(RB.items.length?'':'<p class="rb-m" style="text-align:center;padding:80px 0">Nothing on this page yet. Add a chart, table or key figures in step 3.</p>')}</div>${rbFoot(n+1,pages.length)}</div>`).join('');
  const n=RB.items.filter(x=>x.kind!=='break').length;$('#rbCount').textContent=`A4 · ${land?'Landscape':'Portrait'} · ${n} item${n===1?'':'s'} · ${pages.length} page${pages.length===1?'':'s'} · ${B.length} ticket${B.length===1?'':'s'} in the period`}

const rbOpt=(list,v)=>list.map(o=>`<option value="${esc(o[0])}"${o[0]===v?' selected':''}>${esc(o[1])}</option>`).join('');
const rbSeg=(key,list,v)=>`<div class="rb-pills">${list.map(o=>`<button type="button" class="rb-pill" data-f="${key}" data-val="${esc(o[0])}" aria-pressed="${o[0]===v}">${esc(o[1])}</button>`).join('')}</div>`;
function rbEditor(){const c=RB.items.find(x=>x.id===RB.sel);const B=rbBase(),D=rbDims();
  if(!c)return'<h3><span class="rb-num">4</span>Change an item</h3><p class="rb-m">Add something in step 3, or click an item on the page.</p>';
  const tIn=`<label class="rb-lbl" for="rbTitle">Title</label><input type="text" id="rbTitle" maxlength="150" value="${esc(c.title||'')}" placeholder="${esc(rbHeadAuto(c,D))}">`;
  if(c.kind==='figs')return`<h3><span class="rb-num">4</span>Key figures</h3>${tIn}<p class="rb-m">Tickets, % within TPOR, average turnaround and overdue tickets for the report period.</p>`;
  if(c.kind==='break')return'<h3><span class="rb-num">4</span>Page break</h3><p class="rb-m">Everything after this starts on a new page. Pages also break by themselves when one is full.</p>';
  if(c.kind==='text')return`<h3><span class="rb-num">4</span>Text</h3>${tIn}<label class="rb-lbl" for="rbText">Notes</label><textarea id="rbText" rows="6" maxlength="4000">${esc(c.text||'')}</textarea>`;
  const byOpts=Object.keys(D).filter(k=>c.ctype!=='line'||D[k][3]).map(k=>[k,D[k][0]]);
  const splitOpts=[['none','Nothing']].concat(Object.keys(D).filter(k=>k!==c.by&&k!=='time').map(k=>[k,D[k][0]]));
  return`<h3><span class="rb-num">4</span>${c.ctype==='table'?'Table':'Chart'}</h3>
<label class="rb-lbl" for="rbTitle">Title</label><input type="text" id="rbTitle" maxlength="150" value="${esc(c.title)}" placeholder="${esc(rbAuto(c,D))}">
<span class="rb-lbl">Chart type</span><div class="rb-ctypes">${RB_CT.map(o=>`<button type="button" class="rb-kind" data-f="ctype" data-val="${o[0]}" aria-pressed="${o[0]===c.ctype}">${RB_ICON[o[0]]}<span>${o[1]}</span></button>`).join('')}</div>
<label class="rb-lbl" for="rbM">What to measure</label><select id="rbM" data-f="m">${rbOpt(Object.keys(RB_MEAS).filter(k=>c.ctype!=='donut'||k==='count').map(k=>[k,RB_MEAS[k][0]]),c.m)}</select>
<label class="rb-lbl" for="rbBy">${c.ctype==='line'?'Along the bottom':'Show by'}</label><select id="rbBy" data-f="by">${rbOpt(byOpts,c.by)}</select>
${rbCanSplit(c)?`<label class="rb-lbl" for="rbSp">Split each ${c.ctype==='line'?'line':'bar'} by</label><select id="rbSp" data-f="split">${rbOpt(splitOpts,c.split)}</select>`:`<p class="rb-m">Splitting works with Number of tickets${c.ctype==='donut'?', and not on a donut':''}.</p>`}
<details open><summary class="rb-lbl">Filters for this chart</summary><div class="rb-fbox">
<span class="rb-lbl">Status</span>${rbSeg('fStatus',[['all','All'],['active','Active'],['resolved','Resolved']],c.fStatus)}
<label class="rb-lbl" for="rbFT">Request type</label><select id="rbFT" data-f="fType">${rbOpt([['All','All types']].concat(rbUniq(T,t=>t.type).sort().map(t=>[t,t])),c.fType)}</select>
<label class="rb-lbl" for="rbFO">Officer</label><select id="rbFO" data-f="fOff">${rbOpt([['All','All officers']].concat(rbUniq(T,t=>t.officer,OFFICERS()).map(t=>[t,t])),c.fOff)}</select>
<p class="rb-m">These narrow the report period for this chart only.</p></div></details>
<details><summary class="rb-lbl">Display</summary><div class="rb-fbox">
<span class="rb-lbl">Order</span>${rbSeg('sort',[['desc','Largest first'],['asc','Smallest first'],['az','List order']],c.sort)}
<span class="rb-lbl">How many</span>${rbSeg('top',[['all','All'],['5','Top 5']],c.top)}
<label class="rb-check"><input type="checkbox" data-f="values"${c.values?' checked':''}> Show the numbers</label></div></details>
<p class="rb-m">${rbFiltered(c,B).length} of ${B.length} tickets in the report period are in this chart.</p>`}
const rbFix=c=>{const D=rbDims();if(!D[c.by])c.by='type';if(c.ctype==='line'&&!D[c.by][3])c.by='time';
  if(c.ctype==='donut'){c.m='count';c.split='none'}
  if(c.ctype==='stack'&&c.split==='none'){c.m='count';c.split=c.by==='status'?'priority':'status'}
  if(c.split===c.by||(c.split!=='none'&&!D[c.split]))c.split='none'};

function rbDraw(){if(!$('#rb'))return;
  $('#rbSaved').innerHTML=RB.saved.length?RB.saved.map(r=>`<button type="button" class="rb-pill" data-load="${r.id}" aria-pressed="${r.id===RB.id}">${esc(r.name)}</button>`).join(''):'<span class="rb-m">None yet. Your report is saved automatically as you work.</span>';
  $('#rbPer').value=RB.per;$('#rbCustom').hidden=RB.per!=='custom';$('#rbFrom').value=RB.from;$('#rbTo').value=RB.to;
  $('#rbDel').hidden=!RB.id;$('#rbOri').value=RB.orient;
  ['fStatus','fType','fOff'].forEach(k=>{const s=document.querySelector(`[data-nf="${k}"]`);if(s)s.value=RB.nf[k]});
  rbStatus();rbPages();$('#rbEditor').innerHTML=rbEditor()}
/* Saved automatically: about a second after the last change the report is saved under the officer's name (the first
   save creates it). Not while viewing as someone else, where nothing is saved. */
let rbSaveT=null,rbSaving=false,rbSaveErr=false;
function rbStatus(){const s=$('#rbDirty');if(!s)return;
  const [cls,txt]=VA?['off','Not saved while viewing as someone']:rbSaving||(RB.dirty&&!rbSaveErr)?['wait','Saving…']:rbSaveErr?['bad','Not saved. Will try again']:RB.id?['','Saved automatically']:['off','Saved once you make a change'];
  s.className='rb-status'+(cls?' '+cls:'');s.textContent=txt}
function rbDirty(){RB.dirty=true;clearTimeout(rbSaveT);if(!VA)rbSaveT=setTimeout(rbSave,1000);rbStatus()}
const rbChange=()=>{rbDraw();rbDirty()};
function rbLoad(def,id,name){const d=def||{};const p=d.period||{},pg=d.page||{};RB.id=id||null;RB.name=name||'Untitled report';RB.per=p.per||'month';RB.from=p.from||'';RB.to=p.to||'';
  RB.sub=pg.sub||'';RB.by=pg.by||'';RB.orient=pg.orient==='landscape'?'landscape':'portrait';rbSaveErr=false;clearTimeout(rbSaveT);
  RB.items=((d.items&&d.items.length)?d.items:RB_STARTER()).map(x=>Object.assign(x.kind==='chart'?rbChart():{},x,{id:RB.seq++}));RB.items.filter(x=>x.kind==='chart').forEach(rbFix);
  const fc=RB.items.find(x=>x.kind==='chart')||RB.items[0];RB.sel=fc?fc.id:null;RB.dirty=false;
  try{localStorage.setItem('ssm-rb-last',RB.id?String(RB.id):'')}catch(e){}
  const n=$('#rbName');if(n)n.value=RB.name;const s=$('#rbSub');if(s)s.value=RB.sub;const b=$('#rbBy2');if(b)b.value=RB.by}
const rbDef=()=>({period:{per:RB.per,from:RB.from||null,to:RB.to||null},page:{sub:RB.sub.trim()||null,by:RB.by.trim()||null,orient:RB.orient},items:RB.items.map(x=>{const o=Object.assign({},x);delete o.id;return o})});
async function rbSave(){clearTimeout(rbSaveT);if(VA||!RB.dirty)return;if(rbSaving){rbSaveT=setTimeout(rbSave,600);return}
  rbSaving=true;rbStatus();const body={name:(RB.name||'').trim()||'Untitled report',definition:rbDef()};const was=RB.id;
  try{const r=RB.id?await api('/reports/'+RB.id,{method:'PUT',body}):await api('/reports',{method:'POST',body});
    if(RB.id===was){RB.id=r.id;RB.dirty=false}rbSaveErr=false;RB.saved=[r].concat(RB.saved.filter(x=>x.id!==r.id));
    try{localStorage.setItem('ssm-rb-last',String(r.id))}catch(e){}
    if($('#rbSaved'))$('#rbSaved').innerHTML=RB.saved.map(x=>`<button type="button" class="rb-pill" data-load="${x.id}" aria-pressed="${x.id===RB.id}">${esc(x.name)}</button>`).join('');
    if($('#rbDel'))$('#rbDel').hidden=!RB.id}
  catch(e){if(!rbSaveErr)fail(e);rbSaveErr=true;rbSaveT=setTimeout(rbSave,15000)}
  finally{rbSaving=false;rbStatus()}}
function rbSheets(){const B=rbBase(),D=rbDims();const sheets=[];
  RB.items.forEach(it=>{if(it.kind==='break')return;
    const an=(it.note||'').trim()?[[],['Analysis',it.note.trim()]]:[];
    if(it.kind==='figs'){sheets.push({title:rbHeadText(it,D),rows:[['Figure','Value']].concat(rbFigs(B)).concat(an)});return}
    if(it.kind==='text'){sheets.push({title:rbHeadText(it,D),rows:[[it.text||'']]});return}
    const F=rbFiltered(it,B),g=rbGroups(it,F,D),ser=rbSeries(it,F,D),t=rbTableData(it,g,ser,D);
    sheets.push({title:it.title||rbAuto(it,D),rows:[[it.title||rbAuto(it,D)],[rbScope(it)],[]].concat([t.head]).concat(t.rows).concat(an)})});
  sheets.push({title:'Tickets',rows:[['Ticket','Received','Requester','Unit','Request type','Officer','Priority','Status','Channel','TPOR status','Working days','Resolved']].concat(
    B.map(t=>[t.id,fd(t.recv),t.name||'',t.unit||'',t.type||'',t.officer||'',t.priority||'',t.status||'',t.channel||'',t.tp.tpor||'',t.tp.days===null||t.tp.days===undefined?'':+t.tp.days,t.res?fd(t.res):'']))});
  return sheets}
async function rbExcel(btn){btn.disabled=true;
  try{const r=await fetch(CFG.api+'/reports/excel',{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','Accept':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN':CFG.csrf||''},
      body:JSON.stringify({name:RB.name||'Untitled report',period:rbPeriod()+(RB.sub.trim()?' · '+RB.sub.trim():''),sheets:rbSheets()})});
    if(!r.ok){let m='Could not make the Excel file ('+r.status+')';try{const j=await r.json();m=j.message||m}catch(e){}throw new Error(m)}
    const url=URL.createObjectURL(await r.blob());const a=document.createElement('a');a.href=url;a.download=((RB.name||'ssm-report').replace(/[^\w\- ]+/g,'').trim().replace(/\s+/g,'-')||'ssm-report')+'.xlsx';
    document.body.appendChild(a);a.click();a.remove();setTimeout(()=>URL.revokeObjectURL(url),4000)}catch(e){fail(e)}finally{btn.disabled=false}}
function rbLib(){if(window.html2canvas)return Promise.resolve();return new Promise((ok,no)=>{const s=document.createElement('script');s.src='https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js';s.onload=()=>ok();s.onerror=()=>no(new Error('Could not load the picture maker. Check the internet connection and try again.'));document.head.appendChild(s)})}
async function rbJpeg(btn){btn.disabled=true;const box=document.createElement('div');box.id='rbJpgBox';box.className='ssm'+(RB.orient==='landscape'?' land':'');
  try{await rbLib();box.innerHTML=$('#rbPages').innerHTML;box.querySelectorAll('[data-ed]').forEach(e=>{if(!e.textContent.trim())e.remove()});box.querySelectorAll('.rb-ictl,.rb-pbreak').forEach(e=>e.remove());box.querySelectorAll('.rb-item').forEach(e=>e.style.outline='0');document.body.appendChild(box);
    const pages=[...box.querySelectorAll('.rb-a4')];if(!pages.length)throw new Error('The report is empty.');
    const shots=[];for(const pg of pages)shots.push(await html2canvas(pg,{scale:2,backgroundColor:'#ffffff',useCORS:true,logging:false}));
    const gap=40,w=Math.max(...shots.map(c=>c.width)),h=shots.reduce((s,c)=>s+c.height,0)+gap*(shots.length-1);
    const out=document.createElement('canvas');out.width=w;out.height=h;const g=out.getContext('2d');g.fillStyle='#e9ebf2';g.fillRect(0,0,w,h);
    let y=0;for(const c of shots){g.drawImage(c,0,y);y+=c.height+gap}
    const blob=await new Promise(r=>out.toBlob(r,'image/jpeg',0.92));const url=URL.createObjectURL(blob);const a=document.createElement('a');a.href=url;
    a.download=((RB.name||'ssm-report').replace(/[^\w\- ]+/g,'').trim().replace(/\s+/g,'-')||'ssm-report')+'.jpg';document.body.appendChild(a);a.click();a.remove();setTimeout(()=>URL.revokeObjectURL(url),4000)}
  catch(e){fail(e)}finally{box.remove();btn.disabled=false}}
function rbPdf(){let p=document.getElementById('rbPrint');if(p)p.remove();
  p=document.createElement('div');p.id='rbPrint';p.className='ssm';p.innerHTML=$('#rbPages').innerHTML;document.body.appendChild(p);
  const ps=document.createElement('style');ps.textContent='@media print{@page{size:A4 '+(RB.orient==='landscape'?'landscape':'portrait')+';margin:0}}';document.head.appendChild(ps);
  document.body.classList.add('ssm-rb-printing');toast('In the print window, choose "Save as PDF" as the printer');
  const done=()=>{document.body.classList.remove('ssm-rb-printing');p.remove();ps.remove();removeEventListener('afterprint',done)};addEventListener('afterprint',done);setTimeout(()=>window.print(),50)}
async function reportBuilder(){
  const ICO={chart:RB_ICON.bar,table:RB_ICON.table,figs:'<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="8" height="7" rx="1.5"/><rect x="13" y="4" width="8" height="7" rx="1.5"/><rect x="3" y="13" width="8" height="7" rx="1.5"/><rect x="13" y="13" width="8" height="7" rx="1.5"/></svg>',
    text:'<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="2.2" rx="1"/><rect x="3" y="10" width="18" height="2.2" rx="1"/><rect x="3" y="15" width="11" height="2.2" rx="1"/></svg>',
    break:'<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="3" width="16" height="6" rx="1" opacity=".5"/><rect x="2" y="11" width="4" height="2" rx="1"/><rect x="8" y="11" width="4" height="2" rx="1"/><rect x="14" y="11" width="4" height="2" rx="1"/><rect x="20" y="11" width="2" height="2" rx="1"/><rect x="4" y="15" width="16" height="6" rx="1" opacity=".5"/></svg>'};
  view.innerHTML=`<div id="rb"><div class="top"><div><h1>Report Builder</h1><p class="sub">Make your own charts from SSM tickets, arrange them on A4 pages, then download them.</p></div></div>
<p class="rb-phone">The Report Builder needs a bigger screen. Open it on a computer to make or change reports.</p>
<div class="rb-wrap"><div class="rb-left">
<div class="card rb-step"><h3><span class="rb-num">1</span>Report details</h3>
<label class="rb-lbl" for="rbName">Report title</label><input type="text" id="rbName" maxlength="150">
<label class="rb-lbl" for="rbSub">Subtitle <span class="rb-opt">(optional)</span></label><input type="text" id="rbSub" maxlength="150">
<label class="rb-lbl" for="rbBy2">Prepared by</label><input type="text" id="rbBy2" maxlength="150" placeholder="${esc(CFG.userName||(ME()&&ME().name)||'')}">
<div class="rb-2col"><div><label class="rb-lbl" for="rbSize">Page size</label><select id="rbSize" disabled><option>A4</option></select></div>
<div><label class="rb-lbl" for="rbOri">Orientation</label><select id="rbOri">${rbOpt([['portrait','Portrait'],['landscape','Landscape']],RB.orient)}</select></div></div>
<span class="rb-lbl">My saved reports</span><div class="rb-pills" id="rbSaved"></div>
<div class="hrow"><button type="button" class="btn" id="rbNew">New report</button><button type="button" class="btn" id="rbDel" hidden>Delete this report</button></div></div>
<div class="card rb-step"><h3><span class="rb-num">2</span>Filter the data</h3>
<p class="rb-m" style="margin:0">Each chart or table keeps the filters chosen when it was added, so one report can compare request types, officers or statuses.</p>
<label class="rb-lbl" for="rbPer">Period</label><select id="rbPer">${rbOpt(RB_PERS,RB.per)}</select>
<div id="rbCustom" class="rb-dates" hidden><input type="date" id="rbFrom" aria-label="From"><span class="rb-m">to</span><input type="date" id="rbTo" aria-label="To"></div>
<div class="rb-2col"><div><label class="rb-lbl" for="rbNfS">Status</label><select id="rbNfS" data-nf="fStatus">${rbOpt([['all','All statuses'],['active','Active'],['resolved','Resolved']],RB.nf.fStatus)}</select></div>
<div><label class="rb-lbl" for="rbNfO">Officer</label><select id="rbNfO" data-nf="fOff">${rbOpt([['All','All officers']].concat(rbUniq(T,t=>t.officer,OFFICERS()).map(t=>[t,t])),RB.nf.fOff)}</select></div></div>
<label class="rb-lbl" for="rbNfT">Request type</label><select id="rbNfT" data-nf="fType">${rbOpt([['All','All request types']].concat(rbUniq(T,t=>t.type).sort().map(t=>[t,t])),RB.nf.fType)}</select>
<button type="button" class="rb-link" id="rbNfReset">Reset filters</button></div>
<div class="card rb-step"><h3><span class="rb-num">3</span>Choose what to add</h3>
<div class="rb-tiles"><button type="button" class="rb-tile" data-add="chart">${ICO.chart}<span>Chart</span></button><button type="button" class="rb-tile" data-add="table">${ICO.table}<span>Table</span></button><button type="button" class="rb-tile" data-add="figs">${ICO.figs}<span>Key figures</span></button><button type="button" class="rb-tile" data-add="text">${ICO.text}<span>Text</span></button><button type="button" class="rb-tile" data-add="break">${ICO.break}<span>Page break</span></button></div>
<p class="rb-m">Type straight onto the page: click the report title, any heading, a note or the analysis line under an item.</p></div>
<div class="card rb-step" id="rbEditor"></div></div>
<div class="rb-right"><div class="rb-prevhead"><div><h2>Preview</h2><p id="rbCount"></p></div><div class="rb-st"><span class="rb-status" id="rbDirty" role="status"></span><button type="button" class="rb-clear" id="rbClear">Clear report</button></div></div>
<div class="rb-paper"><div id="rbPages" class="rb-pages"></div><div id="rbMeasure" class="rb-measure" aria-hidden="true"></div></div>
<div class="rb-dlbox"><p><b>Download the report as shown in the preview.</b> PDF keeps every page as it looks here. JPEG gives one picture of all the pages, easy to share on WhatsApp. Excel gives one sheet per chart, table or key figures, plus the tickets.</p>
<div class="hrow"><button type="button" class="btn p" id="rbPdf">PDF</button><button type="button" class="btn" id="rbJpg">JPEG</button><button type="button" class="btn" id="rbXls">Excel</button></div></div></div></div></div>`;
  const root=$('#rb');
  if(!RB.ready){RB.ready=true;try{RB.saved=(await api('/reports')).reports||[]}catch(e){RB.saved=[];fail(e)}
    if(!$('#rb'))return;let last='';try{last=localStorage.getItem('ssm-rb-last')||''}catch(e){}
    const r=RB.saved.find(x=>String(x.id)===last);if(r)rbLoad(r.definition,r.id,r.name);else rbLoad(null,null,'SSM requests report')}
  $('#rbName').value=RB.name;rbDraw();
  root.addEventListener('click',e=>{if(e.target.closest('#rbPages [data-ed]'))return;const b=e.target.closest('button');const pk=e.target.closest('[data-pick]');
    if(!b){if(pk){RB.sel=+pk.dataset.pick;rbDraw()}return}
    const d=b.dataset;
    if(d.add){const it=d.add==='chart'||d.add==='table'?rbChart(Object.assign({},RB.nf,d.add==='table'?{ctype:'table'}:{})):{kind:d.add,text:''};it.id=RB.seq++;RB.items.push(it);RB.sel=it.id;rbChange();
      const el=document.querySelector('#rbPages .rb-item.on');if(el)el.scrollIntoView({block:'center',behavior:'smooth'});return}
    if(d.f){const c=RB.items.find(x=>x.id===RB.sel);if(!c)return;c[d.f]=d.val;rbFix(c);rbChange();return}
    if(d.mv!==undefined){const i=+d.mv,j=i+(+d.d);if(j>=0&&j<RB.items.length){const x=RB.items[i];RB.items[i]=RB.items[j];RB.items[j]=x;rbChange()}return}
    if(d.dup!==undefined){const src=RB.items[+d.dup];const it=Object.assign({},src,{id:RB.seq++});RB.items.splice(+d.dup+1,0,it);RB.sel=it.id;rbChange();return}
    if(d.rm!==undefined){const gone=RB.items.splice(+d.rm,1)[0];if(gone&&gone.id===RB.sel)RB.sel=RB.items[0]?RB.items[0].id:null;rbChange();return}
    if(d.load){(async()=>{await rbSave();const r=RB.saved.find(x=>String(x.id)===d.load);if(r){rbLoad(r.definition,r.id,r.name);rbDraw()}})();return}
    if(b.id==='rbNew'){(async()=>{await rbSave();rbLoad(null,null,'New report');RB.items=[];RB.sel=null;rbDraw();$('#rbName').focus();$('#rbName').select()})();return}
    if(b.id==='rbNfReset'){RB.nf={fStatus:'all',fType:'All',fOff:'All'};rbDraw();toast('Filters reset for new charts and tables');return}
    if(b.id==='rbClear'){if(!RB.items.length||!confirm('Remove everything from this report? The title and details stay.'))return;RB.items=[];RB.sel=null;rbChange();return}
    if(b.id==='rbDel'){const r=RB.saved.find(x=>x.id===RB.id);if(!r||!confirm('Delete the saved report "'+r.name+'"?'))return;
      api('/reports/'+r.id,{method:'DELETE'}).then(()=>{RB.saved=RB.saved.filter(x=>x.id!==r.id);RB.id=null;RB.dirty=true;toast('Report deleted');rbDraw()},fail);return}

    if(b.id==='rbXls'){rbExcel(b);return}
    if(b.id==='rbJpg'){rbJpeg(b);return}
    if(b.id==='rbPdf'){rbPdf()}});
  root.addEventListener('change',e=>{const el=e.target;
    if(el.id==='rbPer'){RB.per=el.value;if(RB.per==='custom'&&!RB.from){const r=rbRange();const iso=d=>d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0');RB.from=iso(new Date(today().getFullYear(),today().getMonth(),1));RB.to=iso(today())}RB.items.filter(x=>x.kind==='chart').forEach(rbFix);rbChange();return}
    if(el.dataset&&el.dataset.nf){RB.nf[el.dataset.nf]=el.value;return}
    if(el.id==='rbOri'){RB.orient=el.value==='landscape'?'landscape':'portrait';rbChange();return}
    if(el.id==='rbFrom'||el.id==='rbTo'){RB[el.id==='rbFrom'?'from':'to']=el.value;if(RB.from&&RB.to&&RB.from>RB.to){const x=RB.from;RB.from=RB.to;RB.to=x}rbChange();return}
    const f=el.dataset.f;const c=RB.items.find(x=>x.id===RB.sel);if(!f||!c||el.id==='rbTitle')return;
    c[f]=el.type==='checkbox'?el.checked:el.value;rbFix(c);rbChange()});
  root.addEventListener('input',e=>{const el=e.target;
    if(el.dataset&&el.dataset.ed&&el.closest('#rbPages')){rbTyped(el);return}
    const c=RB.items.find(x=>x.id===RB.sel);
    if(el.id==='rbName'){RB.name=el.value;document.querySelectorAll('#rbPages .rb-ptitle').forEach(x=>{x.textContent=RB.name||'Untitled report'});rbDirty();return}
    if(el.id==='rbSub'||el.id==='rbBy2'){RB[el.id==='rbSub'?'sub':'by']=el.value;rbPages();rbDirty();return}
    if(!c)return;
    if(el.id==='rbTitle'){c.title=el.value;const h=document.querySelector('#rbPages .rb-item.on [data-ed="title"]');if(h)h.textContent=rbHeadText(c);rbDirty()}
    if(el.id==='rbText'){c.text=el.value;const p=document.querySelector('#rbPages .rb-item.on [data-ed="text"]');if(p)p.textContent=c.text||'';rbDirty()}});
  // Typing on the page: clicking or tabbing into a title or note picks its item without redrawing, so the cursor stays where it was put
  root.addEventListener('focusin',e=>{const el=e.target.closest&&e.target.closest('#rbPages [data-ed]');if(!el)return;const pk=el.closest('[data-pick]');
    if(pk&&+pk.dataset.pick!==RB.sel){RB.sel=+pk.dataset.pick;document.querySelectorAll('#rbPages .rb-item').forEach(x=>x.classList.toggle('on',x===pk));$('#rbEditor').innerHTML=rbEditor()}});
  root.addEventListener('keydown',e=>{const el=e.target.closest&&e.target.closest('#rbPages [data-ed]');if(!el)return;
    if(e.key==='Escape'||(e.key==='Enter'&&el.dataset.ed!=='text'&&el.dataset.ed!=='note')){e.preventDefault();el.blur()}});
  root.addEventListener('paste',e=>{const el=e.target.closest&&e.target.closest('#rbPages [data-ed]');if(!el||RB_CE==='plaintext-only')return;
    e.preventDefault();const s=(e.clipboardData||window.clipboardData).getData('text');document.execCommand('insertText',false,el.dataset.ed==='text'||el.dataset.ed==='note'?s:s.replace(/\s*\n\s*/g,' '))});
  root.addEventListener('focusout',e=>{const t=e.target;
    if(t.dataset&&t.dataset.ed&&t.closest('#rbPages')){rbTypedDone(t);setTimeout(()=>{const a=document.activeElement;if(!(a&&a.closest&&a.closest('#rbPages [data-ed]'))&&$('#rbPages'))rbPages()},0);return}
    if(t.id==='rbTitle'||t.id==='rbText')rbPages()})}
const rbEdText=el=>(el.innerText||el.textContent||'').replace(/ /g,' ');
function rbTyped(el){const multi=el.dataset.ed==='text'||el.dataset.ed==='note';const max=multi?4000:150;let s=rbEdText(el);
  if(!multi)s=s.replace(/\s*\n\s*/g,' ');
  if(s.length>max){s=s.slice(0,max);el.textContent=s;const r=document.createRange();r.selectNodeContents(el);r.collapse(false);const sel=getSelection();sel.removeAllRanges();sel.addRange(r)}
  rbDirty();
  if(el.dataset.ed==='name'){RB.name=s;const n=$('#rbName');if(n)n.value=s;return}
  const pk=el.closest('[data-pick]');const c=pk&&RB.items.find(x=>x.id===+pk.dataset.pick);if(!c)return;
  if(el.dataset.ed==='note'){c.note=s;return}
  if(el.dataset.ed==='title'){c.title=s.trim();const f=$('#rbTitle');if(f&&RB.sel===c.id)f.value=c.title}
  else{c.text=s;const f=$('#rbText');if(f&&RB.sel===c.id)f.value=s}}
// When typing ends: an empty report name becomes "Untitled report"; an empty item title, or one left as the automatic name, goes back to automatic
function rbTypedDone(el){if(el.dataset.ed==='name'){RB.name=RB.name.trim()||'Untitled report';const n=$('#rbName');if(n)n.value=RB.name;return}
  const pk=el.closest('[data-pick]');const c=pk&&RB.items.find(x=>x.id===+pk.dataset.pick);if(!c)return;
  if(el.dataset.ed==='title'&&c.title===rbHeadAuto(c))c.title='';
  if(el.dataset.ed==='text')c.text=(c.text||'').replace(/\s+$/,'');
  if(el.dataset.ed==='note')c.note=(c.note||'').replace(/\s+$/,'')}

/* ---------- VIEW AS (Super Admin only, SET.can_view_as) ----------
   Pick a member (button at the right of the tab row, or "View as" in Settings > Members & roles) to see the page as they
   see it. Only the page changes: VA makes ADMIN() and ME() follow that member. Nothing is saved while it is on: api()
   refuses changes and sends X-SSM-View-As, which the server also refuses changes for. Kept for this browser tab only. */
const EYE='<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
let vaHl=true;
const vaRole=m=>m.role==='admin'?'Admin':'Member';
// How a person is named in the View as button, bar and panel: the two role previews are just "Member" / "Admin"
const vaLabel=m=>m.sample?m.name:m.name+' ('+vaRole(m)+')';
// Two made-up people, always in the menu, so a Super Admin can preview each role even before any members are added.
// They own no tickets; the server never sees them (only GETs are sent while viewing as someone).
const VA_SAMPLES=[{id:'sample-member',name:'Member',role:'member',is_active:true,sample:true},
  {id:'sample-admin',name:'Admin',role:'admin',is_active:true,sample:true}];
const vaFind=id=>VA_SAMPLES.concat(SET.members.filter(m=>m.is_active)).find(m=>String(m.id)===String(id))||null;
function vaInit(){if(!SET.can_view_as)return;let id=null;try{id=sessionStorage.getItem('ssm-va')}catch(e){}
  VA=id?vaFind(id):null;if(VA)prStart();vaBar()}
// Switching person (or exiting) drops any practice changes: fresh data is loaded from the server first
async function vaSet(m){if(!SET.can_view_as)return;closePop();closeDrawer();
  if(PRAC){VA=null;PRAC=null;try{await Promise.all([loadSettings(),loadTickets()])}catch(e){fail(e)}}
  VA=m||null;try{VA?sessionStorage.setItem('ssm-va',String(VA.id)):sessionStorage.removeItem('ssm-va')}catch(e){}
  if(VA)prStart();vaBar();render();toast(VA?'Now viewing as '+vaLabel(VA)+'. Practice: changes are not saved':'Back to your own view. Practice changes cleared');const b=$('#vaBtn');if(b)b.focus()}
function vaBar(){const host=$('#vaHost'),bar=$('#asbar');document.body.classList.toggle('ssm-va-hl',!!VA&&vaHl);
  if(!SET.can_view_as){host.innerHTML='';bar.innerHTML='';return}
  host.innerHTML=`<button type="button" class="vabtn${VA?' on':''}" id="vaBtn" data-pop aria-haspopup="menu">${EYE}View as: <b>${VA?esc(vaLabel(VA)):'Myself'}</b> <span aria-hidden="true">▾</span></button>`;
  bar.innerHTML=VA?`<div class="asbar" role="status">${'<span>'+EYE.replace('width="16" height="16"','width="18" height="18"')}<span>You're viewing the page as <b>${esc(vaLabel(VA))}</b>. Practice mode: you can change what they can change, but nothing is saved and it all resets when you exit.</span></span>
    <button type="button" class="asexit" id="vaExit">Exit, back to myself</button></div>`:'';
  $('#vaBtn').onclick=e=>{if($('#popHost').innerHTML){closePop();return}
    const it=(m,name,sub)=>`<button type="button" class="opt" role="menuitemradio" aria-checked="${(VA?VA.id:null)===(m?m.id:null)}" data-va="${m?m.id:''}"><span><b>${esc(name)}</b><small>${esc(sub)}</small></span>${(VA?VA.id:null)===(m?m.id:null)?'<span aria-hidden="true">✓</span>':''}</button>`;
    const open=m=>{const n=T.filter(t=>t.officerId===m.id&&t.status!=='Resolved').length;return n+' open ticket'+(n===1?'':'s')};
    const p=openPop(e.currentTarget,`<div class="vamenu" role="menu" aria-label="View the page as"><p>See the page exactly as this person sees it. Nothing you do is saved while you're viewing as someone else.</p>${it(null,'Myself','Super Admin: can change everything')}<hr><p class="vah">Preview a role</p>${VA_SAMPLES.map(m=>it(m,m.name,m.role==='admin'?'What any Admin sees':'What any Member sees')).join('')}<hr><p class="vah">Real members</p>${SET.members.filter(m=>m.is_active).map(m=>it(m,m.name,vaRole(m)+' · '+open(m))).join('')||'<p>No members yet. Add them in Settings → Members &amp; roles.</p>'}</div>`,300);
    p.querySelectorAll('[data-va]').forEach(b=>b.onclick=()=>vaSet(b.dataset.va?vaFind(b.dataset.va):null));
    const f=p.querySelector('[aria-checked=true]');if(f)f.focus()};
  if(VA){$('#vaExit').onclick=()=>vaSet(null)}}

/* ---------- ROUTER ---------- */
/* Ticket alerts are in the MESH header bell (inc/announcement-bell, App\Support\SsmServiceDesk\BellAlerts); its links come here as ?ticket=SSM-1046#tickets */
// Settings is for admins only: members (and a Super Admin viewing as a member) don't get the tab, and its link opens All Tickets
function route(){const h=location.hash.slice(1);if(h==='admin-settings'&&!ADMIN())return'tickets';return['overview','tickets','new-ticket','report-builder','admin-settings'].includes(h)?h:'tickets'}
function render(){closePop();const r=route();const st=document.querySelector('nav.tabs a[data-r="admin-settings"]');if(st)st.style.display=ADMIN()?'':'none';
  if(location.hash==='#admin-settings'&&r!=='admin-settings')history.replaceState(null,'',location.pathname+location.search+'#tickets');if(r!=='tickets'&&$('#drawer').classList.contains('on'))closeDrawer();document.querySelectorAll('nav.tabs a').forEach(a=>a.classList.toggle('on',a.dataset.r===r||(r==='new-ticket'&&a.dataset.r==='tickets')));
  $('#ssmDesk').classList.toggle('on-ov',r==='overview');welcomeRender();
  if(r==='overview')overview();else if(r==='new-ticket')newTicket();else if(r==='report-builder')reportBuilder();else if(r==='admin-settings')settings();else tickets();scrollTo(0,0)}
function openFromLink(){const id=new URLSearchParams(location.search).get('ticket');if(!id)return;history.replaceState(null,'',location.pathname+location.hash);if(T.some(t=>t.id===id))openTicket(id);else toast('Ticket '+id+' was not found')}
// No "Loading…" text: the space stays empty until the tickets have arrived
view.innerHTML='';view.style.minHeight='60vh';
const loadFailed=e=>{view.innerHTML=`<div class="card" style="padding:24px;margin-top:24px"><h2>Could not load Tiket Aduan SSM</h2><p class="sub">${esc(e.message||String(e))}</p><button class="btn p" onclick="location.reload()">Try again</button></div>`};
Promise.all([loadSettings(),loadTickets(),api('/catalog').then(c=>{CAT=c})]).then(()=>{welReady=true;view.style.minHeight='';
  // A "View as" left over from before (this tab) must never stop the page from opening
  try{vaInit()}catch(e){console.error(e);VA=null;PRAC=null;try{sessionStorage.removeItem('ssm-va')}catch(x){}try{vaBar()}catch(x){}}
  addEventListener('hashchange',render);try{render();openFromLink()}catch(e){console.error(e);loadFailed(e)}},loadFailed);
}
</script>
<script>
/* SSM Helpdesk: BM | EN switch and light / dark mode (see the comment at the top of this page).
   Language: shares 'ssm-form-lang' with the public form, so both sides open in the same language.
   Theme: 'ssm-desk-theme'. Dark mode is screen only; print and PDF stay light.
   BM works by swapping the page's English text for Malay after each redraw, so the page code itself stays unchanged.
   Text people typed (names, requests, comments) is left alone unless it exactly matches a page label.
   The A4 report pages are skipped, so a downloaded PDF reads the same as the screen. */
(function(){
const LANG_KEY='ssm-form-lang',THEME_KEY='ssm-desk-theme';
/* Same words as the public request form (form.blade.php, const BM), so officers and requesters see the same terms */
const FORM={
    'SSM Secretariat Support Ticket Form': 'Borang Tiket Sokongan Sekretariat SSM',
    'Ministry of Education': 'Kementerian Pendidikan',
    'Your request has been received.': 'Permohonan anda telah diterima.',
    'Ticket ID:': 'ID Tiket:', 'Ticket ID': 'ID Tiket', 'Status:': 'Status:', 'Received:': 'Diterima:',
    'Keep this Ticket ID and quote it when following up on your request.': 'Simpan ID Tiket ini dan nyatakannya semasa membuat susulan permohonan anda.',
    'A confirmation email with your Ticket ID has been sent to your email address.': 'E-mel pengesahan beserta ID Tiket anda telah dihantar ke alamat e-mel anda.',
    'No request matches that Ticket ID and IC number.': 'Tiada permohonan yang sepadan dengan ID Tiket dan nombor kad pengenalan tersebut.',
    'Please check the form:': 'Sila semak borang:',
    'Open': 'Dibuka', 'In Progress': 'Dalam Proses', 'Escalated': 'Dirujuk ke Peringkat Lebih Tinggi', 'Resolved': 'Selesai',
    'Request type': 'Jenis permohonan', 'Select request type': 'Pilih jenis permohonan', 'Subcategory': 'Subkategori',
    'Provide complete and accurate information to help us process your request efficiently.': 'Berikan maklumat yang lengkap dan tepat untuk membantu kami memproses permohonan anda dengan cekap.',
    'Provide requester details.': 'Berikan butiran pemohon.',
    'Use an active government email address and contact number.': 'Gunakan alamat e-mel kerajaan dan nombor telefon yang aktif.',
    'Categorise the request.': 'Kategorikan permohonan.',
    'Select the appropriate request type and subcategory.': 'Pilih jenis permohonan dan subkategori yang sesuai.',
    'Include supporting documents.': 'Sertakan dokumen sokongan.',
    'Provide relevant documents to minimise follow-up enquiries.': 'Berikan dokumen berkaitan untuk mengurangkan pertanyaan susulan.',
    'Keep your Ticket ID.': 'Simpan ID Tiket anda.',
    'Check your email or WhatsApp notification for your Ticket ID. Quote this ID when following up on your request.': 'Semak notifikasi e-mel atau WhatsApp anda untuk ID Tiket. Nyatakan ID ini semasa membuat susulan permohonan anda.',
    'A unique Ticket ID is automatically generated upon submission.': 'ID Tiket yang unik dijana secara automatik selepas penghantaran.',
    '02 Requester information': '02 Maklumat pemohon', '03 Request details': '03 Butiran permohonan',
    'Full name': 'Nama penuh', 'Enter full name': 'Masukkan nama penuh', 'IC number': 'No. kad pengenalan',
    'Position / Designation': 'Jawatan', 'Enter current position': 'Masukkan jawatan semasa',
    'Department / Unit / School': 'Jabatan / Unit / Sekolah', 'Enter organisational unit': 'Masukkan unit organisasi',
    'Select position': 'Pilih jawatan', 'Select department / unit / school': 'Pilih jabatan / unit / sekolah',
    'Type to search': 'Taip untuk mencari', 'No matches': 'Tiada padanan',
    'Government email': 'E-mel kerajaan', 'Enter active government email': 'Masukkan e-mel kerajaan yang aktif',
    'Contact number': 'Nombor telefon', 'Communication channel': 'Saluran komunikasi', 'Select channel': 'Pilih saluran',
    'Submitted via this form': 'Dihantar melalui borang ini', 'WhatsApp': 'WhatsApp', 'Email': 'E-mel',
    'Phone call': 'Panggilan telefon', 'Walk-in': 'Hadir sendiri', 'Memo / letter': 'Memo / surat',
    'Select a request type to continue.': 'Pilih jenis permohonan untuk meneruskan.',
    'Please select the number:': 'Sila pilih nombor:',
    'Your information stays protected.': 'Maklumat anda dilindungi.',
    'We value your privacy. Your personal information is used for request verification and processing by authorised officers.': 'Kami menghargai privasi anda. Maklumat peribadi anda digunakan untuk pengesahan dan pemprosesan permohonan oleh pegawai yang diberi kuasa.',
    'Submit request': 'Hantar permohonan', 'Submitting...': 'Sedang dihantar...',
    'Check your request status': 'Semak status permohonan anda', 'Check': 'Semak', 'Close': 'Tutup',
    'Who is this request for?': 'Permohonan ini untuk siapa?', 'For myself': 'Untuk diri sendiri', 'For my team': 'Untuk pasukan saya',
    'Download Appraisal List Template (.xlsx)': 'Muat turun Templat Senarai Penilaian (.xlsx)',
    'Completed Excel template': 'Templat Excel yang telah dilengkapkan',
    'Upload the completed Excel template': 'Muat naik templat Excel yang telah dilengkapkan',
    'Drag and drop files here or click to browse': 'Seret dan lepas fail di sini atau klik untuk memilih',
    'Excel file (.xlsx or .xls), up to 10 MB.': 'Fail Excel (.xlsx atau .xls), maksimum 10 MB.',
    'PDF, image, Word or Excel, up to 10 MB each.': 'PDF, imej, Word atau Excel, maksimum 10 MB setiap satu.',
    'Enter details': 'Masukkan butiran',
    'Outside Our Service Scope': 'Di Luar Skop Perkhidmatan Kami',
    'Please contact the following unit for further assistance.': 'Sila hubungi unit berikut untuk bantuan lanjut.',
    'Request Guideline': 'Garis Panduan Permohonan', 'Request Guidelines': 'Garis Panduan Permohonan',
    // Request types and subcategories
    'Approval': 'Kelulusan (Approval)', 'Role': 'Peranan', 'Password / Email': 'Kata Laluan / E-mel', 'IC Number': 'No. Kad Pengenalan',
    'Performance Appraisal': 'Penilaian Prestasi', 'Leave & Passage (Cuti & Tambang)': 'Cuti & Tambang',
    'Education Allowance': 'Elaun Pelajaran', 'Service Records': 'Rekod Perkhidmatan', 'Others': 'Lain-lain',
    'Change of Approver': 'Pertukaran Pelulus', 'Role Update': 'Kemas Kini Peranan', 'Acting Assignment': 'Tugas Pemangkuan',
    'Update Registered Email': 'Kemas Kini E-mel Berdaftar', 'Update IC Number': 'Kemas Kini No. Kad Pengenalan',
    'Missing Appraisal Form': 'Borang Penilaian Tiada', 'Change of Appraiser': 'Pertukaran Penilai',
    'Return Form to Previous Stage': 'Kembalikan Borang ke Peringkat Sebelumnya',
    'Inquiry on Leave & Passage': 'Pertanyaan Cuti & Tambang', 'Inquiry on Education Allowance': 'Pertanyaan Elaun Pelajaran',
    'Request for Service Record': 'Permohonan Rekod Perkhidmatan',
    // Request detail fields and uploads
    'Approver full name': 'Nama penuh pelulus', 'Approver IC number': 'No. kad pengenalan pelulus',
    'Effective date': 'Tarikh berkuat kuasa', 'Reason for assignment': 'Sebab pelantikan',
    'New position': 'Jawatan baharu', 'Department / unit / school': 'Jabatan / unit / sekolah',
    'Acting position': 'Jawatan pemangkuan', 'Start date': 'Tarikh mula', 'End date': 'Tarikh tamat',
    'Description of issue': 'Penerangan isu', 'Previous IC number': 'No. kad pengenalan lama', 'New IC number': 'No. kad pengenalan baharu',
    'Reason for update': 'Sebab kemas kini', 'Appraiser full name': 'Nama penuh penilai', 'Appraiser IC number': 'No. kad pengenalan penilai',
    'New appraiser full name': 'Nama penuh penilai baharu', 'New appraiser IC number': 'No. kad pengenalan penilai baharu',
    'Reason for change': 'Sebab pertukaran', 'Current stage': 'Peringkat semasa', 'Requested stage': 'Peringkat yang dipohon',
    'Reason for returning form': 'Sebab borang dikembalikan', 'Purpose of request': 'Tujuan permohonan',
    'Optional supporting documents': 'Dokumen sokongan (pilihan)',
    'Official supporting letter / memorandum': 'Surat / memorandum sokongan rasmi',
    'Official acting appointment letter': 'Surat rasmi pelantikan pemangkuan',
    'Previous IC copy  /  New IC copy': 'Salinan kad pengenalan lama / baharu',
    // Guidelines
    'Provide the full name and IC number of the approver to be assigned, along with the effective date and reason for assignment.': 'Berikan nama penuh dan nombor kad pengenalan pelulus yang akan dilantik, berserta tarikh berkuat kuasa dan sebab pelantikan.',
    'Provide your new position, organisational unit and effective date. Attach the official supporting letter.': 'Berikan jawatan baharu, unit organisasi dan tarikh berkuat kuasa anda. Lampirkan surat sokongan rasmi.',
    'Provide your acting position, organisational unit, start and end dates. Attach the official acting appointment letter.': 'Berikan jawatan pemangkuan, unit organisasi, tarikh mula dan tarikh tamat anda. Lampirkan surat rasmi pelantikan pemangkuan.',
    'Before submitting a request, please attempt to reset your password using the “Forgot Password” function on the SSM login page.': 'Sebelum menghantar permohonan, sila cuba tetapkan semula kata laluan anda menggunakan fungsi “Forgot Password” di halaman log masuk SSM.',
    'If unsuccessful, submit a request to update your registered email address using an active GOV email.': 'Jika tidak berjaya, hantar permohonan untuk mengemas kini alamat e-mel berdaftar anda menggunakan e-mel GOV yang aktif.',
    'Note: We do not reset passwords on behalf of users. Never share your password or OTP.': 'Nota: Kami tidak menetapkan semula kata laluan bagi pihak pengguna. Jangan sekali-kali berkongsi kata laluan atau OTP anda.',
    'Provide previous and new IC numbers, and reason for update. Attach both IC copies.': 'Berikan nombor kad pengenalan lama dan baharu, serta sebab kemas kini. Lampirkan salinan kedua-dua kad pengenalan.',
    'For myself: Provide the name and IC number of your appraiser.': 'Untuk diri sendiri: Berikan nama dan nombor kad pengenalan penilai anda.',
    'For my team: Download the template. Complete one employee per row without changing column headers. Upload the completed Excel file.': 'Untuk pasukan saya: Muat turun templat. Isikan seorang pegawai bagi setiap baris tanpa mengubah tajuk lajur. Muat naik fail Excel yang telah dilengkapkan.',
    'For myself: Provide the name and IC number of your new appraiser, and reason for change.': 'Untuk diri sendiri: Berikan nama dan nombor kad pengenalan penilai baharu anda, serta sebab pertukaran.',
    'For my team: Download the template. Complete one employee per row with the new appraiser details and reason for change. Upload the completed Excel file.': 'Untuk pasukan saya: Muat turun templat. Isikan seorang pegawai bagi setiap baris berserta butiran penilai baharu dan sebab pertukaran. Muat naik fail Excel yang telah dilengkapkan.',
    'Specify current stage, requested stage and reason for change.': 'Nyatakan peringkat semasa, peringkat yang dipohon dan sebab pertukaran.',
    'Please specify the purpose of requesting your service record and provide any relevant supporting documents, if applicable.': 'Sila nyatakan tujuan permohonan rekod perkhidmatan anda dan sertakan dokumen sokongan yang berkaitan, jika ada.',
    'Select this option only if your request does not fall under any of the available request types. Please provide a clear description of your request and attach any relevant supporting documents, if applicable.': 'Pilih pilihan ini hanya jika permohonan anda tidak termasuk dalam mana-mana jenis permohonan yang disediakan. Sila berikan penerangan yang jelas tentang permohonan anda dan lampirkan dokumen sokongan yang berkaitan, jika ada.',
    // Outside scope contacts
    'Teacher – Unit Cuti dan Tambang JPP': 'Guru – Unit Cuti dan Tambang JPP',
    'Staff – Unit Cuti dan Tambang MOE': 'Kakitangan – Unit Cuti dan Tambang KPM',
    'One Stop Centre, Block C, MOE HQ': 'One Stop Centre, Blok C, Ibu Pejabat KPM',
};
const MON={Jan:'Jan',Feb:'Feb',Mar:'Mac',Apr:'Apr',May:'Mei',Jun:'Jun',Jul:'Jul',Aug:'Ogo',Sep:'Sep',Oct:'Okt',Nov:'Nov',Dec:'Dis'};
const DAY={Monday:'Isnin',Tuesday:'Selasa',Wednesday:'Rabu',Thursday:'Khamis',Friday:'Jumaat',Saturday:'Sabtu',Sunday:'Ahad'};
const DY={Mon:'Isn',Tue:'Sel',Wed:'Rab',Thu:'Kha',Fri:'Jum',Sat:'Sab',Sun:'Ahd'};
const D={
 // tabs, header, welcome strip
 'Overview':'Ringkasan','All Tickets':'Semua Tiket','Report Builder':'Pembina Laporan','Settings':'Tetapan',
 'Expand':'Besarkan','Email subject':'Subjek e-mel','Send me a test':'Hantar ujian kepada saya','Filled in with':'Diisi dengan','Highlight filled-in values':'Serlahkan nilai yang diisi','Report details':'Butiran laporan','Report title':'Tajuk laporan','Subtitle':'Subtajuk','(optional)':'(pilihan)','Prepared by':'Disediakan oleh',
 'Page size':'Saiz halaman','Orientation':'Orientasi','Portrait':'Potret','Landscape':'Landskap','Filter the data':'Tapis data','Choose what to add':'Pilih untuk ditambah',
 'Change an item':'Ubah item','Reset filters':'Set semula penapis','Preview':'Pratonton','Clear report':'Kosongkan laporan','Saved automatically':'Disimpan secara automatik',
 'Saving…':'Menyimpan…','Key figures':'Angka utama','Table':'Jadual','Chart':'Carta','Text':'Teks','Page break':'Pemisah halaman','All request types':'Semua jenis permohonan','Back to side panel':'Kembali ke panel sisi',
 'View as':'Lihat sebagai','Myself':'Diri saya','Preview a role':'Pratonton peranan','Real members':'Ahli sebenar',
 'What any Member sees':'Apa yang dilihat oleh Ahli','What any Admin sees':'Apa yang dilihat oleh Pentadbir',
 'No members yet. Add them in Settings → Members & roles':'Belum ada ahli. Tambah mereka di Tetapan → Ahli & peranan','Welcome':'Selamat datang','Shortcuts':'Pintasan',
 'Today on the desk':'Tugasan hari ini','and':'dan','Admin':'Pentadbir','Service officer':'Pegawai perkhidmatan',
 'Overdue':'Lewat tempoh','Due today':'Tamat tempoh hari ini','Due Today':'Tamat Tempoh Hari Ini','Waiting to be assigned':'Menunggu agihan','My tickets':'Tiket saya',
 'All caught up. Nothing is overdue, due today or waiting to be assigned':'Semua beres. Tiada yang lewat tempoh, tamat tempoh hari ini atau menunggu agihan',
 'You have no active tickets right now':'Anda tiada tiket aktif buat masa ini','all on track':'semuanya mengikut jadual','You have':'Anda ada',
 // overview
 'SSM Overview':'Ringkasan SSM','Copy report summary':'Salin ringkasan laporan','This month':'Bulan ini','Last 30 days':'30 hari lepas',
 'This year':'Tahun ini','All time':'Semua masa','All request types':'Semua jenis permohonan','All officers':'Semua pegawai',
 'Unassigned':'Belum diagihkan','All statuses':'Semua status','Open':'Dibuka','In Progress':'Dalam Proses','Escalated':'Dirujuk','Resolved':'Selesai',
 'Within TPOR':'Dalam TPOR','Exceeded TPOR':'Melebihi TPOR','On Track':'Mengikut Jadual','Total tickets':'Jumlah tiket','Avg. turnaround':'Purata tempoh selesai',
 'Requires attention':'Perlu perhatian','Urgent':'Segera','High':'Tinggi','Normal':'Biasa','Low':'Rendah','View all tickets':'Lihat semua tiket',
 'Monthly ticket trends':'Trend tiket bulanan','received and resolved per month':'diterima dan diselesaikan setiap bulan','Received':'Diterima',
 'The trend appears once there are tickets across a few months':'Trend akan dipaparkan apabila ada tiket dalam beberapa bulan',
 'Received vs resolved':'Diterima berbanding selesai','Last four weeks, Monday to Sunday':'Empat minggu lepas, Isnin hingga Ahad',
 'Tickets by request type':'Tiket mengikut jenis permohonan','Team workload':'Beban tugas pasukan','active tickets':'tiket aktif','Awaiting assignment':'Menunggu agihan',
 'Detailed reporting':'Laporan terperinci','Request type and status':'Jenis permohonan dan status','Request type':'Jenis permohonan','Total':'Jumlah',
 'Tickets by communication channel':'Tiket mengikut saluran komunikasi','Tickets by channel':'Tiket mengikut saluran','tickets':'tiket','Email':'E-mel',
 'Officer turnaround and TPOR':'Tempoh selesai pegawai dan TPOR','Officer':'Pegawai','Avg days (wd)':'Purata hari (hb)','this month':'bulan ini',
 // request types (same words as the public form)
 'Approval':'Kelulusan','Role':'Peranan','Password / Email':'Kata Laluan / E-mel','IC Number':'No. Kad Pengenalan','Performance Appraisal':'Penilaian Prestasi',
 'Leave & Passage (Cuti & Tambang)':'Cuti & Tambang','Education Allowance':'Elaun Pelajaran','Service Records':'Rekod Perkhidmatan','Others':'Lain-lain',
 // all tickets
 'Every request. One organised workspace':'Setiap permohonan. Satu ruang kerja yang tersusun','Export':'Eksport','New ticket':'Tiket baharu','New':'Baharu',
 'All open':'Semua aktif','Mine':'Milik saya','Filter':'Tapis','More':'Lagi','most urgent first':'paling segera dahulu','Open & In Progress':'Dibuka & Dalam Proses',
 'List view':'Paparan senarai','Board view':'Paparan papan','All requests':'Semua permohonan','Refresh':'Muat semula','Sort':'Susun','Group by':'Kumpul ikut',
 'Show resolved':'Tunjuk yang selesai','Columns':'Lajur','Ticket ID':'ID Tiket','Requester / unit':'Pemohon / unit','Priority':'Keutamaan','Status':'Status',
 'Received date':'Tarikh diterima','Resolved date':'Tarikh selesai','Days taken (wd)':'Hari diambil (hb)','TPOR status':'Status TPOR','TPOR deadline':'Tarikh akhir TPOR',
 'Channel':'Saluran','Search name or ticket ID':'Cari nama atau ID tiket','Search tickets':'Cari tiket','Quick views':'Paparan pantas','Load the latest tickets':'Muat tiket terkini',
 // report builder
 'Make your own charts from SSM tickets, arrange them on A4 pages, then save or download':'Buat carta sendiri daripada tiket SSM, susun pada halaman A4, kemudian simpan atau muat turun',
 'The Report Builder needs a bigger screen. Open it on a computer to make or change reports':'Pembina Laporan memerlukan skrin yang lebih besar. Buka di komputer untuk membuat atau mengubah laporan',
 'Report':'Laporan','Report name':'Nama laporan','Period':'Tempoh','Last month':'Bulan lepas','Last 3 months':'3 bulan lepas','Last 12 months':'12 bulan lepas',
 'Custom dates':'Tarikh pilihan','to':'hingga','My saved reports':'Laporan simpanan saya','None yet. Click Save report to keep this one':'Belum ada. Klik Simpan laporan untuk menyimpannya',
 'New report':'Laporan baharu','Delete this report':'Padam laporan ini','Add to the report':'Tambah ke laporan','Chart':'Carta','Key figures':'Angka utama','Text':'Teks',
 'Page break':'Pemisah halaman','Click anything on the page to change it here':'Klik apa-apa pada halaman untuk mengubahnya di sini','Type straight onto the page: click the report name, any title or a note. Click anything else on the page to change it here':'Taip terus pada halaman: klik nama laporan, mana-mana tajuk atau nota. Klik apa-apa yang lain pada halaman untuk mengubahnya di sini','Click any title or note to type on it':'Klik mana-mana tajuk atau nota untuk menaip padanya','Title':'Tajuk','Chart type':'Jenis carta',
 'Bars':'Bar','Stacked bars':'Bar bertindan','Line':'Garisan','Donut':'Donut','Table':'Jadual','What to measure':'Apa yang diukur','Number of tickets':'Bilangan tiket',
 '% resolved within TPOR':'% selesai dalam TPOR','Average turnaround (working days)':'Purata tempoh selesai (hari bekerja)','Show by':'Papar mengikut','Requester unit':'Unit pemohon',
 'Week received':'Minggu diterima','Split each bar by':'Pecahkan setiap bar mengikut','Nothing':'Tiada','Filters for this chart':'Penapis untuk carta ini','All':'Semua','Active':'Aktif',
 'All types':'Semua jenis','These narrow the report period for this chart only':'Penapis ini mengecilkan tempoh laporan untuk carta ini sahaja','Display':'Paparan','Order':'Susunan',
 'Largest first':'Terbesar dahulu','Smallest first':'Terkecil dahulu','List order':'Susunan senarai','How many':'Berapa banyak','Show the numbers':'Tunjuk angka',
 'A4 pages, as they will print':'Halaman A4, seperti yang akan dicetak','Add a chart':'Tambah carta','Not saved yet. Downloads include every page':'Belum disimpan. Muat turun merangkumi setiap halaman',
 'Save report':'Simpan laporan','Download PDF':'Muat turun PDF','From':'Dari','To':'Hingga','Move up':'Naikkan','Move down':'Turunkan','Duplicate':'Salin','Remove':'Buang',
 // settings
 'Manage your workspace, access and service standards':'Urus ruang kerja, akses dan standard perkhidmatan anda','Members & Roles':'Ahli & Peranan','TPOR Policies':'Polisi TPOR',
 'Templates':'Templat','Members & roles':'Ahli & peranan','Add member':'Tambah ahli','Linked to MESH account':'Dipautkan ke akaun MESH','Member':'Ahli','Inactive':'Tidak aktif',
 'Control who can manage, assign and resolve requests. Add people from their MESH account and give them a role, so "Me" and their permissions work':'Tetapkan siapa boleh mengurus, mengagih dan menyelesaikan permohonan. Tambah orang daripada akaun MESH mereka dan beri mereka peranan, supaya “Saya” dan kebenaran mereka berfungsi',
 'Full module access':'Akses penuh modul','Assign and reassign any ticket':'Agih dan agih semula mana-mana tiket','Reporting, dashboards and configuration':'Laporan, papan pemuka dan konfigurasi',
 'Manage members and service policies':'Urus ahli dan polisi perkhidmatan','Focused service delivery':'Penyampaian perkhidmatan berfokus','View assigned tickets and tasks':'Lihat tiket dan tugasan yang diagihkan',
 'Update ticket status and add comments':'Kemas kini status tiket dan tambah komen','Record resolutions and communicate':'Rekod penyelesaian dan berkomunikasi',
 // ticket panel
 'All tickets':'Semua tiket','Details':'Butiran','Activity':'Aktiviti','REQUESTER INFORMATION':'MAKLUMAT PEMOHON','Requester information':'Maklumat pemohon',
 'Assigned officer':'Pegawai yang diagihkan','Request description':'Penerangan permohonan','No details':'Tiada butiran','Internal comments':'Komen dalaman',
 'No comments yet':'Belum ada komen','Resolution notes':'Nota penyelesaian','More actions':'Tindakan lain','Mark as resolved':'Tandakan sebagai selesai',
 'Previous ticket':'Tiket sebelumnya','Next ticket':'Tiket seterusnya','Close':'Tutup','Write an internal comment':'Tulis komen dalaman','Internal comment':'Komen dalaman',
 'Post comment':'Hantar komen','Record the action taken before resolving this ticket':'Rekod tindakan yang diambil sebelum menyelesaikan tiket ini','Ticket details':'Butiran tiket',
 'Loading Tiket Aduan SSM':'Memuatkan Tiket Aduan SSM',
 // menus, pop-ups and messages
 'Add holiday':'Tambah cuti','Copy requester email':'Salin e-mel pemohon','View activity history':'Lihat sejarah aktiviti','Escalate ticket':'Rujuk tiket','Reopen ticket':'Buka semula tiket',
 '01 Request information':'01 Maklumat permohonan','A positive whole number. The received date counts as day 1 if it is a working day':'Nombor bulat positif. Tarikh diterima dikira sebagai hari pertama jika ia hari bekerja',
 'Add a chart, or click an item on the page':'Tambah carta, atau klik item pada halaman','Add resolution notes before resolving':'Tambah nota penyelesaian sebelum menyelesaikan',
 'Any priority':'Sebarang keutamaan','Any status':'Sebarang status','Any TPOR status':'Sebarang status TPOR','appear here':'dipaparkan di sini','Apply':'Guna','Apply filters':'Guna penapis',
 'Attach relevant documents, where applicable':'Lampirkan dokumen berkaitan, jika ada','Cancel':'Batal','Categorise your request':'Kategorikan permohonan anda',
 'Changes apply to tickets received from now on. Existing tickets keep the deadline they were given':'Perubahan terpakai kepada tiket yang diterima mulai sekarang. Tiket sedia ada mengekalkan tarikh akhir asalnya',
 'Choose at least one working day':'Pilih sekurang-kurangnya satu hari bekerja','Clear':'Kosongkan','Clear all':'Kosongkan semua','Clear filters':'Kosongkan penapis','Clear search and filters':'Kosongkan carian dan penapis',
 'Comment added':'Komen ditambah','Complete activity history':'Sejarah aktiviti lengkap','Configure the service turnaround period and working calendar. Admin only':'Tetapkan tempoh penyelesaian perkhidmatan dan kalendar kerja. Pentadbir sahaja',
 'Open another report? Your unsaved changes will be lost':'Buka laporan lain? Perubahan yang belum disimpan akan hilang','Start a new report? Your unsaved changes will be lost':'Mulakan laporan baharu? Perubahan yang belum disimpan akan hilang',
 'Copied':'Disalin','Copy was blocked by the browser':'Penyalinan disekat oleh pelayar','Could not load Tiket Aduan SSM':'Tidak dapat memuatkan Tiket Aduan SSM','Create ticket':'Cipta tiket','Edit':'Ubah',
 'Every change, in chronological order':'Setiap perubahan, mengikut urutan masa','Everything after this starts on a new page. Pages also break by themselves when one is full':'Semua selepas ini bermula pada halaman baharu. Halaman juga dipisahkan sendiri apabila penuh',
 'Exit, back to myself':'Keluar, kembali kepada diri saya','Filter by officer':'Tapis mengikut pegawai','Filter tickets':'Tapis tiket','Find a MESH account':'Cari akaun MESH',
 'Give every holiday a date and a name':'Berikan tarikh dan nama bagi setiap cuti',
 'Holiday name':'Nama cuti','In the print window, choose "Save as PDF" as the printer':'Dalam tetingkap cetak, pilih “Save as PDF” sebagai pencetak','Keep your Ticket ID':'Simpan ID Tiket anda',
 'Match all of the following conditions':'Padankan semua syarat berikut','Message':'Mesej',
 'Messages sent automatically for each ticket event, by email and by WhatsApp. Every message appears in the ticket\'s activity history. Switching an event off stops both. Active members also get a "New SSM request" email, and a WhatsApp on the mobile number of their linked MESH account, for each new ticket':'Mesej dihantar secara automatik bagi setiap peristiwa tiket, melalui e-mel dan WhatsApp. Setiap mesej dipaparkan dalam sejarah aktiviti tiket. Mematikan sesuatu peristiwa akan menghentikan kedua-duanya. Ahli aktif juga menerima e-mel “New SSM request”, dan WhatsApp ke nombor telefon bimbit akaun MESH mereka, bagi setiap tiket baharu',
 'No active members yet':'Belum ada ahli aktif','No active tickets for anyone right now':'Tiada tiket aktif buat masa ini','No members yet. Add the SSM officers who handle requests':'Belum ada ahli. Tambah pegawai SSM yang mengendalikan permohonan',
 'No officers in this selection':'Tiada pegawai dalam pilihan ini','No officers yet. Add them in Settings → Members & Roles':'Belum ada pegawai. Tambah mereka di Tetapan → Ahli & Peranan','No public holidays added':'Tiada cuti umum ditambah',
 'No resolved tickets yet':'Belum ada tiket selesai','No tickets':'Tiada tiket','No tickets in the last four weeks':'Tiada tiket dalam empat minggu lepas','No tickets in this selection':'Tiada tiket dalam pilihan ini',
 'No tickets match these filters in this period':'Tiada tiket sepadan dengan penapis ini dalam tempoh ini','No tickets match these filters':'Tiada tiket sepadan dengan penapis ini',
 'No tickets yet. Requests submitted through the':'Belum ada tiket. Permohonan yang dihantar melalui','public form':'borang awam',
 'Not counted as working days, even on a working weekday':'Tidak dikira sebagai hari bekerja, walaupun jatuh pada hari bekerja','Notes':'Nota','Nothing on this page yet. Add a chart on the left':'Belum ada apa-apa pada halaman ini. Tambah carta di sebelah kiri',
 'Nothing selected':'Tiada pilihan','Only administrators can change these settings':'Hanya pentadbir boleh mengubah tetapan ini','Outside our service scope':'Di luar skop perkhidmatan kami',
 'Please complete the required fields':'Sila lengkapkan ruangan wajib','Provide requester details':'Berikan butiran pemohon','Public holidays':'Cuti umum',
 'Report deleted':'Laporan dipadam','Report saved':'Laporan disimpan','Report summary copied':'Ringkasan laporan disalin','Required':'Wajib',
 'Same events as the emails, using MESH\'s approved ONS message template. Sent to the contact number on the ticket (a Brunei mobile number)':'Peristiwa yang sama seperti e-mel, menggunakan templat mesej ONS MESH yang diluluskan. Dihantar ke nombor telefon pada tiket (nombor telefon bimbit Brunei)',
 'Save settings':'Simpan tetapan','Save template':'Simpan templat','Search by name or email':'Cari mengikut nama atau e-mel','Searching':'Sedang mencari',
 'See the page exactly as this person sees it. Nothing you do is saved while you\'re viewing as someone else':'Lihat halaman tepat seperti yang dilihat oleh orang ini. Apa sahaja yang anda lakukan tidak disimpan semasa melihat sebagai orang lain',
 'SSM Request Form':'Borang Permohonan SSM','Subject':'Subjek','Submission and follow-up guidelines':'Garis panduan penghantaran dan susulan','Template saved':'Templat disimpan','Ticket':'Tiket',
 'Ticket ID and requester are always shown':'ID Tiket dan pemohon sentiasa dipaparkan','Tickets refreshed':'Tiket dikemas kini',
 'Tickets, % within TPOR, average turnaround and overdue tickets for the report period. Nothing to set':'Tiket, % dalam TPOR, purata tempoh selesai dan tiket lewat tempoh bagi tempoh laporan. Tiada apa untuk ditetapkan',
 'TPOR duration (working days)':'Tempoh TPOR (hari bekerja)','TPOR duration in working days':'Tempoh TPOR dalam hari bekerja','TPOR must be a positive whole number':'TPOR mesti nombor bulat positif',
 'TPOR policies':'Polisi TPOR','TPOR settings saved':'Tetapan TPOR disimpan','Try again':'Cuba lagi','Type at least 2 letters':'Taip sekurang-kurangnya 2 huruf',
 'Log a request received by phone, WhatsApp, email, walk-in or letter. Requesters can also use the':'Rekod permohonan yang diterima melalui telefon, WhatsApp, e-mel, hadir sendiri atau surat. Pemohon juga boleh menggunakan',
 'View the page as':'Lihat halaman sebagai','WhatsApp messages':'Mesej WhatsApp','WhatsApp through MNS':'WhatsApp melalui MNS','Working days':'Hari bekerja','You\'re viewing the page as':'Anda melihat halaman sebagai',
 'Email messages':'Mesej e-mel','Holidays':'Cuti','Name':'Nama','Date':'Tarikh','Actions':'Tindakan','Yes':'Ya','No':'Tidak','Save':'Simpan','Delete':'Padam','Back':'Kembali',
};
for(const k in FORM){const c=k.replace(/[\s.:…]+$/,'');if(!Object.prototype.hasOwnProperty.call(D,c))D[c]=FORM[k].replace(/[\s.:…]+$/,'')}
const MONS=Object.keys(MON).join('|'),DAYS=Object.keys(DY).join('|');
const pl=(n,w)=>n+' '+w;
const R=[
 [/^Good morning, (.+)$/,(m,a)=>'Selamat pagi, '+a],[/^Good afternoon, (.+)$/,(m,a)=>'Selamat petang, '+a],[/^Good evening, (.+)$/,(m,a)=>'Selamat malam, '+a],
 [/^Good (morning|afternoon|evening)$/,(m,a)=>({morning:'Selamat pagi',afternoon:'Selamat petang',evening:'Selamat malam'})[a]],
 [new RegExp('^('+Object.keys(DAY).join('|')+'), (.+)$'),(m,a,b)=>DAY[a]+', '+tc(b)],
 [new RegExp('^(\\d{1,2})(?:–(\\d{1,2}))? ('+MONS+')(?: (\\d{4}))?$'),(m,a,b,c,d)=>a+(b?'–'+b:'')+' '+MON[c]+(d?' '+d:'')],
 [new RegExp('^('+MONS+')–('+MONS+')$'),(m,a,b)=>MON[a]+'–'+MON[b]],
 [new RegExp('^('+DAYS+')(, ('+DAYS+'))*$'),m=>m.replace(new RegExp(DAYS,'g'),d=>DY[d])],
 [/^(\d+) overdue$/,(m,a)=>pl(a,'lewat tempoh')],[/^(\d+) due today$/,(m,a)=>pl(a,'tamat tempoh hari ini')],[/^(\d+) waiting to be assigned$/,(m,a)=>pl(a,'menunggu agihan')],
 [/^(\d+) active tickets?$/,(m,a)=>pl(a,'tiket aktif')],[/^You have (\d+) yourself$/,(m,a)=>'Anda sendiri ada '+a],
 [/^([\d.]+) working days?$/,(m,a)=>pl(a,'hari bekerja')],[/^([\d.]+) days?$/,(m,a)=>pl(a,'hari')],[/^(\d+) tickets?$/,(m,a)=>pl(a,'tiket')],
 [/^(\d+) active$/,(m,a)=>pl(a,'aktif')],[/^(\d+) resolved$/,(m,a)=>pl(a,'selesai')],[/^(\d+) Escalated$/,(m,a)=>pl(a,'Dirujuk')],
 [/^(\d+) active in total$/,(m,a)=>pl(a,'aktif kesemuanya')],[/^(\d+) tickets shown$/,(m,a)=>pl(a,'tiket dipaparkan')],
 [/^(\d+) tickets received this year so far$/,(m,a)=>a+' tiket diterima setakat ini tahun ini'],
 [/^(\d+) ?\/ ?(\d+) within TPOR$/,(m,a,b)=>a+'/'+b+' dalam TPOR'],[/^([\d.]+%) within TPOR$/,(m,a)=>a+' dalam TPOR'],
 [/^(\d+) \/ (\d+) resolved within TPOR$/,(m,a,b)=>a+' / '+b+' selesai dalam TPOR'],
 [/^(\d+) of (\d+)$/,(m,a,b)=>a+' daripada '+b],[/^(\d+) of (\d+) tickets in the report period are in this chart$/,(m,a,b)=>a+' daripada '+b+' tiket dalam tempoh laporan ada dalam carta ini'],
 [/^(\d+) items?$/,(m,a)=>pl(a,'item')],[/^(\d+) pages?$/,(m,a)=>pl(a,'halaman')],[/^(\d+) tickets in the period$/,(m,a)=>a+' tiket dalam tempoh'],[/^Top (\d+)$/,(m,a)=>a+' teratas'],
 [/^As of (.+)$/,(m,a)=>'Setakat '+tc(a)],[/^Received (.+)$/,(m,a)=>'Diterima '+tc(a)],[/^Age (\d+) working days?$/,(m,a)=>'Umur '+a+' hari bekerja'],
 [/^Avg turnaround: (.+)$/,(m,a)=>'Purata tempoh selesai: '+tc(a)],[/^TPOR: (.+)$/,(m,a)=>'TPOR: '+tc(a)],[/^IC: (.+)$/,(m,a)=>'KP: '+a],
 [/^TPOR: (\d+) working days \((.+)\)\. Open tickets show elapsed working days; resolved tickets show final turnaround$/,(m,a,b)=>'TPOR: '+a+' hari bekerja ('+tc(b)+'). Tiket aktif menunjukkan hari bekerja yang telah berlalu; tiket selesai menunjukkan tempoh akhir'],
 [/^Role for (.+)$/,(m,a)=>'Peranan untuk '+a],[/^View the page as (.+)$/,(m,a)=>'Lihat halaman sebagai '+a],
 [/^Show the (\d+) (overdue|urgent|high-priority) active tickets in All Tickets$/,(m,a,b)=>'Tunjuk '+a+' tiket aktif '+({overdue:'lewat tempoh',urgent:'segera','high-priority':'keutamaan tinggi'})[b]+' dalam Semua Tiket'],
 [/^(.+) \*$/,(m,a)=>tc(a)+' *'],[/^You're viewing the page as (.+)$/,(m,a)=>'Anda melihat halaman sebagai '+a],
 [/^No MESH account matches "(.+)"$/,(m,a)=>'Tiada akaun MESH yang sepadan dengan \u201c'+a+'\u201d'],[/^Loading (.+)$/,(m,a)=>'Memuatkan '+a],
 [/^Delete the saved report "(.+)"\?$/,(m,a)=>'Padam laporan simpanan \u201c'+a+'\u201d?'],
 [/^(.+) \(([^A-Za-z]+)\)$/,(m,a,b)=>tc(a)+' ('+b+')'],
];
function tc(core){
  if(Object.prototype.hasOwnProperty.call(D,core))return D[core];
  for(const [re,fn] of R){const m=core.match(re);if(m)return fn(...m)}
  if(core.includes(' · '))return core.split(' · ').map(tr).join(' · ');
  return core;
}
function tr(s){
  if(!s||!/[A-Za-z]/.test(s))return s;
  const m=s.match(/^([^A-Za-z0-9%]*)([\s\S]*?)([\s.:…⌄→,;·]*)$/);
  return m[1]+tc(m[2])+m[3];
}
/* Where the switches live. If the MESH header already has its own BM | EN or sun / moon switch (the live server), this page
   adds none and follows MESH's choice: dark mode from MESH's theme setting, language from <html lang>. Otherwise it puts its
   own pair next to the bell and remembers the choice on this device (language shared with the public form). */
const RIGHT=document.querySelector('#header .mesh-header-right');
const MESH_SWITCHES=!!RIGHT&&[...RIGHT.querySelectorAll('button,a,span')].some(e=>/^(BM|EN)$/.test((e.textContent||'').trim())||
  /theme|dark|light|gelap|cerah/i.test([e.getAttribute('aria-label'),e.getAttribute('title'),e.getAttribute('class'),e.id].join(' ')));
const OWN=!!RIGHT&&!MESH_SWITCHES;
function meshDark(){const h=document.documentElement,b=document.body||h;
  const v=[h.dataset.theme,h.dataset.bsTheme,h.dataset.meshTheme,b.dataset.theme,b.dataset.bsTheme,b.dataset.meshTheme].join(' ').toLowerCase()+' '+h.className+' '+b.className;
  return /\bdark\b|dark-mode|dark-theme|theme-dark/.test(v)}
let lang='en';
if(OWN){
  try{lang=localStorage.getItem(LANG_KEY)==='bm'?'bm':'en'}catch(e){}
  document.documentElement.dataset.ssmOwn='1';
  RIGHT.insertAdjacentHTML('afterbegin','<span class="ssm-hdr-lang" role="group" aria-label="Language / Bahasa"><button type="button" data-lang="bm" aria-pressed="false" lang="ms" title="Bahasa Melayu">BM</button><button type="button" data-lang="en" aria-pressed="true" lang="en" title="English">EN</button></span>'+
    '<button type="button" class="ssm-hdr-theme" id="ssmThemeBtn" aria-label="Switch to dark mode" title="Switch to dark mode"><svg class="moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z"/></svg><svg class="sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4.2"/><path d="M12 2.5v2.2M12 19.3v2.2M4.6 4.6l1.6 1.6M17.8 17.8l1.6 1.6M2.5 12h2.2M19.3 12h2.2M4.6 19.4l1.6-1.6M17.8 6.2l1.6-1.6"/></svg></button>');
}else{
  lang=/^(ms|bm)/i.test(document.documentElement.lang||'')?'bm':'en';
  const sync=()=>{const d=meshDark()?'dark':'light';if(document.documentElement.dataset.ssmTheme!==d)document.documentElement.dataset.ssmTheme=d};
  sync();const mo=new MutationObserver(sync);
  [document.documentElement,document.body].forEach(n=>mo.observe(n,{attributes:true,attributeFilter:['class','data-theme','data-bs-theme','data-mesh-theme']}));
}
const SKIP='script,style,textarea,[translate="no"],.rb-a4,.pvbar,.tpe-inbox,.tpe-phone';
const SKIPA='script,style,[translate="no"],.rb-a4,.pvbar,.tpe-inbox,.tpe-phone';
const ATTRS=['placeholder','aria-label','title'];
function roots(){return [document.getElementById('ssmDesk'),document.getElementById('ssmLayer')].filter(Boolean)}
function apply(){
  obs.disconnect();
  roots().forEach(root=>{
    const w=document.createTreeWalker(root,NodeFilter.SHOW_TEXT);let n;
    while((n=w.nextNode())){
      const p=n.parentElement;if(!p||p.closest(SKIP))continue;
      if(lang==='bm'){
        if(n.__bm!==undefined&&n.nodeValue===n.__bm)continue;   // already in BM
        n.__en=n.nodeValue;n.__bm=tr(n.nodeValue);if(n.__bm!==n.__en)n.nodeValue=n.__bm;
      }else if(n.__en!==undefined&&n.nodeValue===n.__bm){n.nodeValue=n.__en;n.__bm=undefined}
    }
    root.querySelectorAll('[placeholder],[aria-label],[title]').forEach(el=>{
      if(el.closest(SKIPA)||el.closest('.ssm-hdr-lang,.ssm-hdr-theme'))return;
      const st=el.__tat||(el.__tat={});
      ATTRS.forEach(a=>{const v=el.getAttribute(a);if(v==null)return;const s=st[a];
        if(lang==='bm'){if(s&&v===s.bm)return;const bm=tr(v);st[a]={en:v,bm};if(bm!==v)el.setAttribute(a,bm)}
        else if(s&&v===s.bm){el.setAttribute(a,s.en);delete st[a]}});
    });
  });
  if(OWN)document.documentElement.lang=lang==='bm'?'ms':'en';
  document.querySelectorAll('.ssm-hdr-lang button').forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.lang===lang)));
  themeLabel();
  obs.observe(document.body,{subtree:true,childList:true,characterData:true,attributes:true,attributeFilter:ATTRS});
}
const obs=new MutationObserver(()=>{if(lang==='bm')apply()});
document.addEventListener('click',e=>{const b=e.target.closest('.ssm-hdr-lang button');if(!b||b.dataset.lang===lang)return;
  lang=b.dataset.lang;try{localStorage.setItem(LANG_KEY,lang)}catch(e){}apply()});
// theme
function theme(){return document.documentElement.dataset.ssmTheme==='dark'?'dark':'light'}
function themeLabel(){const b=document.getElementById('ssmThemeBtn');if(!b)return;const d=theme()==='dark';
  const l=lang==='bm'?(d?'Tukar ke mod cerah':'Tukar ke mod gelap'):(d?'Switch to light mode':'Switch to dark mode');b.setAttribute('aria-label',l);b.title=l}
document.addEventListener('click',e=>{if(!e.target.closest('#ssmThemeBtn'))return;const next=theme()==='dark'?'light':'dark';
  document.documentElement.dataset.ssmTheme=next;try{localStorage.setItem(THEME_KEY,next)}catch(e){}themeLabel()});
// Pop-up questions (Delete this report? and so on) follow the language too
const oc=window.confirm.bind(window),oa=window.alert.bind(window);
window.confirm=m=>oc(lang==='bm'?tr(String(m)):m);window.alert=m=>oa(lang==='bm'?tr(String(m)):m);
window.ssmLang={tr,apply,get lang(){return lang}};
apply();
})();
</script>
@endverbatim
@endsection