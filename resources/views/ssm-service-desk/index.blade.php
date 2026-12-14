{{-- SSM Service Desk: officer screens (Overview, All Tickets, ticket drawer, New ticket, Settings), built from the Figma file "SSM Requests (Copy)".
     Shown inside the MESH layout (layouts.app-all: MESH sidebar, header and footer), with Overview / All Tickets / Settings as tabs under the header.
     Data comes from the JSON API in SsmServiceDeskController (routes under /ssm-service-desk/api). Linked from the Super Admin dashboard (Support Requests). --}}
@extends('layouts.app-all')

@section('title', 'SSM Service Desk · MESH')

@section('content')
@php
  $ssmDeskConfig = [
      'api' => url('/ssm-service-desk/api'),
      'csrf' => csrf_token(),
      'formUrl' => route('ssm-service-desk.form'),
      'templateUrl' => asset('files/ssm-service-desk/Appraisal_List_Template.xlsx'),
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
.ssm .dgrid label{font-size:13px;color:var(--mut)}
.ssm .sec{padding:18px 0}
.ssm .sec h3{margin-bottom:10px}
.ssm .file{display:flex;justify-content:space-between;border:1px solid var(--line);background:var(--soft);border-radius:7px;padding:10px 12px;font-size:13px;color:var(--ac)}
.ssm .cmt{font-size:13px;margin-bottom:10px}.ssm .cmt small{color:var(--mut);display:block}
.ssm .act{display:grid;grid-template-columns:110px 1fr;gap:12px;padding:16px 0;border-bottom:1px solid var(--line)}
.ssm .act time{font-size:12px;color:var(--ac)}.ssm .act p{margin:4px 0 0;font-size:13px;color:var(--mut)}
.ssm .dfoot{position:sticky;bottom:0;background:var(--panel);border-top:1px solid var(--line);padding:14px 0;margin-top:auto;display:flex;justify-content:space-between;gap:10px}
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
.ssm .tabbar{display:flex;align-items:center;gap:16px;flex-wrap:wrap;background:var(--panel);border:1px solid var(--line);border-radius:10px;padding:0 12px 0 8px;margin-bottom:4px}
.ssm nav.tabs{display:flex;gap:4px;margin:0}
.ssm nav.tabs a{padding:15px 14px 12px;border-radius:0;border-bottom:3px solid transparent;color:var(--mut);font-weight:500;font-size:14px;text-decoration:none;background:none}
.ssm nav.tabs a:hover{color:var(--ink)}
.ssm nav.tabs a.on{background:none;color:var(--ac);font-weight:600;border-bottom-color:var(--yellow)}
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
</style>
<div class="ssm" id="ssmDesk" style="flex:0 0 100%;max-width:100%">
  <div class="tabbar">
    <nav class="tabs" aria-label="SSM Service Desk"><a href="#overview" data-r="overview">Overview</a><a href="#tickets" data-r="tickets">All Tickets</a><a href="#admin-settings" data-r="admin-settings">Settings</a></nav>
  </div>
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
<script>window.SSM_DESK = @json($ssmDeskConfig);</script>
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
const S={list:'list',q:'',fStatus:'',fPrio:'',fTpor:'',sort:'id',group:'',showRes:false,officers:new Set(),
  cols:{type:1,officer:1,priority:1,status:1,recv:1,res:1,days:1,tpor:1,deadline:1,channel:1},stab:'members'};
try{const v=JSON.parse(localStorage.getItem('ssm-view')||'{}');if(v.list)S.list=v.list;if(v.cols)Object.assign(S.cols,v.cols);if(v.showRes)S.showRes=true}catch(e){}
const saveView=()=>{try{localStorage.setItem('ssm-view',JSON.stringify({list:S.list,cols:S.cols,showRes:S.showRes}))}catch(e){}};

/* ---------- DATA ---------- */
let T=[],SET={tpor_duration:3,working_days:[1,2,3,4,6],holidays:[],members:[],templates:[],is_admin:false,me:null},CAT={types:{},channels:[],positions:[],departments:[]};
const ADMIN=()=>!!SET.is_admin;const ME=()=>SET.me;
const MEMBERS=()=>SET.members.filter(m=>m.is_active);
const OFFICERS=()=>MEMBERS().map(m=>m.name);
async function api(path,opt={}){const h={'Accept':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN':CFG.csrf||''};let body=opt.body;
  if(body&&!(body instanceof FormData)){h['Content-Type']='application/json';body=JSON.stringify(body)}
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
async function loadTickets(){const j=await api('/tickets?show_resolved=1');T=j.tickets.map(mapTicket)}
async function loadSettings(){SET=await api('/settings')}
const canEdit=t=>ADMIN()||(ME()&&t.officerId===ME().id);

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
const offName=o=>ME()&&o===ME().name?'Me':o;
function filtered(){const q=S.q.toLowerCase();let a=T.filter(t=>(S.showRes||t.status!=='Resolved')&&(!S.fStatus||t.status===S.fStatus)&&(!S.fPrio||t.priority===S.fPrio)&&(!S.fTpor||t.tp.tpor===S.fTpor)&&(!S.officers.size||S.officers.has(t.officer))&&(!q||[t.id,t.name,t.unit,t.type,t.officer,t.channel].join(' ').toLowerCase().includes(q)));
  const k=S.sort;a.sort((x,y)=>k==='recv-asc'?x.recv-y.recv:k==='prio'?PR[x.priority]-PR[y.priority]:k==='deadline'?x.tp.dl-y.tp.dl:k==='id'?y.key-x.key:y.recv-x.recv||y.key-x.key);return a}
function stats(){const res=T.filter(t=>t.status==='Resolved'),act=T.filter(t=>t.status!=='Resolved');const oi=act.filter(t=>t.status!=='Escalated').length,esc_=act.length-oi;
  const within=res.filter(t=>t.tp.tpor==='Within TPOR').length;const avg=res.length?res.reduce((s,t)=>s+t.tp.days,0)/res.length:0;
  return{total:T.length,res:res.length,act:act.length,oi,esc:esc_,within,avg,pct:res.length?within/res.length*100:0}}
function rowHtml(t){const c=t.tp,C=S.cols;return `<tr class="t" data-id="${esc(t.id)}" tabindex="0"><td><span class="id">${esc(t.id)}</span></td><td><div class="n">${esc(t.name)}</div><div class="u">${esc(t.unit)}</div></td>`+
  (C.type?`<td>${esc(t.type)}</td>`:'')+(C.officer?`<td>${esc(offName(t.officer))}</td>`:'')+(C.priority?`<td>${pill('p-'+t.priority,t.priority)}</td>`:'')+(C.status?`<td>${pill(sCls(t.status),t.status)}</td>`:'')+
  (C.recv?`<td>${fd(t.recv)}</td>`:'')+(C.res?`<td>${fd(t.res)}</td>`:'')+(C.days?`<td>${esc(c.daysTxt)}</td>`:'')+(C.tpor?`<td>${pill(c.cls,c.tpor)}</td>`:'')+(C.deadline?`<td>${fd(c.dl)}</td>`:'')+(C.channel?`<td>${esc(t.channel)}</td>`:'')+'</tr>'}
function tickets(){const s=stats();const a=filtered();const ncol=2+Object.values(S.cols).filter(Boolean).length;
  const gk={status:'status',priority:'priority',officer:'officer',type:'type'}[S.group];let body='';
  if(!T.length)body=`<tr><td colspan="${ncol}"><div class="empty">No tickets yet. Requests submitted through the <a href="${esc(CFG.formUrl)}" target="_blank" rel="noopener">SSM Request Form</a> appear here.</div></td></tr>`;
  else if(!a.length)body=`<tr><td colspan="${ncol}"><div class="empty">No tickets match these filters.<br><br><button class="btn" id="clearAll">Clear filters</button></div></td></tr>`;
  else if(gk){const g={};a.forEach(t=>(g[t[gk]]=g[t[gk]]||[]).push(t));body=Object.entries(g).map(([k,v])=>`<tr class="grp"><td colspan="${ncol}">${esc(gk==='officer'?offName(k):k)} · ${v.length}</td></tr>`+v.map(rowHtml).join('')).join('')}
  else body=a.map(rowHtml).join('');
  const list=`<div class="scroll"><table><thead><tr><th>Ticket ID</th><th>Requester / unit</th>${COLS.filter(c=>S.cols[c[0]]).map(c=>`<th>${c[1]}</th>`).join('')}</tr></thead><tbody>${body}</tbody></table></div>`;
  const cols=(S.showRes?STATUSES:STATUSES.slice(0,3));
  const board=`<div class="board" style="grid-template-columns:repeat(${cols.length},minmax(240px,1fr))">${cols.map(st=>{const v=a.filter(t=>t.status===st);return `<div class="col"><header>${pill(sCls(st),st)}<span>${v.length}</span></header>${v.map(t=>{const c=t.tp;return `<button class="tk" data-id="${esc(t.id)}"><span class="id">${esc(t.id)}</span><b>${esc(t.type)}</b><span class="m">${esc(t.name)}</span><div class="hrow" style="margin:10px 0 6px">${pill('p-'+t.priority,t.priority)}<span class="m">${esc(offName(t.officer))} · ${esc(c.daysTxt.replace('elapsed','wd elapsed'))}<br><span class="pill ${c.cls}" style="padding:0;background:none">${esc(c.tpor)}</span></span></div><span class="m">Received ${sd(t.recv)}</span></button>`}).join('')||'<p class="m" style="text-align:center;padding:20px 0">No tickets</p>'}</div>`}).join('')}</div>`;
  const offLabel=S.officers.size?[...S.officers].slice(0,2).map(offName).join(', ')+(S.officers.size>2?' +'+(S.officers.size-2):''):'Officer';
  view.innerHTML=`<div class="top"><div><h1>All Tickets</h1><p class="sub">Every request. One organised workspace.</p></div><div class="hrow"><button class="btn" id="exp">↥ Export</button><a class="btn p" href="#new-ticket">+ New ticket</a></div></div>
  <div class="kpis"><div class="card kpi"><small>Total tickets</small><b>${s.total}</b><span class="g">${s.act} active · ${s.res} resolved</span></div>
  <div class="card kpi"><small>Open &amp; In Progress</small><b>${s.oi}</b><span>${s.esc} Escalated · ${s.act} active in total</span></div>
  <div class="card kpi"><small>Resolved</small><b>${s.res}</b><span>Avg turnaround: ${s.avg.toFixed(1)} working days</span></div>
  <div class="card kpi"><small>Within TPOR</small><b class="a">${s.pct.toFixed(1)}%</b><span class="g">${s.within} / ${s.res} resolved within TPOR</span></div></div>
  <div class="card"><div class="wsbar"><button class="btn ${S.list==='list'?'on':''}" data-v="list">☷ List view</button><button class="btn ${S.list==='board'?'on':''}" data-v="board">▥ Board view</button><span class="sub" style="margin:0 0 0 14px">${S.fStatus||S.fPrio||S.fTpor||S.q||S.officers.size?'Filtered requests':'All requests'}</span><button class="btn" id="reload" style="margin:0 0 0 auto" title="Load the latest tickets">↻ Refresh</button></div>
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
    p.querySelectorAll('[data-k]').forEach(i=>i.onchange=()=>{S.cols[i.dataset.k]=i.checked?1:0;saveView();tickets()})}}

/* ---------- TICKET DRAWER ---------- */
let cur=null,dtab='details',busy=false;
const closeDrawer=()=>{$('#drawer').classList.remove('on');$('#scrim').classList.remove('on');cur=null};
$('#scrim').onclick=closeDrawer;
async function openTicket(id,tab){const t=T.find(x=>x.id===id);if(!t)return;dtab=tab||'details';
  $('#drawer').innerHTML='<p class="sub" style="padding:24px">Loading '+esc(id)+'…</p>';$('#drawer').classList.add('on');$('#scrim').classList.add('on');
  try{cur=await api('/tickets/'+t.key);drawer();$('#drawer').focus()}catch(e){closeDrawer();fail(e)}}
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
  <div class="dgrid"><label for="dO">Assigned officer</label>${sel('dO',officerOpts,x.assignee?x.assignee.id:'',!ADMIN()||res)}<label for="dP">Priority</label>${sel('dP',PRIOS.map(p=>[p,p]),t.priority,!edit||res)}<label for="dS">Status</label>${sel('dS',STATUSES.map(s=>[s,s]),t.status,!edit)}<label>TPOR deadline</label><span>${fd(c.dl)}</span></div>
  ${edit?'':`<p class="note">${ADMIN()?'':'Only the assigned officer or an administrator can change this ticket.'}</p>`}
  <div class="sec"><h3>Request description</h3>${who}<div style="color:var(--mut);font-size:13px;display:grid;gap:4px">${desc}</div>${files}</div>
  <div class="sec"><h3>Internal comments</h3>${(x.comments||[]).map(m=>{const d=new Date(m.created_at);return `<div class="cmt"><small>${esc(m.author_name)} · ${sd(d)}, ${hm(d)}</small>${esc(m.body)}</div>`}).join('')||'<p class="sub">No comments yet.</p>'}<form id="cf" class="hrow" style="flex-wrap:nowrap"><input type="text" id="ci" placeholder="Write an internal comment…" aria-label="Internal comment"><button class="btn" aria-label="Post comment">↗</button></form></div>
  <div class="sec"><h3>Resolution notes</h3><textarea id="rn" placeholder="Record the action taken before resolving this ticket." ${res||!edit?'readonly':''}>${esc(x.resolution_notes||'')}</textarea>
  <p class="note" style="color:var(--${c.cls==='t-ok'?'grn':c.cls==='t-due'?'amb':'red'})">TPOR: ${esc(c.tpor)}${c.tpor==='On Track'?' · due '+fd(c.dl):''}</p></div>`;
  const act=`<div class="sec" style="padding-top:0"><h2>Complete activity history</h2><p class="sub">Every change, in chronological order.</p>${(x.activity||[]).map(l=>{const d=new Date(l.created_at);return `<div class="act"><time>${sd(d)} · ${hm(d)}</time><div><h3>${esc(l.event)}</h3><p>${esc(l.description||'')}</p></div></div>`}).join('')}</div>`;
  $('#drawer').innerHTML=`<div class="top"><span class="id" style="font-weight:600">${esc(t.id)}</span><button class="btn" id="dx" aria-label="Close">×</button></div><h1 style="font-size:24px;margin-top:8px">${esc(t.title)}</h1><p class="sub">${esc(t.type)} · Received ${fd(t.recv)} · ${age} · ${esc(t.channel)}</p>
  <div class="hrow" style="margin:16px 0 20px"><button class="btn ${dtab==='details'?'on':''}" data-t="details" style="min-width:90px">Details</button><button class="btn ${dtab==='activity'?'on':''}" data-t="activity" style="min-width:90px">Activity</button></div>
  ${dtab==='details'?det:act}<div class="dfoot"><button class="btn" data-pop id="more">More actions ⌄</button>${!edit?'':res?`<button class="btn" id="reo">Reopen ticket</button>`:`<button class="btn p" id="mr" style="min-width:170px;justify-content:center">Mark as resolved</button>`}</div>`;
  const d=$('#drawer');d.tabIndex=-1;$('#dx').onclick=closeDrawer;d.querySelectorAll('[data-t]').forEach(b=>b.onclick=()=>{dtab=b.dataset.t;drawer()});
  const dO=$('#dO');if(dO)dO.onchange=()=>save({assigned_member_id:dO.value?+dO.value:null},dO.value?'Assigned to '+dO.options[dO.selectedIndex].text:'Ticket unassigned');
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
const refresh=()=>{const r=route();if(r==='tickets')tickets();else if(r==='overview')overview()};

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
function settings(){const tab=S.stab,adm=ADMIN(),dis=adm?'':'disabled';let body='';
  if(tab==='members')body=`<div class="top"><div><h2>Members &amp; roles</h2><p class="sub">Control who can manage, assign and resolve requests. A member added with their MESH email is linked to their account, so "Me" and their permissions work.</p></div>${adm?'<button class="btn p" id="inv">+ Add member</button>':''}</div><div id="invf"></div>
   <div style="margin-top:16px;max-height:420px;overflow:auto">${SET.members.length?SET.members.map(m=>`<div class="mem"><div><b style="font-weight:500">${esc(m.name)}${ME()&&ME().id===m.id?' (you)':''}</b><small>${esc(m.email||'No email')} · ${m.user_id?'Linked to MESH account':'Not linked to a MESH account'}</small></div><select data-m="${m.id}" aria-label="Role for ${esc(m.name)}" ${dis}><option value="admin" ${m.role==='admin'?'selected':''}>Admin</option><option value="member" ${m.role==='member'?'selected':''}>Member</option></select><button class="btn" data-act="${m.id}" ${dis} style="color:var(--${m.is_active?'grn':'mut'})">${m.is_active?'Active':'Inactive'}</button></div>`).join(''):'<p class="sub">No members yet. Add the SSM officers who handle requests.</p>'}</div>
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
   <div style="margin-top:8px">${SET.templates.map((t,i)=>editTpl===i?`<div class="tpl" style="display:block"><h3>${esc(t.name)}</h3><label class="sub" for="ts">Subject</label><input type="text" id="ts" value="${esc(t.subject)}"><label class="sub" for="tb">Message</label><textarea id="tb" rows="12">${esc(t.body)}</textarea><p class="note">Placeholders: {{ticket_id}}, {{requester_name}}, {{request_type}}, {{received_date}}, {{tpor_deadline}}, {{status}}</p><div class="hrow" style="margin-top:10px"><button class="btn p" id="tsv">Save template</button><button class="btn" id="tcx">Cancel</button></div></div>`:`<div class="tpl"><div><h3>${esc(t.name)}</h3>${esc(t.subject)}<small>${t.is_active?'Automatic · To requester':'Off · Not sent'}</small></div>${adm?`<div class="hrow"><button class="btn" data-on="${i}" aria-pressed="${!!t.is_active}" style="color:var(--${t.is_active?'grn':'mut'})">${t.is_active?'On':'Off'}</button><button class="btn soft" data-e="${i}" style="min-width:64px;justify-content:center">Edit</button></div>`:''}</div>`).join('')}</div>`;}
  view.innerHTML=`<h1>Settings</h1><p class="sub">Manage your workspace, access and service standards.</p><div class="card" style="margin-top:24px"><div class="stabs">${[['members','Members & Roles'],['tpor','TPOR Policies'],['templates','Templates']].map(([k,l])=>`<button class="btn ${tab===k?'on':''}" data-s="${k}">${l}</button>`).join('')}</div><div style="padding:8px 18px 22px">${body}</div></div>`;
  view.querySelectorAll('[data-s]').forEach(b=>b.onclick=()=>{S.stab=b.dataset.s;editTpl=-1;holDraft=null;settings()});
  const member=async(id,body,msg)=>{try{await api('/members/'+id,{method:'PATCH',body});await loadSettings();settings();toast(msg)}catch(e){fail(e);settings()}};
  view.querySelectorAll('[data-m]').forEach(s=>s.onchange=()=>member(s.dataset.m,{role:s.value},'Role updated'));
  view.querySelectorAll('[data-act]').forEach(b=>b.onclick=()=>{const m=SET.members.find(x=>String(x.id)===b.dataset.act);member(m.id,{is_active:!m.is_active},m.name+(m.is_active?' deactivated':' activated'))});
  const inv=$('#inv');if(inv)inv.onclick=()=>{$('#invf').innerHTML=`<form class="card" id="ivf" style="padding:14px;margin-top:14px;display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;align-items:end"><div><label class="sub" for="ivn">Name</label><input type="text" id="ivn" required></div><div><label class="sub" for="ive">MESH email</label><input type="email" id="ive"></div><div><label class="sub" for="ivr">Role</label><select id="ivr"><option value="member">Member</option><option value="admin">Admin</option></select></div><button class="btn p" style="min-height:42px">Add member</button></form>`;$('#ivn').focus();
    $('#ivf').onsubmit=async e=>{e.preventDefault();const n=$('#ivn').value.trim(),m=$('#ive').value.trim();if(!n)return toast('Enter a name');if(m&&!/^\S+@\S+\.\S+$/.test(m))return toast('Enter a valid email');
      try{const r=await api('/members',{method:'POST',body:{name:n,email:m||null,role:$('#ivr').value}});await loadSettings();settings();toast(n+' added'+(r.user_id?' and linked to their MESH account':''))}catch(er){fail(er)}}};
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
  const tsv=$('#tsv');if(tsv){tsv.onclick=async()=>{const t=SET.templates[editTpl];try{await api('/templates/'+t.id,{method:'PATCH',body:{subject:$('#ts').value,body:$('#tb').value}});await loadSettings();editTpl=-1;settings();toast('Template saved')}catch(e){fail(e)}};$('#tcx').onclick=()=>{editTpl=-1;settings()}}}

/* ---------- OVERVIEW ---------- */
const OV={range:'this-month',type:'',officer:'',status:''};
const RANGES=[['this-month','This month'],['last-30','Last 30 days'],['this-year','This year'],['all','All time']];
function rangeStart(r){const d=today();if(r==='this-month')return new Date(d.getFullYear(),d.getMonth(),1);if(r==='last-30'){d.setDate(d.getDate()-29);return d}if(r==='this-year')return new Date(d.getFullYear(),0,1);return null}
function lineChart(el,labels,series){const draw=()=>{const W=el.clientWidth,H=el.clientHeight;if(!W)return;const p={l:30,r:16,t:16,b:26};const mx=Math.ceil(Math.max(...series.flatMap(s=>s.v),4)/5)*5;
  const x=i=>p.l+(labels.length===1?0:i*(W-p.l-p.r)/(labels.length-1)),y=v=>p.t+(H-p.t-p.b)*(1-v/mx);let g='';
  for(let k=0;k<=4;k++){const v=mx*k/4;g+=`<line x1="${p.l}" x2="${W-p.r}" y1="${y(v)}" y2="${y(v)}" stroke="var(--line)"/>`+(W>420||k%2===0?`<text x="${p.l-8}" y="${y(v)+4}" text-anchor="end" font-size="11" fill="var(--mut)">${Math.round(v)}</text>`:'')}
  labels.forEach((l,i)=>{if(W<520&&labels.length>6&&i%2)return;g+=`<text x="${x(i)}" y="${H-6}" text-anchor="${i===0?'start':i===labels.length-1?'end':'middle'}" font-size="11" fill="var(--mut)">${esc(l)}</text>`});
  series.forEach((s,si)=>{g+=`<polyline fill="none" stroke="${s.c}" stroke-width="2" points="${s.v.map((v,i)=>x(i)+','+y(v)).join(' ')}"/>`+s.v.map((v,i)=>`<circle cx="${x(i)}" cy="${y(v)}" r="3.5" fill="${s.hollow?'var(--panel)':s.c}" stroke="${s.c}" stroke-width="1.5"/>`+(v?`<text x="${x(i)+(i===s.v.length-1?-4:0)}" y="${y(v)+(si&&y(v)+15<H-p.b-4?15:-8)}" text-anchor="${i===s.v.length-1?'end':'middle'}" font-size="11" fill="${s.c}">${v}</text>`:'')).join('')});
  el.innerHTML=`<svg width="${W}" height="${H}" viewBox="0 0 ${W} ${H}" role="img" aria-label="${esc(series.map(s=>s.n+': '+s.v.join(', ')).join('; '))}">${g}</svg>`};
  draw();new ResizeObserver(draw).observe(el.parentNode)}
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
  const types=Object.values(CAT.types).map(v=>v.label);
  const tc=types.map(k=>[k,D.filter(t=>t.type===k)]);const mxT=Math.max(1,...tc.map(x=>x[1].length));
  const chans=CAT.channels.map(c=>[c,D.filter(t=>t.channel===c).length]).filter(c=>c[1]);
  const ccol=['#6657a5','#9b8fd0','#b9b0de','#ddd8f0','#8aa0c8','#c4a7e0'];let acc=0;const R=60,C=2*Math.PI*R;
  const donut=`<svg width="170" height="170" viewBox="0 0 170 170" role="img" aria-label="Tickets by channel"><circle cx="85" cy="85" r="${R}" fill="none" stroke="var(--line)" stroke-width="30"/><g transform="rotate(-90 85 85)">${chans.map(([c,n],i)=>{const len=D.length?n/D.length*C:0;const s=`<circle cx="85" cy="85" r="${R}" fill="none" stroke="${ccol[i%ccol.length]}" stroke-width="30" stroke-dasharray="${len} ${C-len}" stroke-dashoffset="${-acc}"/>`;acc+=len;return s}).join('')}</g><text x="85" y="88" text-anchor="middle" font-size="24" font-weight="600" fill="var(--ink)">${D.length}</text><text x="85" y="106" text-anchor="middle" font-size="11" fill="var(--mut)">tickets</text></svg>`;
  const team=OFFICERS().concat('Unassigned').map(o=>{const a=act.filter(t=>t.officer===o);return `<div class="card"><h3>${esc(offName(o))}</h3><span class="sub" style="font-size:12px">${o==='Unassigned'?'Awaiting assignment':(SET.members.find(m=>m.name===o)||{}).role==='admin'?'Admin':'Service officer'}</span><div style="margin-top:10px;display:flex;align-items:center"><span class="big">${a.length}</span><span class="sub" style="margin:0;font-size:12px">active tickets</span></div><div class="tri"><span>High<b>${a.filter(t=>t.priority==='High').length}</b></span><span>Urgent<b>${a.filter(t=>t.priority==='Urgent').length}</b></span><span>Overdue<b>${a.filter(t=>t.tp.tpor==='Overdue').length}</b></span></div></div>`}).join('');
  const offT=OFFICERS().filter(o=>D.some(t=>t.officer===o)).map(o=>{const r=res.filter(t=>t.officer===o);const av=r.length?(r.reduce((a,t)=>a+t.tp.days,0)/r.length).toFixed(1):'—';const w=r.length?(r.filter(t=>t.tp.tpor==='Within TPOR').length/r.length*100).toFixed(1)+'%':'—';return `<tr><td>${esc(offName(o))}</td><td class="r id">${r.length}</td><td class="r id">${av}</td><td class="r id">${w}</td></tr>`}).join('');
  const sel=(k,ph,arr)=>`<select data-ov="${k}" aria-label="${ph}">${ph?`<option value="">${ph}</option>`:''}${arr.map(a=>{const[v,l]=Array.isArray(a)?a:[a,a];return `<option value="${esc(v)}" ${OV[k]===v?'selected':''}>${esc(l)}</option>`}).join('')}</select>`;
  const rangeLabel=RANGES.find(r=>r[0]===OV.range)[1];
  view.innerHTML=`<div class="top"><div><h1>SSM Overview</h1><p class="sub">${rangeLabel} · ${D.length} ticket${D.length===1?'':'s'} · TPOR: ${SET.tpor_duration} working days · ${dayNames()} · As of ${fd(t0)}</p></div><button class="btn" id="ovx">↥ Copy report summary</button></div>
  <div class="ov-f">${sel('range','',RANGES)}${sel('type','All request types',types)}${sel('officer','All officers',OFFICERS().concat('Unassigned'))}${sel('status','All statuses',STATUSES)}${OV.type||OV.officer||OV.status?'<button class="btn" id="ovc">Clear</button>':''}</div>
  <div class="kpis kpi7" style="margin-top:0"><div class="card kpi"><small>Within TPOR</small><b class="a">${res.length?(within/res.length*100).toFixed(1):'0.0'}%</b><span>${within}/${res.length} within TPOR</span></div>${[['Total tickets',D.length],['Open',cnt('Open')],['In Progress',cnt('In Progress')],['Escalated',cnt('Escalated')],['Resolved',res.length]].map(([l,v])=>`<div class="card kpi"><small>${l}</small><b>${v}</b></div>`).join('')}<div class="card kpi"><small>Avg. turnaround</small><b>${avg.toFixed(1)} days</b></div></div>
  <div class="card attn"><h3>Requires attention</h3>${[['prio','High','p-High',high,'high-priority'],['prio','Urgent','p-Urgent',urg,'urgent'],['tpor','Overdue','t-late',over,'overdue']].map(([k,v,c,n,w])=>`<button type="button" class="go" data-attn="${k}" data-val="${v}" aria-label="Show the ${n} ${w} active ticket${n===1?'':'s'} in All Tickets"><span class="cnt ${c}">${n}</span>${v}<span class="arr" aria-hidden="true">→</span></button>`).join('')}<a class="btn" href="#tickets" style="margin-left:auto">View all tickets →</a></div>
  <div class="card chart"><div class="top"><div><h3>Monthly ticket trends</h3><p class="sub" style="font-size:12px;margin-top:2px">${year} · Jan–${MON[t0.getMonth()]} · received and resolved per month</p></div><div class="leg"><span><i style="background:var(--ac)"></i>Received</span><span><i style="background:var(--grn)"></i>Resolved</span></div></div><div class="fig"><div id="ch1" style="position:absolute;inset:0"></div></div></div>
  <div class="two"><div class="card chart"><div class="top"><h3>Received vs resolved</h3><div class="leg"><span><i style="background:var(--ac)"></i>Received</span><span><i style="background:var(--grn)"></i>Resolved</span></div></div><div class="fig" style="min-height:200px"><div id="ch2" style="position:absolute;inset:0"></div></div><p class="note">Last four weeks, Monday to Sunday</p></div>
  <div class="card chart"><h3 style="margin-bottom:10px">Tickets by request type</h3>${tc.map(([k,v])=>`<div class="bar"><span>${esc(k)}</span><div><i style="width:${v.length/mxT*100}%"></i></div><b>${v.length}</b></div>`).join('')}</div></div>
  <h2 style="margin:28px 0 0">Team workload</h2>${OFFICERS().length?'':'<p class="sub">No officers yet. Add them in Settings → Members &amp; Roles.</p>'}<div class="team">${team}</div>
  <h2>Detailed reporting</h2><div class="card chart" style="margin-top:12px"><h3>Request type and status</h3><p class="sub" style="font-size:12px">${D.length} tickets · ${rangeLabel.toLowerCase()}</p><div class="scroll"><table><thead><tr><th>Request type</th><th class="r">Total</th>${STATUSES.map(s=>`<th class="r">${s}</th>`).join('')}</tr></thead><tbody>${tc.map(([k,v])=>`<tr><td>${esc(k)}</td><td class="r"><b>${v.length}</b></td>${STATUSES.map(s=>`<td class="r">${v.filter(t=>t.status===s).length}</td>`).join('')}</tr>`).join('')}<tr><td><b>Total</b></td><td class="r"><b>${D.length}</b></td>${STATUSES.map(s=>`<td class="r"><b>${cnt(s)}</b></td>`).join('')}</tr></tbody></table></div></div>
  <div class="two"><div class="card chart"><h3 style="margin-bottom:12px">Tickets by communication channel</h3><div class="donut">${donut}<div>${chans.map(([c,n],i)=>`<div class="leg" style="margin:10px 0"><span style="color:var(--ink);min-width:80px"><i style="background:${ccol[i%ccol.length]}"></i>${esc(c)}</span><span>${n} · ${D.length?Math.round(n/D.length*100):0}%</span></div>`).join('')||'<p class="sub">No tickets in this selection</p>'}</div></div></div>
  <div class="card chart"><h3 style="margin-bottom:12px">Officer turnaround and TPOR</h3><div class="scroll"><table><thead><tr><th>Officer</th><th class="r">Resolved</th><th class="r">Avg days (wd)</th><th class="r">Within TPOR</th></tr></thead><tbody>${offT||'<tr><td colspan="4" class="sub">No officers in this selection</td></tr>'}</tbody></table></div></div></div>`;
  lineChart($('#ch1'),months,[{n:'Received',c:'var(--ac)',v:mRecv},{n:'Resolved',c:'var(--grn)',v:mRes}]);
  lineChart($('#ch2'),weeks.map(([A,B])=>`${A.getDate()}–${sd(B)}`),[{n:'Received',c:'var(--ac)',v:wk.map(w=>w[0]),hollow:1},{n:'Resolved',c:'var(--grn)',v:wk.map(w=>w[1]),hollow:1}]);
  view.querySelectorAll('[data-ov]').forEach(s=>s.onchange=()=>{OV[s.dataset.ov]=s.value;overview()});
  // Requires attention: open All Tickets filtered to the same active tickets (officer and status filters carry over)
  view.querySelectorAll('[data-attn]').forEach(b=>b.onclick=()=>{S.q='';S.fPrio='';S.fTpor='';S.fStatus=OV.status==='Resolved'?'':OV.status;S.showRes=false;S.group='';
    S.officers=OV.officer?new Set([OV.officer]):new Set();if(b.dataset.attn==='prio')S.fPrio=b.dataset.val;else S.fTpor=b.dataset.val;location.hash='#tickets'});const oc=$('#ovc');if(oc)oc.onclick=()=>{OV.type=OV.officer=OV.status='';overview()};
  $('#ovx').onclick=()=>{const txt=['SSM Overview · '+rangeLabel+' · As of '+fd(t0),`Total ${D.length} · Open ${cnt('Open')} · In Progress ${cnt('In Progress')} · Escalated ${cnt('Escalated')} · Resolved ${res.length}`,`Within TPOR ${within}/${res.length} · Avg turnaround ${avg.toFixed(1)} wd`,'',...tc.map(([k,v])=>k+': '+v.length)].join('\n');navigator.clipboard.writeText(txt).then(()=>toast('Report summary copied'),()=>toast('Copy was blocked by the browser'))}}

/* ---------- ROUTER ---------- */
/* Ticket alerts are in the MESH header bell (inc/announcement-bell, App\Support\SsmServiceDesk\BellAlerts); its links come here as ?ticket=SSM-1046#tickets */
function route(){const h=location.hash.slice(1);return['overview','tickets','new-ticket','admin-settings'].includes(h)?h:'tickets'}
function render(){closePop();const r=route();document.querySelectorAll('nav.tabs a').forEach(a=>a.classList.toggle('on',a.dataset.r===r||(r==='new-ticket'&&a.dataset.r==='tickets')));
  if(r==='overview')overview();else if(r==='new-ticket')newTicket();else if(r==='admin-settings')settings();else tickets();scrollTo(0,0)}
function openFromLink(){const id=new URLSearchParams(location.search).get('ticket');if(!id)return;history.replaceState(null,'',location.pathname+location.hash);if(T.some(t=>t.id===id))openTicket(id);else toast('Ticket '+id+' was not found')}
view.innerHTML='<p class="sub" style="padding:40px 0">Loading SSM Service Desk…</p>';
Promise.all([loadSettings(),loadTickets(),api('/catalog').then(c=>{CAT=c})]).then(()=>{addEventListener('hashchange',render);render();openFromLink()},e=>{view.innerHTML=`<div class="card" style="padding:24px;margin-top:24px"><h2>Could not load the Service Desk</h2><p class="sub">${esc(e.message)}</p><button class="btn p" onclick="location.reload()">Try again</button></div>`});
}
</script>
@endverbatim
@endsection