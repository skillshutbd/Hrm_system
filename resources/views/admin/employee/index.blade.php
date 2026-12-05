@extends('admin.layouts.admin')

@section('title', 'Employee Directory - Skills Hut Ltd')

@push('styles')
<style>
:root {
    --brand: #FF5E2B;
    --brand-dark: #E04B1A;
    --brand-soft: #FFF1EB;
    --ink: #1F1A17;
    --muted: #8A817B;
    --line: #EFEAE5;
    --tint: #FBF7F4;
    --shadow: 0 1px 2px rgba(31,26,23,.04), 0 8px 24px rgba(31,26,23,.06);
}

/* ── Hero ───────────────────────────────────── */
.hero { position:relative; overflow:hidden; border-radius:20px; padding:24px 28px; color:#fff; box-shadow:var(--shadow);
        background:linear-gradient(120deg,#1F1A17 0%,#3B2519 55%,#7A3A1C 100%); }
.hero::before { content:""; position:absolute; right:-60px; top:-90px; width:300px; height:300px; border-radius:50%; background:radial-gradient(circle,rgba(255,94,43,.55),transparent 70%); }
.hero::after  { content:""; position:absolute; left:35%; bottom:-120px; width:240px; height:240px; border-radius:50%; background:radial-gradient(circle,rgba(255,160,90,.22),transparent 70%); }
.hero > * { position:relative; z-index:1; }
.hero-title { font-family:'Outfit',sans-serif; font-size:1.7rem; font-weight:700; margin:0 0 4px; }
.hero-sub   { color:rgba(255,255,255,.72); font-size:.88rem; margin:0; }
.hero-chip  { display:inline-flex; align-items:center; gap:6px; background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.18); border-radius:20px; padding:4px 12px; font-size:.74rem; margin-bottom:10px; }

/* ── Buttons ────────────────────────────────── */
.btn-export { background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.25); color:#fff; border-radius:10px; font-weight:600; font-size:.86rem; padding:9px 18px; transition:all .2s; text-decoration:none; white-space:nowrap; }
.btn-export:hover { background:rgba(255,255,255,.22); color:#fff; }
.btn-add-emp { background:var(--brand); color:#fff; border:none; border-radius:10px; font-weight:600; font-size:.86rem; padding:9px 18px; transition:all .2s; text-decoration:none; box-shadow:0 6px 16px rgba(255,94,43,.4); white-space:nowrap; }
.btn-add-emp:hover { background:var(--brand-dark); color:#fff; transform:translateY(-1px); }
.btn-export:focus-visible, .btn-add-emp:focus-visible, .link-view:focus-visible, .view-btn:focus-visible { outline:2px solid var(--brand); outline-offset:2px; }

/* ── KPI cards ──────────────────────────────── */
.kpi-card { position:relative; overflow:hidden; border-radius:18px; padding:18px 20px; height:100%; color:#fff; box-shadow:var(--shadow); transition:transform .2s, box-shadow .2s; }
.kpi-card:hover { transform:translateY(-3px); box-shadow:0 14px 30px rgba(31,26,23,.16); }
.kpi-card::after { content:""; position:absolute; right:-34px; bottom:-44px; width:130px; height:130px; border-radius:50%; background:rgba(255,255,255,.13); }
.kpi-card > * { position:relative; z-index:1; }
.kpi-orange { background:linear-gradient(135deg,#FF5E2B 0%,#FF9A5C 100%); }
.kpi-teal   { background:linear-gradient(135deg,#0D9488 0%,#34D399 100%); }
.kpi-slate  { background:linear-gradient(135deg,#1F2937 0%,#475569 100%); }
.kpi-violet { background:linear-gradient(135deg,#6D4AFF 0%,#A78BFA 100%); }
.kpi-icon  { width:40px; height:40px; border-radius:12px; background:rgba(255,255,255,.22); display:flex; align-items:center; justify-content:center; font-size:1.15rem; }
.kpi-label { font-size:.8rem; opacity:.92; margin-top:12px; }
.kpi-value { font-family:'Outfit',sans-serif; font-size:2rem; font-weight:700; line-height:1.1; margin-top:2px; }

/* ── Filter bar ─────────────────────────────── */
.filter-bar { background:#fff; border:1px solid var(--line); border-radius:16px; padding:14px 18px; box-shadow:var(--shadow); }
.filter-select { border:1px solid var(--line); border-radius:10px; font-size:.85rem; font-weight:500; color:var(--ink); padding:8px 32px 8px 12px; background:var(--tint); appearance:none; cursor:pointer; transition:all .2s; }
.filter-select:hover { border-color:#FFD3C2; }
.filter-select:focus { outline:none; border-color:var(--brand); box-shadow:0 0 0 3px rgba(255,94,43,.12); background:#fff; }
.btn-clear { display:inline-flex; align-items:center; gap:6px; border:1px solid var(--line); background:var(--tint); color:#4A4A4A; border-radius:10px; font-size:.82rem; font-weight:600; padding:8px 14px; text-decoration:none; transition:all .2s; }
.btn-clear:hover { background:#FEF2F2; color:#DC2626; border-color:#FCA5A5; }

.view-toggle { border:1px solid var(--line); border-radius:10px; overflow:hidden; display:flex; background:var(--tint); }
.view-btn { background:none; border:none; padding:8px 12px; color:var(--muted); transition:all .2s; }
.view-btn.active { background:var(--brand); color:#fff; }
.view-btn:hover:not(.active) { background:var(--brand-soft); color:var(--brand); }

/* ── Pending panel ──────────────────────────── */
.pending-panel { background:#fff; border:1px solid #FDE68A; border-radius:18px; overflow:hidden; box-shadow:var(--shadow); }
.pending-panel-header { background:linear-gradient(120deg,#FFFBEB 0%,#FEF3C7 100%); border-bottom:1px solid #FDE68A; padding:14px 20px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:6px; }
.pending-panel-title { font-family:'Outfit',sans-serif; font-size:1rem; font-weight:600; color:#92400E; display:flex; align-items:center; gap:10px; }
.pending-panel-title .title-icon { width:32px; height:32px; border-radius:10px; background:linear-gradient(135deg,#F59E0B,#FBBF24); color:#fff; display:inline-flex; align-items:center; justify-content:center; font-size:.95rem; box-shadow:0 4px 10px rgba(245,158,11,.35); }
.pending-count-badge { background:#F59E0B; color:#fff; font-size:.72rem; font-weight:700; padding:2px 9px; border-radius:20px; }
.pending-item { padding:14px 20px; border-bottom:1px solid #FEF3C7; display:flex; align-items:center; gap:14px; transition:background .15s; }
.pending-item:last-child { border-bottom:none; }
.pending-item:hover { background:#FFFBEB; }
.pending-avatar { width:40px; height:40px; border-radius:12px; color:#fff; font-weight:700; font-size:.85rem; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.pending-info { flex:1; min-width:0; }
.pending-name { font-size:.92rem; font-weight:600; color:var(--ink); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.pending-meta { font-size:.76rem; color:var(--muted); margin-top:2px; }
.pending-message { font-size:.78rem; color:var(--muted); flex:1; min-width:0; }
.pending-message span { white-space:nowrap; overflow:hidden; text-overflow:ellipsis; display:block; max-width:260px; }
.pending-status { font-size:.72rem; font-weight:700; background:#FEF3C7; padding:4px 11px; border-radius:20px; flex-shrink:0; }
.pending-actions { display:flex; gap:6px; flex-shrink:0; }
.btn-approve { background:var(--brand); color:#fff; border:none; border-radius:8px; font-size:.78rem; font-weight:600; padding:6px 14px; cursor:pointer; transition:all .15s; white-space:nowrap; box-shadow:0 4px 10px rgba(255,94,43,.3); }
.btn-approve:hover { background:var(--brand-dark); }
.btn-reject { background:#fff; color:#4A4A4A; border:1px solid var(--line); border-radius:8px; font-size:.78rem; font-weight:600; padding:6px 12px; cursor:pointer; transition:all .15s; white-space:nowrap; }
.btn-reject:hover { background:#FEF2F2; color:#DC2626; border-color:#FCA5A5; }

/* ── Employee cards ─────────────────────────── */
.emp-card { position:relative; background:#fff; border:1px solid var(--line); border-radius:18px; padding:0 20px 20px; overflow:hidden; transition:transform .2s, box-shadow .2s; height:100%; box-shadow:var(--shadow); }
.emp-card:hover { transform:translateY(-3px); box-shadow:0 14px 30px rgba(31,26,23,.14); }
.emp-cover { height:64px; margin:0 -20px; background:linear-gradient(135deg,#FF5E2B,#FF9A5C); position:relative; }
.emp-cover::after { content:""; position:absolute; right:-24px; top:-34px; width:100px; height:100px; border-radius:50%; background:rgba(255,255,255,.16); }
.cv-0 { background:linear-gradient(135deg,#FF5E2B,#FF9A5C); }
.cv-1 { background:linear-gradient(135deg,#6D4AFF,#A78BFA); }
.cv-2 { background:linear-gradient(135deg,#0D9488,#34D399); }
.cv-3 { background:linear-gradient(135deg,#2563EB,#60A5FA); }
.cv-4 { background:linear-gradient(135deg,#DB2777,#F472B6); }

.emp-photo-wrap { position:relative; display:inline-block; margin-top:-34px; margin-bottom:12px; }
.emp-photo { width:72px; height:72px; border-radius:18px; object-fit:cover; border:4px solid #fff; box-shadow:0 6px 16px rgba(31,26,23,.16); background:#fff; display:block; }

.status-badge { position:absolute; top:-4px; right:-14px; font-size:.62rem; font-weight:700; padding:3px 9px; border-radius:20px; border:2px solid #fff; }
.status-active { background:#E3F8EC; color:#16A34A; }
.status-inactive { background:#F1EEEB; color:#7F7F7F; }
.status-pending { background:#FEF3C7; color:#D97706; }

.emp-card.is-inactive { background:var(--tint); }
.emp-card.is-inactive .emp-cover { background:linear-gradient(135deg,#B8B2AC,#D5D0CB); }
.emp-card.is-inactive .emp-photo { filter:grayscale(100%); opacity:.7; }
.emp-card.is-inactive .emp-name, .emp-card.is-inactive .emp-role { color:#8A817B; }

.emp-name { font-family:'Outfit',sans-serif; font-size:1.08rem; font-weight:600; color:var(--ink); margin-bottom:2px; }
.emp-role { font-size:.82rem; font-weight:600; color:var(--brand); margin-bottom:4px; }
.emp-dept { font-size:.8rem; color:var(--muted); display:flex; align-items:center; gap:5px; }
.emp-divider { border-color:#F4EFEA; margin:14px 0; opacity:1; }

.emp-type { display:inline-block; margin-top:10px; font-size:.74rem; font-weight:600; padding:4px 11px; border-radius:20px; }
.emp-type-permanent  { background:#E3F8EC; color:#16A34A; }
.emp-type-probation  { background:#FEF3C7; color:#D97706; }
.emp-type-internship { background:#E6F0FF; color:#2563EB; }
.emp-type-trainee    { background:#F0EBFF; color:#6D4AFF; }

.emp-probation { font-size:.74rem; color:var(--muted); margin-top:8px; display:flex; align-items:center; gap:5px; }
.emp-probation.is-soon { color:#D97706; font-weight:600; }
.emp-probation.is-over { color:#DC2626; font-weight:600; }

.emp-avatar-initials { width:32px; height:32px; border-radius:50%; color:#fff; display:flex; align-items:center; justify-content:center; font-size:.74rem; font-weight:700; }
.link-view { color:var(--brand); background:var(--brand-soft); border-radius:20px; padding:6px 14px; font-size:.8rem; font-weight:600; text-decoration:none; display:flex; align-items:center; gap:5px; transition:all .2s; }
.link-view:hover { background:var(--brand); color:#fff; }

/* ── Add card ───────────────────────────────── */
.emp-card-add { background:linear-gradient(160deg,#fff 0%,var(--brand-soft) 100%); border:2px dashed #FFC2AB; border-radius:18px; padding:20px; display:flex; flex-direction:column; align-items:center; justify-content:center; min-height:250px; height:100%; transition:all .2s; text-decoration:none; }
.emp-card-add:hover { border-color:var(--brand); transform:translateY(-3px); }
.add-icon { width:48px; height:48px; border-radius:50%; background:#fff; display:flex; align-items:center; justify-content:center; font-size:1.3rem; color:var(--brand); margin-bottom:10px; transition:all .2s; box-shadow:0 4px 12px rgba(255,94,43,.2); }
.emp-card-add:hover .add-icon { background:var(--brand); color:#fff; }
.add-label { font-size:.88rem; color:var(--brand); font-weight:600; }

/* ── Pagination ─────────────────────────────── */
.pagination-info { font-size:.84rem; font-weight:600; color:var(--muted); }
.pagination-info b { color:var(--ink); }
.pagination { margin-bottom:0; gap:4px; }
.page-link { color:var(--brand); border:1px solid var(--line); border-radius:10px !important; font-weight:600; font-size:.84rem; }
.page-link:hover { background:var(--brand-soft); color:var(--brand-dark); border-color:#FFD3C2; }
.page-link:focus { box-shadow:0 0 0 3px rgba(255,94,43,.15); }
.page-item.active .page-link { background:var(--brand); border-color:var(--brand); color:#fff; box-shadow:0 4px 10px rgba(255,94,43,.3); }

/* ── Responsive ─────────────────────────────── */
@media (max-width: 767.98px) {
    .pending-item { flex-wrap:wrap; }
    .pending-message { flex-basis:100%; order:5; }
    .pending-message span { max-width:100%; white-space:normal; }
    .pending-actions { margin-left:auto; }
    .filter-bar { padding:14px; }
}
@media (max-width: 575.98px) {
    .hero { padding:18px; border-radius:16px; }
    .hero-title { font-size:1.3rem; }
    .hero .btn-export, .hero .btn-add-emp { flex:1; justify-content:center; }
    .kpi-card { padding:14px; border-radius:16px; }
    .kpi-icon { width:34px; height:34px; font-size:1rem; border-radius:10px; }
    .kpi-value { font-size:1.6rem; }
    .kpi-label { font-size:.74rem; margin-top:10px; }
    .filter-select { max-width:100%; }
}
@media (prefers-reduced-motion: reduce) {
    .kpi-card, .emp-card, .emp-card-add, .btn-add-emp { transition:none; }
    .kpi-card:hover, .emp-card:hover, .emp-card-add:hover, .btn-add-emp:hover { transform:none; }
}
</style>
@endpush

@section('content')

@php
    $departments = \App\Models\Department::orderBy('name')->get();

    // Default status: active ('all' shows every employee)
    $status = request('status') ?: 'active';

    $employmentTypes = [
        'permanent'  => 'Permanent',
        'probation'  => 'Probation',
        'internship' => 'Internship',
        'trainee'    => 'Trainee',
    ];

    $employees = \App\Models\Employee::with('department')
        ->when(request('department_id'),     fn($q) => $q->where('department_id',     request('department_id')))
        ->when(request('role'),              fn($q) => $q->where('role',              request('role')))
        ->when(request('employment_status'), fn($q) => $q->where('employment_status', request('employment_status')))
        ->when($status !== 'all',            fn($q) => $q->where('status',            $status))
        ->latest()
        ->paginate(8)
        ->withQueryString();

    $pendingNotifications = \App\Models\Notification::with(['employee.department'])
        ->where('type',   'employee_creation')
        ->where('status', 'pending')
        ->latest()
        ->get();

    $statusColor = fn ($s) => match ($s) {
        'active'  => '#059669',
        'pending' => '#D97706',
        default   => '#7F7F7F',
    };

    $today = now()->startOfDay();

    // Summary counts for the KPI cards (whole company, not affected by filters)
    $kpiTotal     = \App\Models\Employee::count();
    $kpiActive    = \App\Models\Employee::where('status', 'active')->count();
    $kpiInactive  = \App\Models\Employee::where('status', 'inactive')->count();
    $kpiProbation = \App\Models\Employee::where('employment_status', 'probation')->count();

    $idx = fn ($n) => crc32((string) $n) % 5;
@endphp

{{-- ════════════════════════════════════════════
     HERO
═════════════════════════════════════════════ --}}
<div class="hero mb-3">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <span class="hero-chip"><i class="bi bi-people"></i>Team</span>
            <h1 class="hero-title">Employee Directory</h1>
            <p class="hero-sub">Manage and view all team members across the organization.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap w-100 w-sm-auto" style="width:auto;">
            <a href="{{ route('employee.export-csv') }}" class="btn-export d-flex align-items-center gap-2">
                <i class="bi bi-download"></i> Export
            </a>
            <a href="{{ route('admin.employee.create') }}" class="btn-add-emp d-flex align-items-center gap-2">
                <i class="bi bi-person-plus"></i> Add Employee
            </a>
        </div>
    </div>
</div>

{{-- ════════════════════════════════════════════
     KPI CARDS
═════════════════════════════════════════════ --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <div class="kpi-card kpi-orange">
            <div class="kpi-icon"><i class="bi bi-people-fill"></i></div>
            <div class="kpi-label">Total employees</div>
            <div class="kpi-value">{{ $kpiTotal }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="kpi-card kpi-teal">
            <div class="kpi-icon"><i class="bi bi-person-check-fill"></i></div>
            <div class="kpi-label">Active</div>
            <div class="kpi-value">{{ $kpiActive }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="kpi-card kpi-slate">
            <div class="kpi-icon"><i class="bi bi-person-dash-fill"></i></div>
            <div class="kpi-label">Inactive</div>
            <div class="kpi-value">{{ $kpiInactive }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="kpi-card kpi-violet">
            <div class="kpi-icon"><i class="bi bi-hourglass-split"></i></div>
            <div class="kpi-label">On probation</div>
            <div class="kpi-value">{{ $kpiProbation }}</div>
        </div>
    </div>
</div>

{{-- ════════════════════════════════════════════
     PENDING APPROVALS PANEL
═════════════════════════════════════════════ --}}
@if($pendingNotifications->isNotEmpty())
<div class="pending-panel mb-3">

    <div class="pending-panel-header">
        <div class="pending-panel-title">
            <span class="title-icon"><i class="bi bi-hourglass-split"></i></span>
            Pending Employee Approvals
            <span class="pending-count-badge">{{ $pendingNotifications->count() }}</span>
        </div>
        <span style="font-size:.78rem; color:#92400E; opacity:.75;">
            Submitted by HR — requires your approval
        </span>
    </div>

    @foreach($pendingNotifications as $notification)
    @php $emp = $notification->employee; @endphp
    @continue(! $emp)
    <div class="pending-item">

        <div class="pending-avatar cv-{{ $idx($emp->name ?? '?') }}">
            {{ strtoupper(substr($emp->name ?? '?', 0, 2)) }}
        </div>

        <div class="pending-info">
            <div class="pending-name">{{ $emp->name ?? 'Unknown' }}</div>
            <div class="pending-meta">
                {{ $emp->designation ?? 'N/A' }}
                @if($emp->department)
                    &nbsp;·&nbsp; {{ $emp->department->name }}
                @endif
                @if($emp->employment_status)
                    &nbsp;·&nbsp; {{ $employmentTypes[$emp->employment_status] ?? ucfirst($emp->employment_status) }}
                @endif
                &nbsp;·&nbsp;
                <i class="bi bi-clock" style="font-size:.7rem;"></i>
                {{ $notification->created_at->diffForHumans() }}
            </div>
        </div>

        <div class="pending-message">
            <span>{{ $notification->message }}</span>
        </div>

        <div class="pending-status" style="color: {{ $statusColor($emp->status) }};">
            {{ strtoupper(str_replace('_', ' ', $emp->status ?? 'N/A')) }}
        </div>

        <div class="pending-actions">
            <form method="POST" action="{{ route('admin.employee.approve', $emp->id) }}">
                @csrf @method('put')
                <button type="submit" class="btn-approve">
                    <i class="bi bi-check-lg"></i> Approve
                </button>
            </form>
            <form method="POST" action="{{ route('admin.employee.reject', $emp->id) }}">
                @csrf @method('put')
                <button type="submit" class="btn-reject">
                    <i class="bi bi-x-lg"></i> Reject
                </button>
            </form>
        </div>

    </div>
    @endforeach

</div>
@endif

{{-- ════════════════════════════════════════════
     FILTER BAR
═════════════════════════════════════════════ --}}
<form method="GET" action="{{ route('admin.employee.index') }}"
      class="filter-bar d-flex align-items-center justify-content-between mb-3 flex-wrap gap-3">

    <div class="d-flex align-items-center gap-2 flex-wrap">
        <span style="font-size:.82rem; font-weight:600; color:var(--muted);"><i class="bi bi-funnel me-1"></i>Filter by:</span>

        {{-- Department --}}
        <div style="position:relative;">
            <select name="department_id" class="filter-select" onchange="this.form.submit()" aria-label="Department">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                        {{ $dept->name }}
                    </option>
                @endforeach
            </select>
            <i class="bi bi-chevron-down" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);font-size:.7rem;color:#7F7F7F;pointer-events:none;"></i>
        </div>

        {{-- Role --}}
        <div style="position:relative;">
            <select name="role" class="filter-select" onchange="this.form.submit()" aria-label="Role">
                <option value="">All Roles</option>
                @foreach(['employee'=>'Employee','team_lead'=>'Team Lead','hr_admin'=>'HR Admin'] as $val => $label)
                    <option value="{{ $val }}" {{ request('role') == $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <i class="bi bi-chevron-down" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);font-size:.7rem;color:#7F7F7F;pointer-events:none;"></i>
        </div>

        {{-- Employment status --}}
        <div style="position:relative;">
            <select name="employment_status" class="filter-select" onchange="this.form.submit()" aria-label="Employment type">
                <option value="">All Employment Types</option>
                @foreach($employmentTypes as $val => $label)
                    <option value="{{ $val }}" {{ request('employment_status') == $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <i class="bi bi-chevron-down" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);font-size:.7rem;color:#7F7F7F;pointer-events:none;"></i>
        </div>

        {{-- Work status --}}
        <div style="position:relative;">
            <select name="status" class="filter-select" onchange="this.form.submit()" aria-label="Status">
                @foreach(['active'=>'Status: Active','inactive'=>'Status: Inactive','pending'=>'Status: Pending','all'=>'Status: All'] as $val => $label)
                    <option value="{{ $val }}" {{ $status === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <i class="bi bi-chevron-down" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);font-size:.7rem;color:#7F7F7F;pointer-events:none;"></i>
        </div>

        {{-- Clear --}}
        @if(request('department_id') || request('role') || request('employment_status') || $status !== 'active')
            <a href="{{ route('admin.employee.index') }}" class="btn-clear">
                <i class="bi bi-x-lg"></i> Clear
            </a>
        @endif
    </div>

    {{-- View toggle --}}
    <div class="view-toggle">
        <button type="button" class="view-btn active" id="grid-view" aria-label="Grid view"><i class="bi bi-grid"></i></button>
        <button type="button" class="view-btn"        id="list-view" aria-label="List view"><i class="bi bi-list-ul"></i></button>
    </div>
</form>

{{-- ════════════════════════════════════════════
     EMPLOYEE GRID (active, inactive and pending)
═════════════════════════════════════════════ --}}
<div class="row g-3 mb-4" id="employee-grid">

    @forelse($employees as $employee)
    @php
        $type = $employee->employment_status ?: 'permanent';

        // Days until probation ends (only for employees on probation)
        $probDays = null;
        if ($type === 'probation' && $employee->probation_end_date) {
            $probDays = (int) $today->diffInDays($employee->probation_end_date->copy()->startOfDay(), false);
        }
    @endphp
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="emp-card {{ $employee->status === 'inactive' ? 'is-inactive' : '' }}">

            <div class="emp-cover cv-{{ $idx($employee->name) }}"></div>

            {{-- Photo + status badge --}}
            <div class="emp-photo-wrap">
                <img src="{{ $employee->profile_picture
                             ? asset('storage/'.$employee->profile_picture)
                             : asset('images/admin_avatar.png') }}"
                     class="emp-photo" alt="{{ $employee->name }}"
                     width="72" height="72" loading="lazy" decoding="async">

                <span class="status-badge status-{{ $employee->status }}">
                    {{ strtoupper($employee->status) }}
                </span>
            </div>

            {{-- Details --}}
            <div class="emp-name">{{ $employee->name }}</div>
            <div class="emp-role">{{ $employee->designation ?? 'N/A' }}</div>
            <div class="emp-dept">
                <i class="bi bi-building" style="font-size:.72rem;"></i>
                {{ $employee->department->name ?? 'No Department' }}
            </div>

            {{-- Employment status + probation hint --}}
            <span class="emp-type emp-type-{{ $type }}">{{ $employmentTypes[$type] ?? ucfirst($type) }}</span>

            @if($probDays !== null)
                <div class="emp-probation {{ $probDays < 0 ? 'is-over' : ($probDays <= 14 ? 'is-soon' : '') }}">
                    <i class="bi bi-calendar-event"></i>
                    @if($probDays < 0)
                        Probation ended {{ abs($probDays) }} {{ abs($probDays) === 1 ? 'day' : 'days' }} ago
                    @elseif($probDays === 0)
                        Probation ends today
                    @else
                        Probation ends in {{ $probDays }} {{ $probDays === 1 ? 'day' : 'days' }}
                    @endif
                </div>
            @endif

            <hr class="emp-divider">

            <div class="d-flex justify-content-between align-items-center">
                <div class="emp-avatar-initials cv-{{ $idx($employee->name) }}">
                    {{ strtoupper(substr($employee->name,0,1)) }}
                </div>
                <a href="{{ route('admin.employee.show',$employee->id) }}" class="link-view">
                    View Profile <i class="bi bi-arrow-right"></i>
                </a>
            </div>

        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="emp-card text-center py-5">
            <i class="bi bi-people" style="font-size:2rem; color:#FFC2AB;"></i>
            <p class="mb-0 mt-2" style="color:var(--muted);">No employees found.</p>
        </div>
    </div>
    @endforelse

    {{-- Add new card --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('admin.employee.create') }}" class="emp-card-add">
            <div class="add-icon"><i class="bi bi-plus-lg"></i></div>
            <div class="add-label">Add New Employee</div>
        </a>
    </div>

</div>

{{-- ════════════════════════════════════════════
     PAGINATION
═════════════════════════════════════════════ --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
    <span class="pagination-info">
        Showing <b>{{ $employees->firstItem() ?? 0 }}–{{ $employees->lastItem() ?? 0 }}</b>
        of <b>{{ $employees->total() }}</b> employees
    </span>
    {{ $employees->links() }}
</div>

@endsection