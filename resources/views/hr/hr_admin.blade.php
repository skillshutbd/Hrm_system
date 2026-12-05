@extends('hr.layouts.hr')

@section('title', 'HR Dashboard - Skills Hut Ltd')

@push('styles')
<style>
    :root {
        --brand: #FF5E2B;
        --brand-dark: #E04B1A;
        --brand-soft: #FFF1EB;
        --ink: #1F1A17;
        --muted: #8A817B;
        --line: #EFEAE5;
        --surface: #fff;
        --tint: #FBF7F4;
        --shadow: 0 1px 2px rgba(31,26,23,.04), 0 8px 24px rgba(31,26,23,.06);
    }

    .btn-brand { background: var(--brand); color: #fff; border: none; border-radius: 10px; font-weight: 600; font-size: .86rem; padding: 9px 18px; box-shadow: 0 6px 16px rgba(255,94,43,.35); }
    .btn-brand:hover { background: var(--brand-dark); color: #fff; }

    /* Hero */
    .hero { position: relative; overflow: hidden; border-radius: 20px; padding: 24px 28px; color: #fff; box-shadow: var(--shadow);
            background: linear-gradient(120deg, #1F1A17 0%, #3B2519 55%, #7A3A1C 100%); }
    .hero::before { content: ""; position: absolute; right: -60px; top: -90px; width: 300px; height: 300px; border-radius: 50%; background: radial-gradient(circle, rgba(255,94,43,.55), transparent 70%); }
    .hero::after { content: ""; position: absolute; left: 35%; bottom: -120px; width: 240px; height: 240px; border-radius: 50%; background: radial-gradient(circle, rgba(255,160,90,.22), transparent 70%); }
    .hero > * { position: relative; z-index: 1; }
    .hero-title { font-family: 'Outfit', sans-serif; font-size: 1.6rem; font-weight: 700; margin: 0 0 4px; }
    .hero-sub { color: rgba(255,255,255,.72); font-size: .86rem; margin: 0; }
    .hero-date { display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.18); border-radius: 20px; padding: 4px 12px; font-size: .74rem; margin-bottom: 10px; }

    /* KPI cards */
    .kpi-card { position: relative; overflow: hidden; border-radius: 18px; padding: 20px; height: 100%; color: #fff; box-shadow: var(--shadow); transition: transform .2s, box-shadow .2s; }
    .kpi-card:hover { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(31,26,23,.16); }
    .kpi-card::after { content: ""; position: absolute; right: -34px; bottom: -44px; width: 140px; height: 140px; border-radius: 50%; background: rgba(255,255,255,.13); }
    .kpi-card > * { position: relative; z-index: 1; }
    .kpi-orange { background: linear-gradient(135deg, #FF5E2B 0%, #FF9A5C 100%); }
    .kpi-violet { background: linear-gradient(135deg, #6D4AFF 0%, #A78BFA 100%); }
    .kpi-teal   { background: linear-gradient(135deg, #0D9488 0%, #34D399 100%); }
    .kpi-dark   { background: linear-gradient(135deg, #1F2937 0%, #475569 100%); }
    .kpi-head { display: flex; justify-content: space-between; align-items: center; }
    .kpi-icon { width: 42px; height: 42px; border-radius: 12px; background: rgba(255,255,255,.22); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
    .kpi-chip { font-size: .68rem; font-weight: 700; background: rgba(255,255,255,.22); border-radius: 20px; padding: 4px 10px; }
    .kpi-label { font-size: .8rem; opacity: .92; margin-top: 14px; }
    .kpi-value { font-family: 'Outfit', sans-serif; font-size: 2.2rem; font-weight: 700; line-height: 1.1; margin: 2px 0 8px; }
    .kpi-foot { display: flex; align-items: center; gap: 10px; font-size: .74rem; opacity: .9; }
    .kpi-bar { height: 6px; border-radius: 6px; background: rgba(255,255,255,.3); overflow: hidden; width: 80px; flex-shrink: 0; }
    .kpi-bar span { display: block; height: 100%; border-radius: 6px; background: #fff; }

    /* Section cards */
    .section-card { border-radius: 18px; border: 1px solid var(--line); background: var(--surface); padding: 20px; height: 100%; box-shadow: var(--shadow); }
    .section-title { display: flex; align-items: center; gap: 10px; font-family: 'Outfit', sans-serif; font-size: 1rem; font-weight: 600; color: var(--ink); }
    .title-icon { width: 30px; height: 30px; border-radius: 9px; display: inline-flex; align-items: center; justify-content: center; font-size: .9rem; flex-shrink: 0; }
    .ti-orange { background: #FFF1EB; color: #FF5E2B; }
    .ti-violet { background: #F0EBFF; color: #6D4AFF; }
    .ti-teal   { background: #E0F7F3; color: #0D9488; }
    .ti-amber  { background: #FEF3C7; color: #D97706; }
    .ti-blue   { background: #E6F0FF; color: #2563EB; }
    .ti-green  { background: #E3F8EC; color: #16A34A; }
    .ti-pink   { background: #FDE7F0; color: #DB2777; }
    .stack-card { flex: 1 1 auto; height: auto; }
    .pill-btn { border: 1px solid var(--line); background: var(--tint); color: #4A4A4A; border-radius: 20px; font-size: .74rem; font-weight: 600; padding: 5px 13px; text-decoration: none; transition: all .2s; }
    .pill-btn:hover { background: var(--brand-soft); color: var(--brand); border-color: #FFD3C2; }

    /* Leave overview (compact) */
    .mini-stat { font-size: .84rem; color: var(--muted); background: var(--tint); border-radius: 20px; padding: 4px 11px; white-space: nowrap; }
    .mini-stat b { color: var(--ink); font-weight: 700; }
    .section-card.compact { padding: 16px 18px; }
    .section-card.compact .section-title { font-size: 1.08rem; }
    .section-card.compact .title-icon { width: 34px; height: 34px; font-size: 1rem; }
    .section-card.compact .pill-btn { font-size: .82rem; padding: 6px 14px; }
    .chart { display: flex; align-items: stretch; gap: 8px; flex: 1; min-height: 110px; margin-top: 6px; padding-top: 20px; }
    .chart-col { flex: 1; display: flex; flex-direction: column; align-items: center; min-width: 0; }
    .chart-track { flex: 1; width: 100%; display: flex; align-items: flex-end; justify-content: center; min-height: 0; }
    .chart-bar { position: relative; width: 68%; max-width: 40px; background: linear-gradient(180deg, #FFA06B 0%, #FF7438 100%); border-radius: 6px 6px 3px 3px; transition: filter .2s, transform .2s; transform-origin: bottom; }
    .chart-col:hover .chart-bar { filter: brightness(.92); }
    .chart-col.peak .chart-bar { background: linear-gradient(180deg, #FF6A33 0%, #C93A08 100%); box-shadow: 0 4px 12px rgba(255,94,43,.4); }
    .chart-label { font-size: .84rem; font-weight: 600; color: #5B524C; margin-top: 6px; }
    .chart-val { position: absolute; bottom: calc(100% + 3px); left: 50%; transform: translateX(-50%); font-size: .84rem; font-weight: 700; color: var(--ink); line-height: 1; }
    .chart-col.peak .chart-val { color: var(--brand); font-size: .92rem; }
    .chart-col.peak .chart-label { color: var(--brand); font-weight: 800; }

    /* Leave application list */
    .leave-row .avatar-circle { width: 40px; height: 40px; font-size: .85rem; }
    .leave-row { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid #F4EFEA; }
    .leave-row:last-child { border-bottom: none; padding-bottom: 0; }
    .leave-name { font-size: 1rem; font-weight: 600; color: var(--ink); line-height: 1.2; }
    .leave-reason { font-size: .86rem; color: var(--muted); }
    .status-pill { font-size: .84rem; font-weight: 600; padding: 5px 14px; border-radius: 20px; margin-left: auto; white-space: nowrap; }
    .status-approved { background: #E3F8EC; color: #16A34A; }
    .status-pending { background: #FEF3C7; color: #D97706; }
    .status-rejected { background: #FDE8E8; color: #DC2626; }

    /* Avatars */
    .avatar-circle { width: 36px; height: 36px; border-radius: 50%; color: #fff; display: flex; align-items: center; justify-content: center; font-size: .75rem; font-weight: 700; flex-shrink: 0; }
    .av-0 { background: linear-gradient(135deg, #FF5E2B, #FF9A5C); }
    .av-1 { background: linear-gradient(135deg, #6D4AFF, #A78BFA); }
    .av-2 { background: linear-gradient(135deg, #0D9488, #34D399); }
    .av-3 { background: linear-gradient(135deg, #2563EB, #60A5FA); }
    .av-4 { background: linear-gradient(135deg, #DB2777, #F472B6); }

    /* Employee status */
    .status-total { display: flex; align-items: baseline; gap: 8px; margin: 8px 0 14px; }
    .status-total strong { font-family: 'Outfit', sans-serif; font-size: 2.2rem; color: var(--ink); line-height: 1; }
    .status-total span { font-size: .75rem; color: var(--muted); }
    .status-stack { display: flex; height: 7px; border-radius: 6px; overflow: hidden; gap: 2px; margin-bottom: 14px; }
    .status-stack span { display: block; height: 100%; }
    .status-row { display: flex; align-items: center; gap: 10px; background: var(--tint); border-radius: 10px; padding: 10px 12px; margin-bottom: 8px; font-size: .8rem; color: var(--ink); }
    .status-row .dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
    .status-row .count { margin-left: auto; color: #4A4A4A; }
    .status-row .pct { width: 44px; text-align: right; font-weight: 600; color: var(--ink); }

    /* Tables */
    .table th { font-size: .72rem; font-weight: 600; color: var(--muted); background: var(--tint); border-bottom: none; padding: 10px 12px; }
    .table th:first-child { border-radius: 10px 0 0 10px; }
    .table th:last-child { border-radius: 0 10px 10px 0; }
    .table td { font-size: .83rem; color: var(--ink); padding: 13px 12px; vertical-align: middle; border-bottom: 1px solid #F4EFEA; }
    .table tbody tr:hover td { background: #FFFBF8; }

    /* Status badges */
    .badge-approved { background: #E3F8EC; color: #16A34A; font-size: .72rem; font-weight: 600; padding: 4px 10px; border-radius: 20px; display: inline-block; }
    .badge-pending  { background: #FEF3C7; color: #D97706; font-size: .72rem; font-weight: 600; padding: 4px 10px; border-radius: 20px; display: inline-block; }
    .badge-declined { background: #FDE8E8; color: #DC2626; font-size: .72rem; font-weight: 600; padding: 4px 10px; border-radius: 20px; display: inline-block; }
    .badge-neutral  { background: #F1EEEB; color: #7F7F7F; font-size: .72rem; font-weight: 600; padding: 4px 10px; border-radius: 20px; display: inline-block; }
    .badge-by-hr    { background: #F4EFEA; color: #4A4A4A; font-size: .68rem; font-weight: 700; padding: 3px 8px; border-radius: 20px; }
    .badge-by-admin { background: var(--brand-soft); color: var(--brand); font-size: .68rem; font-weight: 700; padding: 3px 8px; border-radius: 20px; }

    /* Actions */
    .btn-approve { background: var(--brand); color: #fff; border: none; border-radius: 8px; font-size: .75rem; font-weight: 600; padding: 6px 12px; cursor: pointer; box-shadow: 0 4px 10px rgba(255,94,43,.3); transition: background .2s; }
    .btn-approve:hover { background: var(--brand-dark); }
    .btn-reject { background: none; border: 1px solid var(--line); color: #4A4A4A; border-radius: 8px; font-size: .75rem; font-weight: 600; padding: 5px 11px; cursor: pointer; transition: all .2s; }
    .btn-reject:hover { background: #FEF2F2; color: #DC2626; border-color: #FCA5A5; }
    .btn-view { background: #E6F0FF; color: #2563EB; border: 1px solid #BFDBFE; border-radius: 8px; font-size: .75rem; font-weight: 600; padding: 5px 11px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; transition: all .15s; white-space: nowrap; }
    .btn-view:hover { background: #2563EB; color: #fff; border-color: #2563EB; }
    .link-brand { color: var(--brand); font-size: .8rem; font-weight: 600; text-decoration: none; }
    .link-brand:hover { text-decoration: underline; }
    .waiting-tl { font-size: .75rem; color: #D97706; font-weight: 600; white-space: nowrap; }

    /* Activity */
    .activity-item { padding: 12px 0; border-bottom: 1px solid #F4EFEA; }
    .activity-item:last-of-type { border-bottom: none; }
    .activity-item strong { font-size: .85rem; color: var(--ink); }
    .activity-item p { font-size: .8rem; color: #4A4A4A; margin: 2px 0 0; }
    .activity-item .time { font-size: .72rem; color: #B2ADA7; }

    .empty-block { text-align: center; padding: 32px 12px; color: #B2ADA7; font-size: .85rem; }
    .empty-block i { font-size: 1.8rem; display: block; margin-bottom: 8px; }

    /* Phones */
    @media (max-width: 575.98px) {
        .hero { padding: 18px; border-radius: 16px; }
        .hero-title { font-size: 1.3rem; }
        .hero .btn { width: 100%; justify-content: center; }
        .kpi-card { padding: 14px; border-radius: 16px; }
        .kpi-icon { width: 34px; height: 34px; font-size: 1rem; border-radius: 10px; }
        .kpi-value { font-size: 1.7rem; }
        .kpi-label { font-size: .74rem; margin-top: 10px; }
        .kpi-foot { font-size: .68rem; }
        .kpi-chip { display: none; }
        .kpi-bar { width: 44px; }
        .section-card, .section-card.compact { padding: 14px; border-radius: 16px; }
        .section-card.compact .section-title { font-size: 1rem; }
        .chart { gap: 4px; min-height: 96px; }
        .chart-label { font-size: .72rem; }
        .chart-val { font-size: .76rem; }
        .chart-col.peak .chart-val { font-size: .82rem; }
        .mini-stat, .section-card.compact .pill-btn { font-size: .74rem; padding: 4px 10px; }
        .leave-row { gap: 10px; }
        .leave-row > div:nth-child(2) { min-width: 0; }
        .leave-row .avatar-circle { width: 36px; height: 36px; font-size: .78rem; }
        .leave-name { font-size: .92rem; }
        .leave-reason { font-size: .78rem; }
        .status-pill { font-size: .76rem; padding: 4px 10px; }
        .status-total strong { font-size: 1.9rem; }
        .table th, .table td { padding: 10px 8px; }
    }

    @media (prefers-reduced-motion: reduce) { .kpi-card { transition: none; } .kpi-card:hover { transform: none; } }
</style>
@endpush

@section('content')
@php
    $hrUser         = auth('Hr')->user();
    $avClass        = fn ($n) => 'av-' . (crc32((string) $n) % 5);
    $pendingCount   = $pendingApprovals ?? $leaveQueue->count();
    $totalTeamLeads = $totalTeamLeads ?? 0;
    $presentToday   = $presentToday ?? null;

    $monthlyLeaves  = $monthlyLeaves ?? array_fill(1, 12, 0);
    $months         = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    $half           = now()->month <= 6 ? 0 : 6;
    $shown          = array_intersect_key($monthlyLeaves, array_flip(range($half + 1, $half + 6)));
    $shown          = $shown + array_fill($half + 1, 6, 0);
    $totalLeaves    = array_sum($shown);
    $maxLeave       = max(1, max($shown));
    $peakKey        = max($shown) > 0 ? array_search(max($shown), $shown) : null;

    $employeeStatus = $employeeStatus ?? [];
    $statusTotal    = max(1, collect($employeeStatus)->sum('count'));

    $approvedLeaves    = $approvedLeaves ?? collect();
    $leaveApplications = $leaveApplications ?? $leaveQueue->concat($approvedLeaves)->unique('id')->take(3);

    $recentEmployees = isset($recentEmployees)
        ? collect($recentEmployees)->where('status', 'active')->take(4)->values()
        : \App\Models\Employee::with('department')->where('status', 'active')->latest()->take(4)->get();

    $recentLeaveActivity = $recentLeaveActivity ?? collect();

    $empIndexUrl = \Illuminate\Support\Facades\Route::has('hrm.employee.index')
        ? route('hrm.employee.index')
        : route('hr_admin.employee.index');

    $empShowRoute = \Illuminate\Support\Facades\Route::has('hrm.employee.show')
        ? 'hrm.employee.show'
        : 'hr_admin.employee.show';
@endphp

{{-- Hero --}}
<div class="hero mb-3">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <span class="hero-date"><i class="bi bi-calendar3"></i>{{ now()->format('l, d M Y') }}</span>
            <h1 class="hero-title">Hello, {{ $hrUser->name ?? 'HR Admin' }}!</h1>
            <p class="hero-sub">Skills Hut Ltd · HR Dashboard</p>
        </div>
        <a href="{{ url()->current() }}" class="btn btn-brand d-flex align-items-center gap-2 text-decoration-none">
            <i class="bi bi-arrow-clockwise"></i> Refresh data
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success py-2 px-3 mb-3 rounded-3" style="font-size:.88rem;">
        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger py-2 px-3 mb-3 rounded-3" style="font-size:.88rem;">
        <i class="bi bi-exclamation-circle-fill me-1"></i> {{ session('error') }}
    </div>
@endif

{{-- KPI Cards --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
        <div class="kpi-card kpi-orange">
            <div class="kpi-head"><div class="kpi-icon"><i class="bi bi-people-fill"></i></div></div>
            <div class="kpi-label">Total workforce</div>
            <div class="kpi-value">{{ $totalEmployees }}</div>
            <div class="kpi-foot">Active employees</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card kpi-violet">
            <div class="kpi-head"><div class="kpi-icon"><i class="bi bi-diagram-3-fill"></i></div></div>
            <div class="kpi-label">Departments</div>
            <div class="kpi-value">{{ $totalDepartments }}</div>
            <div class="kpi-foot">Across the company</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        @if($tlEnabled)
            <div class="kpi-card kpi-teal">
                <div class="kpi-head"><div class="kpi-icon"><i class="bi bi-person-badge-fill"></i></div></div>
                <div class="kpi-label">Team leads</div>
                <div class="kpi-value">{{ $totalTeamLeads }}</div>
                <div class="kpi-foot">
                    <div class="kpi-bar"><span style="width:{{ $totalEmployees ? min(100, round($totalTeamLeads / $totalEmployees * 100)) : 0 }}%;"></span></div>
                    {{ $totalEmployees ? round($totalTeamLeads / $totalEmployees * 100) : 0 }}% of workforce
                </div>
            </div>
        @else
            <div class="kpi-card kpi-teal">
                <div class="kpi-head"><div class="kpi-icon"><i class="bi bi-activity"></i></div></div>
                <div class="kpi-label">Recent activity</div>
                <div class="kpi-value">{{ $recentLeaveActivity->count() }}</div>
                <div class="kpi-foot">Last actions taken</div>
            </div>
        @endif
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card kpi-dark">
            <div class="kpi-head">
                <div class="kpi-icon"><i class="bi bi-hourglass-split"></i></div>
                <span class="kpi-chip">{{ $pendingCount ? 'Action needed' : 'All clear' }}</span>
            </div>
            <div class="kpi-label">Pending approvals</div>
            <div class="kpi-value">{{ $pendingCount }}</div>
            <div class="kpi-foot">
                @if($presentToday !== null) {{ $presentToday }} present today @else Awaiting HR action @endif
            </div>
        </div>
    </div>
</div>

{{-- Leave Overview (chart) + Leave Applications --}}
<div class="row g-3 mb-3">
    <div class="col-12 col-lg-6">
        <div class="section-card compact d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="section-title"><span class="title-icon ti-orange"><i class="bi bi-bar-chart-fill"></i></span>Leave overview</div>
                <div class="d-flex align-items-center gap-2">
                    <span class="mini-stat"><b>{{ $totalLeaves }}</b> requests</span>
                    <span class="pill-btn">{{ $months[$half] }} – {{ $months[$half + 5] }} {{ now()->year }}</span>
                </div>
            </div>
            <div class="chart">
                @foreach(array_slice($months, $half, 6, true) as $i => $m)
                    @php
                        $key = $i + 1;
                        $val = $monthlyLeaves[$key] ?? 0;
                        $pct = round($val / $maxLeave * 100);
                    @endphp
                    <div class="chart-col {{ $peakKey === $key ? 'peak' : '' }}">
                        <div class="chart-track">
                            <div class="chart-bar" style="height:{{ max(5, $pct) }}%;">
                                <span class="chart-val">{{ $val }}</span>
                            </div>
                        </div>
                        <span class="chart-label">{{ $m }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="section-card compact">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="section-title"><span class="title-icon ti-violet"><i class="bi bi-calendar-check-fill"></i></span>Leave applications</div>
                <a href="{{ route('hr_admin.employee_leave.index') }}" class="pill-btn">View all</a>
            </div>
            @forelse($leaveApplications as $leave)
                @php
                    $state = $leave->status ?? 'pending';
                    $state = in_array($state, ['approved', 'pending', 'rejected']) ? $state : 'pending';
                @endphp
                <div class="leave-row">
                    <div class="avatar-circle {{ $avClass($leave->employee->name ?? '?') }}">{{ strtoupper(substr($leave->employee->name ?? '?', 0, 2)) }}</div>
                    <div>
                        <div class="leave-name">{{ $leave->employee->name ?? 'Unknown' }}</div>
                        <div class="leave-reason">{{ $leave->leaveType->name ?? ($leave->reason ?? 'Leave') }}</div>
                    </div>
                    <span class="status-pill status-{{ $state }}">{{ ucfirst($state) }}</span>
                </div>
            @empty
                <div class="text-center py-5" style="color:#B2ADA7;font-size:.85rem;">No leave applications yet.</div>
            @endforelse
        </div>
    </div>
</div>

{{-- Employee Status + HR Final Approval Queue --}}
<div class="row g-3 mb-3">
    <div class="col-12 col-lg-5">
        <div class="section-card">
            <div class="d-flex justify-content-between align-items-center">
                <div class="section-title"><span class="title-icon ti-teal"><i class="bi bi-pie-chart-fill"></i></span>Employee status</div>
                <a href="{{ $empIndexUrl }}" class="pill-btn">View all</a>
            </div>
            <div class="status-total">
                <strong>{{ $totalEmployees }}</strong>
                <span>Total employees &amp; staff</span>
            </div>

            @if(count($employeeStatus))
                <div class="status-stack">
                    @foreach($employeeStatus as $s)
                        <span style="width:{{ round($s['count'] / $statusTotal * 100) }}%; background:{{ $s['color'] }};"></span>
                    @endforeach
                </div>
                @foreach($employeeStatus as $s)
                    <div class="status-row">
                        <span class="dot" style="background:{{ $s['color'] }};"></span>
                        <span>{{ $s['label'] }}</span>
                        <span class="count">{{ $s['count'] }} {{ \Illuminate\Support\Str::plural('person', $s['count']) }}</span>
                        <span class="pct">{{ round($s['count'] / $statusTotal * 100) }}%</span>
                    </div>
                @endforeach
            @else
                <div class="text-center py-4" style="color:#B2ADA7;font-size:.82rem;">
                    Employment-type breakdown will appear here once the data is provided.
                </div>
            @endif
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="section-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="section-title"><span class="title-icon ti-amber"><i class="bi bi-patch-check-fill"></i></span>HR final approval queue</div>
                <a href="{{ route('hr_admin.employee_leave.index') }}" class="link-brand">View all requests</a>
            </div>
            <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Employee / Dept</th>
                        @if($tlEnabled)
                            <th class="d-none d-sm-table-cell">TL status</th>
                        @endif
                        <th>Period</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaveQueue as $leave)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle {{ $avClass($leave->employee->name ?? '?') }}">
                                    {{ strtoupper(substr($leave->employee->name ?? 'NA', 0, 2)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600;">{{ $leave->employee->name ?? 'N/A' }}</div>
                                    <div style="font-size:.74rem;color:var(--muted);">
                                        {{ $leave->employee->department->name ?? 'N/A' }}
                                        • {{ $leave->employee->designation ?? 'N/A' }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        @if($tlEnabled)
                        <td class="d-none d-sm-table-cell">
                            @if($leave->tl_status === 'recommended')
                                <span class="badge-approved"><i class="bi bi-check-circle me-1"></i>Recommended by TL</span>
                            @elseif($leave->tl_status === 'pending')
                                <span class="badge-pending"><i class="bi bi-hourglass-split me-1"></i>Awaiting TL</span>
                            @elseif($leave->tl_status === 'not_recommended')
                                <span class="badge-declined">Declined by TL</span>
                            @else
                                <span class="badge-neutral">No TL review</span>
                            @endif
                        </td>
                        @endif

                        <td style="font-size:.8rem;">
                            {{ \Carbon\Carbon::parse($leave->from_date)->format('M d') }} -
                            {{ \Carbon\Carbon::parse($leave->to_date)->format('M d') }}
                        </td>
                        <td>
                            @php $waitingForTl = $tlEnabled && $leave->tl_status === 'pending'; @endphp
                            <div class="d-flex gap-1 align-items-center flex-wrap">
                                @if(! $waitingForTl)
                                    <form method="POST" action="{{ route('hr.leave.approve', $leave->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-approve">Approve</button>
                                    </form>
                                    <button type="button" class="btn-reject" onclick="openRejectModal({{ $leave->id }})">
                                        Reject
                                    </button>
                                @else
                                    <span class="waiting-tl"><i class="bi bi-hourglass-split"></i> Waiting for TL</span>
                                @endif
                                <a href="{{ route('hr.leave.show', $leave->id) }}" class="btn-view">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ $tlEnabled ? 4 : 3 }}">
                            <div class="empty-block">
                                <i class="bi bi-check2-all" style="color:#A7F3D0;"></i>
                                No pending approvals.
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>

{{-- Employee list + Recently approved (stacked) | System activity log --}}
<div class="row g-3 mb-3">
    <div class="col-12 col-lg-6">
        <div class="d-flex flex-column gap-3 h-100">
            <div class="section-card stack-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="section-title"><span class="title-icon ti-blue"><i class="bi bi-people-fill"></i></span>Employee list</div>
                    <a href="{{ $empIndexUrl }}" class="pill-btn">View all</a>
                </div>

                @if($recentEmployees->isEmpty())
                    <div class="text-center py-4" style="color:#B2ADA7;font-size:.88rem;">No employees yet.</div>
                @else
                @php
                    $empColors = [
                        'permanent'  => '#3B82F6',
                        'probation'  => '#F59E0B',
                        'internship' => '#10B981',
                        'trainee'    => '#8B5CF6',
                    ];
                @endphp
                <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Department</th>
                            <th class="d-none d-sm-table-cell">Employment</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentEmployees as $emp)
                        @php
                            $es = $emp->employment_status ?? 'permanent';
                            $ws = $emp->status ?? 'active';
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-circle {{ $avClass($emp->name ?? '?') }}">{{ strtoupper(substr($emp->name ?? '?', 0, 2)) }}</div>
                                    <div>
                                        <div style="font-weight:600;">{{ $emp->name }}</div>
                                        <div style="font-size:.74rem;color:var(--muted);">{{ $emp->designation ?? ($emp->employee_id ?? $emp->email) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $emp->department->name ?? '—' }}</td>
                            <td class="d-none d-sm-table-cell"><span style="color:{{ $empColors[$es] ?? '#4A4A4A' }};font-weight:600;font-size:.8rem;">{{ ucfirst($es) }}</span></td>
                            <td>
                                <span class="status-pill {{ $ws === 'active' ? 'status-approved' : ($ws === 'pending' ? 'status-pending' : 'status-rejected') }}" style="margin-left:0;">{{ ucfirst($ws) }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route($empShowRoute, $emp->id) }}" class="pill-btn" aria-label="View {{ $emp->name }}"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
                @endif
            </div>

            <div class="section-card stack-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="section-title"><span class="title-icon ti-green"><i class="bi bi-check2-circle"></i></span>Recently approved leaves</div>
                    <span style="font-size:.75rem;color:var(--muted);">HR and Admin approvals</span>
                </div>

                @if($approvedLeaves->isEmpty())
                    <div class="text-center py-4" style="color:#B2ADA7;font-size:.88rem;">No leaves approved yet.</div>
                @else
                <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Leave type</th>
                            <th>Period</th>
                            <th class="d-none d-sm-table-cell">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($approvedLeaves->take(4) as $leave)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-circle {{ $avClass($leave->employee->name ?? '?') }}">{{ strtoupper(substr($leave->employee->name ?? '?', 0, 2)) }}</div>
                                    <div style="font-weight:600;">{{ $leave->employee->name ?? 'Unknown' }}</div>
                                </div>
                            </td>
                            <td>{{ $leave->leaveType->name ?? '—' }}</td>
                            <td style="font-size:.8rem;">
                                {{ \Carbon\Carbon::parse($leave->from_date)->format('M d') }} -
                                {{ \Carbon\Carbon::parse($leave->to_date)->format('M d') }}
                            </td>
                            <td class="d-none d-sm-table-cell"><span class="status-pill status-approved">Approved</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="section-card">
            <div class="section-title mb-2"><span class="title-icon ti-pink"><i class="bi bi-activity"></i></span>System activity log</div>

            @forelse($recentLeaveActivity as $activity)
                <div class="activity-item">
                    <strong>{{ $activity->title }}</strong>
                    <p>
                        {{ $activity->desc }}
                        @if($activity->approver === 'hr_admin')
                            <span class="badge-by-hr ms-1">by HR</span>
                        @elseif($activity->approver === 'super_admin')
                            <span class="badge-by-admin ms-1">by Admin</span>
                        @endif
                    </p>
                    <span class="time">{{ optional($activity->created_at)->diffForHumans() }}</span>
                </div>
            @empty
                <div class="empty-block">
                    <i class="bi bi-clock-history"></i>
                    No recent activity.
                </div>
            @endforelse

            <div class="mt-3">
                <a href="{{ route('hr_admin.employee_activity.index') }}" class="pill-btn d-block text-center w-100" style="padding:8px;">
                    View full audit log
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Reject Modal --}}
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:14px;border:1px solid var(--line);">
            <div class="modal-header" style="border-bottom:1px solid #F4F4F0;">
                <h6 class="modal-title" style="font-family:'Outfit',sans-serif;font-weight:700;">
                    Reject leave request
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <label style="font-size:.82rem;font-weight:600;color:#4A4A4A;margin-bottom:7px;display:block;">
                        Rejection note <span class="text-danger">*</span>
                    </label>
                    <textarea name="hr_note" rows="4" required
                              style="width:100%;border:1px solid var(--line);border-radius:8px;padding:10px 14px;font-size:.88rem;resize:vertical;"
                              placeholder="Reason for rejection..."></textarea>
                </div>
                <div class="modal-footer" style="border-top:1px solid #F4F4F0;">
                    <button type="button" class="btn btn-sm"
                            style="background:#fff;border:1px solid var(--line);border-radius:8px;font-weight:600;"
                            data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm"
                            style="background:#DC2626;color:#fff;border:none;border-radius:8px;font-weight:600;padding:8px 20px;">
                        Confirm reject
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const HR_LEAVE_REJECT_URL = "{{ route('hr.leave.reject', '__ID__') }}";

function openRejectModal(leaveId) {
    document.getElementById('rejectForm').action = HR_LEAVE_REJECT_URL.replace('__ID__', leaveId);
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}
</script>
@endpush