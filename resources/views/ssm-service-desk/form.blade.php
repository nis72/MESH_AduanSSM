<!DOCTYPE html>
<html lang="en" data-theme="light">
{{--
  SSM Request Form (public). Creates SSM Service Desk tickets. Controller: SsmServiceDeskFormController.
  Design: the new Aduan SSM look (dark network background, EN/BM switch, light/dark theme, white card).
  Content and fields: the "SSM Request UI" spec, via SsmRequestCatalog ($types). Section 03 is drawn by the script.
  Language: English is the source text; BM[] below holds the Malay for every string. Field values sent to the server
  stay in English whichever language is shown.
--}}
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>SSM Request Form</title>

  <link href="{{ asset('assets/img/logo.png') }}" rel="icon">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/vendors/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

  {{-- Apply the saved theme and language before the page paints --}}
  <script>
    try {
      document.documentElement.dataset.theme = localStorage.getItem('ssm-form-theme') || 'light';
      document.documentElement.lang = localStorage.getItem('ssm-form-lang') === 'bm' ? 'ms' : 'en';
    } catch (e) {}
  </script>

  <style>
    :root {
      --navy: #0b2a5b;
      --accent: #3b2fb0;
      --gold: #e6b10e;
      --card: #ffffff;
      --ink: #1d2433;
      --muted: #6b7280;
      --line: #e5e7eb;
      --field: #dbe8f7;
      --field-border: #9db6d6;
      --bar: #0b2a5b;
      --guide: #eef3fb;
      --out: #fff6e0;
      --out-ink: #7a5200;
    }
    [data-theme="dark"] {
      --navy: #c9d6ff;
      --card: #191735;
      --ink: #e7e8f2;
      --muted: #a3a6c2;
      --line: #2f2c57;
      --field: #24214a;
      --field-border: #4a4590;
      --bar: #2a2566;
      --guide: #221f47;
      --out: #3a2f14;
      --out-ink: #ffd36b;
    }

    html, body { min-height: 100%; }
    body {
      font-family: 'Poppins', system-ui, sans-serif;
      color: var(--ink);
      background:
        radial-gradient(1200px 700px at 12% 0%, rgba(70, 52, 190, .55), transparent 60%),
        radial-gradient(900px 600px at 95% 100%, rgba(150, 40, 110, .45), transparent 60%),
        linear-gradient(160deg, #110e33 0%, #1a1446 45%, #1d1240 100%);
      background-attachment: fixed;
    }
    /* Dot grid over the gradient */
    body::before {
      content: ""; position: fixed; inset: 0; pointer-events: none; z-index: 0;
      background-image: radial-gradient(rgba(255, 255, 255, .13) 1px, transparent 1.3px);
      background-size: 22px 22px;
    }
    #net { position: fixed; inset: 0; width: 100%; height: 100%; z-index: 0; pointer-events: none; }
    .page { position: relative; z-index: 1; max-width: 880px; margin: 0 auto; padding: 38px 16px 60px; }

    /* Top bar above the card */
    .topbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; min-height: 44px; }
    .back-btn { display: inline-flex; align-items: center; justify-content: center; width: 88px; height: 44px; border-radius: 8px;
      background: #0f2d56; color: #fff; font-size: 20px; text-decoration: none; box-shadow: 0 6px 18px rgba(0, 0, 0, .25); }
    .back-btn:hover { background: #163b6e; color: #fff; }
    .tools { display: flex; gap: 10px; margin-left: auto; }
    .lang { display: flex; background: #fff; border-radius: 10px; padding: 3px; gap: 2px; box-shadow: 0 6px 18px rgba(0, 0, 0, .25); }
    .lang button { border: 0; background: transparent; font-weight: 600; font-size: 12px; color: #4b5563; width: 34px; height: 32px; border-radius: 7px; }
    .lang button.on { background: var(--accent); color: #fff; }
    .theme-btn { width: 40px; height: 40px; border-radius: 10px; border: 0; background: #fff; color: #374151; font-size: 16px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, .25); }

    /* Card */
    .form-card { background: var(--card); border-radius: 16px; padding: 40px 36px 36px; box-shadow: 0 20px 50px rgba(0, 0, 0, .35); }
    /* Status Rujukan in MESH colours: the indigo and yellow of the MESH home page greeting (inc/home-greeting.blade.php) */
    .status-btn { display: inline-flex; align-items: center; gap: 7px; background: linear-gradient(120deg, #1f1c55, #312e81);
      border: 0; color: #fff; font-weight: 600; padding: 8px 16px; border-radius: 8px; box-shadow: 0 4px 12px rgba(31, 28, 85, .25); }
    .status-btn i { color: #f2c245; }
    .status-btn:hover, .status-btn:focus-visible { background: #f2c245; color: #1c1934; }
    .status-btn:hover i, .status-btn:focus-visible i { color: #1c1934; }
    /* dark card: the yellow keeps the button visible */
    [data-theme="dark"] .status-btn { background: #f2c245; color: #1c1934; }
    [data-theme="dark"] .status-btn i { color: #1c1934; }
    [data-theme="dark"] .status-btn:hover, [data-theme="dark"] .status-btn:focus-visible { background: #ffd666; }
    .logo { display: block; height: 72px; max-width: 100%; margin: 6px auto 0; object-fit: contain; }
    [data-theme="dark"] .logo { background: #fff; border-radius: 10px; padding: 6px 10px; height: 84px; }
    .title { text-align: center; font-weight: 700; font-size: 18px; letter-spacing: .3px; color: var(--navy); text-transform: uppercase; margin: 46px 0 4px; }
    .title-line { width: 46px; height: 3px; background: var(--gold); border-radius: 2px; margin: 0 auto 6px; }
    .subtitle { text-align: center; font-size: 12.5px; color: var(--muted); margin-bottom: 14px; }
    .divider { border-top: 1px solid var(--line); margin: 12px 0 18px; }

    /* Fields */
    .lbl { font-weight: 600; color: var(--navy); font-size: 15px; padding-top: 8px; }
    .req { color: #dc3545; }
    .form-control, .form-select {
      background-color: var(--field); border: 1px solid var(--field-border); border-radius: 8px; min-height: 46px;
      color: var(--ink); font-size: 15px;
    }
    .form-control::placeholder { color: #7b8aa3; }
    .form-control:focus, .form-select:focus { background-color: var(--field); color: var(--ink); border-color: var(--accent); box-shadow: 0 0 0 3px rgba(59, 47, 176, .2); }
    [data-theme="dark"] .form-select { background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23c9d6ff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e"); }
    [data-theme="dark"] input[type="date"] { color-scheme: dark; }
    .help-block { font-size: 13px; margin: 4px 0 0; }
    /* Searchable dropdowns (partials/search-select) */
    .ss-wrap { --ss-bg: var(--card); --ss-ink: var(--ink); --ss-line: var(--field-border); --ss-accent: var(--accent); --ss-mut: #7b8aa3; }
    .ss-toggle.form-select:focus { outline: none; }

    .bar { background: var(--bar); color: #fff; font-weight: 600; font-size: 15px; text-align: center; padding: 10px; border-radius: 8px; margin: 26px 0 18px; }
    .guide { background: var(--guide); border-left: 4px solid var(--accent); border-radius: 8px; padding: 12px 16px; font-size: 14px; margin: 4px 0 8px; }
    .guide b { display: block; color: var(--navy); margin-bottom: 4px; }
    .guide p { margin: 0 0 4px; }
    .out { background: var(--out); border-left: 4px solid var(--gold); border-radius: 8px; padding: 14px 16px; font-size: 14px; }
    .out .out-title { font-weight: 700; color: var(--out-ink); }
    .steps-box { background: var(--guide); border-radius: 10px; padding: 14px 18px; font-size: 13.5px; margin-bottom: 6px; }
    .steps-box ol { padding-left: 18px; margin: 6px 0; }
    .steps-box li { margin-bottom: 3px; }
    .steps-box .note { color: var(--muted); font-size: 12.5px; }

    .dropzone-box { display: block; border: 2px dashed var(--field-border); border-radius: 8px; padding: 14px; text-align: center; cursor: pointer; background: transparent; }
    .dropzone-box.has-files { border-color: var(--accent); }
    .dropzone-box input { display: block; margin: 8px auto 0; max-width: 100%; color: var(--ink); }
    .file-list, .form-text { font-size: 13px; color: var(--muted); }

    .captcha-numbers { display: flex; flex-wrap: wrap; gap: 10px; }
    .number-btn { width: 50px; height: 50px; font-size: 20px; border-radius: 8px; }
    .number-btn.active { background-color: var(--accent); border-color: var(--accent); color: #fff; }
    .captcha-q { color: #2563eb; font-style: italic; font-weight: 400; font-size: 14px; }
    [data-theme="dark"] .captcha-q { color: #93b4ff; }

    .privacy { background: var(--guide); border-radius: 8px; padding: 12px 16px; font-size: 13px; margin: 18px 0; }
    .privacy b { color: var(--navy); }
    .submit-btn { background: var(--accent); border: 0; min-width: 200px; padding: 11px 22px; font-weight: 600; border-radius: 8px; }
    .submit-btn:hover { background: #2f2593; }
    .radio-row label { color: var(--ink); }
    .alert { border-radius: 10px; }

    [data-theme="dark"] .modal-content { background: var(--card); color: var(--ink); }
    [data-theme="dark"] .btn-close { filter: invert(1); }

    @media (max-width: 575.98px) {
      .form-card { padding: 28px 18px; }
      .title { margin-top: 28px; }
    }
  </style>
</head>

<body>
<canvas id="net" aria-hidden="true"></canvas>

<div class="page">

  <div class="topbar">
    @auth
      <a href="{{ url('/servicesdashboard') }}" class="back-btn" aria-label="Back"><i class="bi bi-arrow-left"></i></a>
    @endauth
    <div class="tools">
      <div class="lang" role="group" aria-label="Language">
        <button type="button" data-lang="en">EN</button>
        <button type="button" data-lang="bm">BM</button>
      </div>
      <button type="button" class="theme-btn" id="themeBtn" aria-label="Switch light or dark theme"><i class="bi bi-sun"></i></button>
    </div>
  </div>

  <div class="form-card">

    <div class="d-flex justify-content-end">
      <button class="status-btn" type="button" data-bs-toggle="modal" data-bs-target="#statusModal"><i class="bi bi-search" aria-hidden="true"></i>Status Rujukan</button>
    </div>

    <img src="{{ asset('img/newmoelogo.png') }}" onerror="this.onerror=null;this.src='{{ asset('img/moe-logo-latest-compressed.png') }}'"
         class="logo" alt="Ministry of Education Brunei Darussalam">

    <h1 class="title" data-i18n="SSM Secretariat Support Ticket Form">SSM Secretariat Support Ticket Form</h1>
    <div class="title-line"></div>
    <div class="subtitle"><span>Unit Sumber Digital dan Inovasi (APD)</span> · <span data-i18n="Ministry of Education">Ministry of Education</span></div>

    @if (session('ssm_ticket_no'))
      <div class="alert alert-success">
        <b data-i18n="Your request has been received.">Your request has been received.</b><br>
        <span data-i18n="Ticket ID:">Ticket ID:</span> <b>{{ session('ssm_ticket_no') }}</b><br>
        <span data-i18n="Keep this Ticket ID and quote it when following up on your request.">Keep this Ticket ID and quote it when following up on your request.</span><br>
        <span data-i18n="A confirmation email with your Ticket ID has been sent to your email address.">A confirmation email with your Ticket ID has been sent to your email address.</span>
      </div>
    @endif
    @if (session('ssm_status'))
      <div class="alert alert-success">
        <span data-i18n="Ticket ID:">Ticket ID:</span> <b>{{ session('ssm_status')['ticket_no'] }}</b><br>
        <span data-i18n="Status:">Status:</span> <b data-i18n="{{ session('ssm_status')['status'] }}">{{ session('ssm_status')['status'] }}</b><br>
        <span data-i18n="Received:">Received:</span> {{ session('ssm_status')['received'] }}
      </div>
    @endif
    @if (session('ssm_status_error'))
      <div class="alert alert-danger" data-i18n="No request matches that Ticket ID and IC number.">{{ session('ssm_status_error') }}</div>
    @endif
    @if ($errors->any())
      <div class="alert alert-danger">
        <span data-i18n="Please check the form:">Please check the form:</span>
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="divider"></div>

    <form id="ssmForm" method="post" action="{{ route('ssm-service-desk.form.submit') }}" enctype="multipart/form-data" novalidate>
      @csrf

      <div class="row mb-3">
        <label for="request_type" class="col-sm-4 lbl"><span data-i18n="Request type">Request type</span>:</label>
        <div class="col-sm-8">
          <select name="request_type" id="request_type" class="form-select" required>
            <option value="" data-i18n="Select request type">Select request type</option>
            @foreach ($types as $key => $type)
              <option value="{{ $key }}" data-i18n="{{ $type['label'] }}" {{ old('request_type') === $key ? 'selected' : '' }}>{{ $type['label'] }}</option>
            @endforeach
          </select>
          {!! $errors->first('request_type', '<p class="help-block text-danger">:message</p>') !!}
        </div>
      </div>

      <div class="row mb-3" id="subRow" style="display: none;">
        <label for="subcategory" class="col-sm-4 lbl"><span data-i18n="Subcategory">Subcategory</span>: <span class="req">*</span></label>
        <div class="col-sm-8">
          <select name="subcategory" id="subcategory" class="form-select" required></select>
          {!! $errors->first('subcategory', '<p class="help-block text-danger">:message</p>') !!}
        </div>
      </div>

      <div id="guide"></div>

      {{-- Shown once a request type (handled by SSM) is chosen --}}
      <div id="formBody" style="display: none;">

        <div class="steps-box mt-3">
          <b data-i18n="Provide complete and accurate information to help us process your request efficiently.">Provide complete and accurate information to help us process your request efficiently.</b>
          <ol>
            <li><b data-i18n="Provide requester details.">Provide requester details.</b> <span data-i18n="Use an active government email address and contact number.">Use an active government email address and contact number.</span></li>
            <li><b data-i18n="Categorise the request.">Categorise the request.</b> <span data-i18n="Select the appropriate request type and subcategory.">Select the appropriate request type and subcategory.</span></li>
            <li><b data-i18n="Include supporting documents.">Include supporting documents.</b> <span data-i18n="Provide relevant documents to minimise follow-up enquiries.">Provide relevant documents to minimise follow-up enquiries.</span></li>
            <li><b data-i18n="Keep your Ticket ID.">Keep your Ticket ID.</b> <span data-i18n="Check your email or WhatsApp notification for your Ticket ID. Quote this ID when following up on your request.">Check your email or WhatsApp notification for your Ticket ID. Quote this ID when following up on your request.</span></li>
          </ol>
          <div class="note" data-i18n="A unique Ticket ID is automatically generated upon submission.">A unique Ticket ID is automatically generated upon submission.</div>
        </div>

        <div class="bar" data-i18n="02 Requester information">02 Requester information</div>

        @php
          $requesterFields = [
            ['requester_name', 'Full name', 'text', 'Enter full name'],
            ['requester_ic', 'IC number', 'text', 'XX-XXXXXX'],
            ['requester_position', 'Position / Designation', 'select', 'Select position'],
            ['requester_unit', 'Department / Unit / School', 'select', 'Select department / unit / school'],
            ['requester_email', 'Government email', 'email', 'Enter active government email'],
            ['requester_phone', 'Contact number', 'tel', '+673'],
          ];
        @endphp
        @foreach ($requesterFields as [$name, $label, $type, $placeholder])
          <div class="row mb-3">
            <label for="{{ $name }}" class="col-sm-4 lbl"><span data-i18n="{{ $label }}">{{ $label }}</span>: <span class="req">*</span></label>
            <div class="col-sm-8">
              @if ($type === 'select')
                {{-- Same lists as MESH (see App\Support\SsmServiceDesk\MeshLists) --}}
                @php $current = old($name, $prefill[$name] ?? ''); @endphp
                <select name="{{ $name }}" id="{{ $name }}" class="form-select" required>
                  <option value="" data-i18n="{{ $placeholder }}">{{ $placeholder }}</option>
                  @foreach ($name === 'requester_position' ? $positions : $departments as $option)
                    <option value="{{ $option }}" {{ $current === $option ? 'selected' : '' }}>{{ $option }}</option>
                  @endforeach
                </select>
              @else
                <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" class="form-control" placeholder="{{ $placeholder }}" data-i18n-ph="{{ $placeholder }}"
                       value="{{ old($name, $prefill[$name] ?? '') }}" required>
              @endif
              {!! $errors->first($name, '<p class="help-block text-danger">:message</p>') !!}
            </div>
          </div>
        @endforeach

        <div class="row mb-3">
          <label for="channel" class="col-sm-4 lbl"><span data-i18n="Communication channel">Communication channel</span>: <span class="req">*</span></label>
          <div class="col-sm-8">
            <select name="channel" id="channel" class="form-select" required>
              <option value="" data-i18n="Select channel">Select channel</option>
              @foreach ($channels as $channel)
                <option value="{{ $channel }}" data-i18n="{{ $channel }}" {{ old('channel', $channels[0]) === $channel ? 'selected' : '' }}>{{ $channel }}</option>
              @endforeach
            </select>
            {!! $errors->first('channel', '<p class="help-block text-danger">:message</p>') !!}
          </div>
        </div>

        <div class="bar" data-i18n="03 Request details">03 Request details</div>
        <div id="details"></div>

        <div class="row mb-3 mt-4">
          <label class="col-sm-4 lbl">
            Captcha: <span class="req">*</span><br>
            <span class="captcha-q"><span data-i18n="Please select the number:">Please select the number:</span> {{ $captchaAnswer }}</span>
          </label>
          <div class="col-sm-8">
            <div class="captcha-numbers">
              @foreach ($captchaNumbers as $number)
                <button type="button" class="btn btn-outline-primary number-btn" data-number="{{ $number }}">{{ $number }}</button>
              @endforeach
            </div>
            <input type="hidden" name="captcha" id="captcha">
            {!! $errors->first('captcha', '<p class="help-block text-danger">:message</p>') !!}
          </div>
        </div>

        <div class="privacy">
          <b data-i18n="Your information stays protected.">Your information stays protected.</b>
          <span data-i18n="We value your privacy. Your personal information is used for request verification and processing by authorised officers.">We value your privacy. Your personal information is used for request verification and processing by authorised officers.</span>
        </div>

        <div class="text-center">
          <button id="submit-button" type="submit" class="btn btn-primary submit-btn" data-i18n="Submit request">Submit request</button>
        </div>
      </div>
    </form>

  </div>
</div>

{{-- Status Rujukan --}}
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
    <form class="modal-content" method="get" action="{{ route('ssm-service-desk.form.status') }}">
      <div class="modal-header">
        <h5 class="modal-title" id="statusModalLabel" data-i18n="Check your request status">Check your request status</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <label class="form-label" for="st_no" data-i18n="Ticket ID">Ticket ID</label>
        <input type="text" name="ticket_no" id="st_no" class="form-control mb-3" placeholder="SSM-1001" required>
        <label class="form-label" for="st_ic" data-i18n="IC number">IC number</label>
        <input type="text" name="ic" id="st_ic" class="form-control" placeholder="XX-XXXXXX" required>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary submit-btn" style="min-width: 0;" data-i18n="Check">Check</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="Close">Close</button>
      </div>
    </form>
  </div>
</div>

@php
  // Laravel 8's @json cannot take an inline array, so build the values first
  $oldInput = ['subcategory' => old('subcategory'), 'audience' => old('audience'), 'details' => old('details', [])];
  $templateUrl = asset('files/ssm-service-desk/Appraisal_List_Template.xlsx');
  $errorMessages = $errors->getMessages();
@endphp
<script src="{{ asset('assets/vendors/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script>
  /* "CHECK REQUEST STATUS" in the SSM emails links here with ?check=<Ticket ID>: open the status check with the ID filled in,
     so the requester only types their IC number */
  (function () {
    var id = new URLSearchParams(location.search).get('check');
    var box = document.getElementById('statusModal');
    if (!id || !box || !window.bootstrap) return;
    document.getElementById('st_no').value = id.slice(0, 30);
    box.addEventListener('shown.bs.modal', function () { document.getElementById('st_ic').focus(); }, { once: true });
    bootstrap.Modal.getOrCreateInstance(box).show();
  })();
</script>
@include('ssm-service-desk.partials.search-select')
<script>
(function () {
  const TYPES = @json($types);
  const OLD = @json($oldInput);
  const TEMPLATE_URL = @json($templateUrl);
  const ERRORS = @json($errorMessages);

  /* ---------- Malay text. Keys are the English text shown on the page; anything missing stays in English. ---------- */
  const BM = {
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

  let lang = 'en';
  try { lang = localStorage.getItem('ssm-form-lang') === 'bm' ? 'bm' : 'en'; } catch (e) {}
  const t = (s) => (lang === 'bm' && s && BM[s]) ? BM[s] : s;

  /* ---------- helpers ---------- */
  const $ = (s) => document.querySelector(s);
  const el = (tag, attrs, text) => {
    const e = document.createElement(tag);
    Object.entries(attrs || {}).forEach(([k, v]) => { if (v !== null && v !== undefined && v !== false) e.setAttribute(k, v === true ? '' : v); });
    if (text !== undefined) e.textContent = text;
    return e;
  };
  const errorFor = (name) => {
    const msg = (ERRORS[name] || [])[0];
    return msg ? el('p', { class: 'help-block text-danger' }, msg) : null;
  };
  const row = (labelText, required, control, errorName) => {
    const r = el('div', { class: 'row mb-3' });
    const l = el('label', { class: 'col-sm-4 lbl', for: control.id || null }, t(labelText) + ': ');
    if (required) l.appendChild(el('span', { class: 'req' }, '*'));
    const c = el('div', { class: 'col-sm-8' });
    c.appendChild(control);
    const err = errorFor(errorName);
    if (err) c.appendChild(err);
    r.append(l, c);
    return r;
  };

  /* ---------- request type → subcategory → section 03 ---------- */
  const typeSel = $('#request_type'), subSel = $('#subcategory'), subRow = $('#subRow');
  const guide = $('#guide'), body = $('#formBody'), details = $('#details');
  let audience = OLD.audience || 'myself';
  const kept = {}; // typed answers, kept when the language switches

  function current() {
    const type = TYPES[typeSel.value];
    if (!type) return null;
    return { type, sub: type.subcategories[subSel.value] || Object.values(type.subcategories)[0] };
  }

  function fillSubcategories(selected) {
    subSel.innerHTML = '';
    const type = TYPES[typeSel.value];
    if (!type) { subRow.style.display = 'none'; return; }
    Object.entries(type.subcategories).forEach(([key, sub]) => {
      const o = el('option', { value: key }, t(sub.label || type.label));
      if (key === selected) o.selected = true;
      subSel.appendChild(o);
    });
    const only = Object.values(type.subcategories);
    subRow.style.display = only.length === 1 && !only[0].label ? 'none' : '';
  }

  function render() {
    details.querySelectorAll('[name^="details["]').forEach((i) => { kept[i.name] = i.value; });
    guide.innerHTML = '';
    details.innerHTML = '';
    const cur = current();
    if (!cur) { body.style.display = 'none'; return; }
    const { sub } = cur;

    if (sub.outside_scope) {
      const box = el('div', { class: 'out mb-2' });
      box.appendChild(el('div', { class: 'out-title' }, t('Outside Our Service Scope')));
      box.appendChild(el('p', { class: 'mb-2' }, t('Please contact the following unit for further assistance.')));
      box.appendChild(el('div', { class: 'fw-bold mb-1' }, sub.outside_scope.unit));
      sub.outside_scope.lines.forEach((line) => {
        const d = el('div', { class: line.gap ? 'mt-2' : '' });
        if (line.icon) d.appendChild(el('i', { class: 'bi bi-' + (line.icon === 'telephone' ? 'telephone' : 'geo-alt') + ' me-1' }));
        d.appendChild(document.createTextNode(t(line.text)));
        box.appendChild(d);
      });
      guide.appendChild(box);
      body.style.display = 'none';
      return;
    }
    body.style.display = '';

    if (sub.guideline) {
      const g = el('div', { class: 'guide' });
      g.appendChild(el('b', {}, t(sub.guideline_title || 'Request Guidelines')));
      sub.guideline.forEach((s) => g.appendChild(el('p', {}, t(s))));
      guide.appendChild(g);
    }

    let set = sub;
    if (sub.audience) {
      const wrap = el('div', { class: 'col-sm-8 pt-2 radio-row' });
      [['myself', 'For myself'], ['team', 'For my team']].forEach(([val, text]) => {
        const id = 'aud_' + val;
        const box = el('div', { class: 'form-check form-check-inline' });
        const input = el('input', { class: 'form-check-input', type: 'radio', name: 'audience', id, value: val, checked: audience === val });
        input.addEventListener('change', () => { audience = val; render(); });
        box.append(input, el('label', { class: 'form-check-label', for: id }, t(text)));
        wrap.appendChild(box);
      });
      const r = el('div', { class: 'row mb-3' });
      const l = el('label', { class: 'col-sm-4 lbl' }, t('Who is this request for?') + ' ');
      l.appendChild(el('span', { class: 'req' }, '*'));
      r.append(l, wrap);
      details.appendChild(r);
      set = sub.audience[audience];

      if (set.template) {
        const a = el('a', { href: TEMPLATE_URL, class: 'btn btn-outline-primary btn-sm', download: 'Appraisal_List_Template.xlsx' });
        a.appendChild(el('i', { class: 'bi bi-download me-1' }));
        a.appendChild(document.createTextNode(t('Download Appraisal List Template (.xlsx)')));
        const r2 = el('div', { class: 'row' });
        const holder = el('div', { class: 'col-sm-8 offset-sm-4 mb-3' });
        holder.appendChild(a);
        r2.appendChild(holder);
        details.appendChild(r2);
      }
    }

    (set.fields || []).forEach((f) => {
      const name = 'details[' + f.key + ']', id = 'd_' + f.key;
      const long = /^(Description|Purpose)/.test(f.label);
      const ph = f.placeholder || t('Enter details');
      const input = long
        ? el('textarea', { class: 'form-control', name, id, rows: 3, placeholder: ph, required: true })
        : el('input', { class: 'form-control', type: f.type === 'date' ? 'date' : 'text', name, id, placeholder: ph, required: true });
      const value = kept[name] !== undefined ? kept[name] : (OLD.details || {})[f.key];
      if (value) input.value = value;
      details.appendChild(row(f.label, f.required !== false, input, 'details.' + f.key));
    });

    if (set.upload) {
      const excel = !!set.upload.excel;
      const zone = el('label', { class: 'dropzone-box', for: 'files' });
      zone.appendChild(el('span', {}, t(excel ? 'Upload the completed Excel template' : 'Drag and drop files here or click to browse')));
      const input = el('input', { type: 'file', name: 'files[]', id: 'files', multiple: true, accept: excel ? '.xlsx,.xls' : '.pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx' });
      zone.appendChild(input);
      const list = el('div', { class: 'file-list mt-1' });
      input.addEventListener('change', () => {
        list.textContent = Array.from(input.files).map((f) => f.name).join(', ');
        zone.classList.toggle('has-files', input.files.length > 0);
      });
      const holder = el('div');
      holder.append(zone, list, el('div', { class: 'form-text' }, t(excel ? 'Excel file (.xlsx or .xls), up to 10 MB.' : 'PDF, image, Word or Excel, up to 10 MB each.')));
      details.appendChild(row(excel ? 'Completed Excel template' : set.upload.label, !!set.upload.required, holder, 'files'));
    }
  }

  typeSel.addEventListener('change', () => { audience = 'myself'; fillSubcategories(null); render(); });
  subSel.addEventListener('change', () => { audience = 'myself'; render(); });

  /* ---------- searchable Position and Department dropdowns (partials/search-select) ---------- */
  const searchSelects = ['#requester_position', '#requester_unit']
    .map((id) => SearchSelect.enhance($(id), { t: (s) => t(s), toggleClass: 'form-select' }))
    .filter(Boolean);

  /* ---------- language ---------- */
  function applyLang() {
    document.documentElement.lang = lang === 'bm' ? 'ms' : 'en';
    document.querySelectorAll('[data-lang]').forEach((b) => b.classList.toggle('on', b.dataset.lang === lang));
    document.querySelectorAll('[data-i18n]').forEach((n) => { n.textContent = t(n.dataset.i18n); });
    document.querySelectorAll('[data-i18n-ph]').forEach((n) => { n.placeholder = t(n.dataset.i18nPh); });
    searchSelects.forEach((s) => s.refresh());
    const sub = subSel.value;
    fillSubcategories(sub);
    render();
  }
  document.querySelectorAll('[data-lang]').forEach((b) => b.addEventListener('click', () => {
    lang = b.dataset.lang;
    try { localStorage.setItem('ssm-form-lang', lang); } catch (e) {}
    applyLang();
  }));

  /* ---------- theme ---------- */
  const themeBtn = $('#themeBtn');
  function applyTheme() {
    const dark = document.documentElement.dataset.theme === 'dark';
    themeBtn.innerHTML = dark ? '<i class="bi bi-moon-stars"></i>' : '<i class="bi bi-sun"></i>';
  }
  themeBtn.addEventListener('click', () => {
    const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    document.documentElement.dataset.theme = next;
    try { localStorage.setItem('ssm-form-theme', next); } catch (e) {}
    applyTheme();
  });

  /* ---------- start: restore after a failed submit, then translate ---------- */
  fillSubcategories(OLD.subcategory);
  applyLang();
  applyTheme();

  /* ---------- captcha and single submit ---------- */
  document.querySelectorAll('.number-btn').forEach((b) => b.addEventListener('click', () => {
    document.querySelectorAll('.number-btn').forEach((x) => x.classList.remove('active'));
    b.classList.add('active');
    $('#captcha').value = b.dataset.number;
  }));
  const form = $('#ssmForm'), btn = $('#submit-button');
  form.addEventListener('submit', (e) => {
    if (btn.dataset.submitted) { e.preventDefault(); return; }
    btn.disabled = true;
    btn.textContent = t('Submitting...');
    btn.dataset.submitted = '1';
  });

  /* ---------- network background (still when the user prefers less motion) ---------- */
  const canvas = $('#net'), ctx = canvas.getContext('2d');
  const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let pts = [], w = 0, h = 0;
  function size() {
    const dpr = window.devicePixelRatio || 1;
    w = window.innerWidth; h = window.innerHeight;
    canvas.width = w * dpr; canvas.height = h * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    const n = Math.round(Math.min(110, (w * h) / 14000));
    pts = Array.from({ length: n }, () => ({ x: Math.random() * w, y: Math.random() * h, vx: (Math.random() - .5) * .25, vy: (Math.random() - .5) * .25 }));
  }
  function draw() {
    ctx.clearRect(0, 0, w, h);
    const max = 150;
    for (let i = 0; i < pts.length; i++) {
      const a = pts[i];
      for (let j = i + 1; j < pts.length; j++) {
        const b = pts[j], dx = a.x - b.x, dy = a.y - b.y, d = Math.sqrt(dx * dx + dy * dy);
        if (d < max) {
          ctx.strokeStyle = 'rgba(200, 190, 255,' + (0.28 * (1 - d / max)).toFixed(3) + ')';
          ctx.lineWidth = 1;
          ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(b.x, b.y); ctx.stroke();
        }
      }
      ctx.fillStyle = 'rgba(225, 220, 255, .55)';
      ctx.beginPath(); ctx.arc(a.x, a.y, 1.8, 0, Math.PI * 2); ctx.fill();
    }
  }
  function tick() {
    pts.forEach((p) => {
      p.x += p.vx; p.y += p.vy;
      if (p.x < 0 || p.x > w) p.vx *= -1;
      if (p.y < 0 || p.y > h) p.vy *= -1;
    });
    draw();
    requestAnimationFrame(tick);
  }
  size();
  window.addEventListener('resize', () => { size(); if (still) draw(); });
  if (still) draw(); else requestAnimationFrame(tick);
})();
</script>
</body>
</html>
