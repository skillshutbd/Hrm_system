@extends('admin.layouts.admin')

@section('title', 'Department List - Skills Hut Ltd')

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

    /* Hero */
    .hero { position: relative; overflow: hidden; border-radius: 20px; padding: 24px 28px; color: #fff; box-shadow: var(--shadow);
            background: linear-gradient(120deg, #1F1A17 0%, #3B2519 55%, #7A3A1C 100%); }
    .hero::before { content: ""; position: absolute; right: -60px; top: -90px; width: 300px; height: 300px; border-radius: 50%; background: radial-gradient(circle, rgba(255,94,43,.55), transparent 70%); }
    .hero::after { content: ""; position: absolute; left: 35%; bottom: -120px; width: 240px; height: 240px; border-radius: 50%; background: radial-gradient(circle, rgba(255,160,90,.22), transparent 70%); }
    .hero > * { position: relative; z-index: 1; }
    .hero-title { font-family: 'Outfit', sans-serif; font-size: 1.7rem; font-weight: 700; margin: 0 0 4px; }
    .hero-sub { color: rgba(255,255,255,.72); font-size: .88rem; margin: 0; }
    .hero-chip { display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.18); border-radius: 20px; padding: 4px 12px; font-size: .74rem; margin-bottom: 10px; }
    .btn-add { background: var(--brand); color: #fff; border: none; border-radius: 10px; font-weight: 600; font-size: .88rem; padding: 10px 20px; text-decoration: none; box-shadow: 0 6px 16px rgba(255,94,43,.4); transition: background .2s, transform .2s; white-space: nowrap; }
    .btn-add:hover { background: var(--brand-dark); color: #fff; transform: translateY(-1px); }

    /* KPI cards */
    .kpi-card { position: relative; overflow: hidden; border-radius: 18px; padding: 20px; height: 100%; color: #fff; box-shadow: var(--shadow); transition: transform .2s, box-shadow .2s; }
    .kpi-card:hover { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(31,26,23,.16); }
    .kpi-card::after { content: ""; position: absolute; right: -34px; bottom: -44px; width: 140px; height: 140px; border-radius: 50%; background: rgba(255,255,255,.13); }
    .kpi-card > * { position: relative; z-index: 1; }
    .kpi-violet { background: linear-gradient(135deg, #6D4AFF 0%, #A78BFA 100%); }
    .kpi-green  { background: linear-gradient(135deg, #0D9488 0%, #34D399 100%); }
    .kpi-slate  { background: linear-gradient(135deg, #1F2937 0%, #475569 100%); }
    .kpi-orange { background: linear-gradient(135deg, #FF5E2B 0%, #FF9A5C 100%); }
    .kpi-icon { width: 42px; height: 42px; border-radius: 12px; background: rgba(255,255,255,.22); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
    .kpi-label { font-size: .8rem; opacity: .92; margin-top: 14px; }
    .kpi-value { font-family: 'Outfit', sans-serif; font-size: 2.2rem; font-weight: 700; line-height: 1.1; margin: 2px 0 8px; }
    .kpi-foot { font-size: .74rem; opacity: .9; }
    .kpi-bar { height: 6px; border-radius: 6px; background: rgba(255,255,255,.3); overflow: hidden; margin-bottom: 8px; }
    .kpi-bar span { display: block; height: 100%; border-radius: 6px; background: #fff; }
    .insight-text { font-family: 'Outfit', sans-serif; font-size: 1.05rem; font-weight: 600; line-height: 1.4; margin-top: 12px; }

    /* Filter tabs */
    .status-tabs { display: flex; gap: 8px; margin-bottom: 16px; flex-wrap: wrap; }
    .status-tab { display: inline-flex; align-items: center; gap: 8px; border: 1px solid var(--line); background: #fff; color: #4A4A4A; border-radius: 24px; padding: 8px 16px; font-size: .84rem; font-weight: 600; text-decoration: none; box-shadow: 0 1px 2px rgba(31,26,23,.04); transition: all .2s; }
    .status-tab:hover { background: var(--brand-soft); color: var(--brand); border-color: #FFD3C2; }
    .status-tab .count { font-size: .74rem; font-weight: 700; background: var(--tint); color: var(--muted); border-radius: 20px; padding: 1px 8px; }
    .status-tab.active-tab { background: var(--brand); border-color: var(--brand); color: #fff; box-shadow: 0 6px 16px rgba(255,94,43,.35); }
    .status-tab.active-tab .count { background: rgba(255,255,255,.25); color: #fff; }

    /* Table card */
    .dept-table-wrap { border: 1px solid var(--line); border-radius: 18px; overflow: hidden; background: #fff; box-shadow: var(--shadow); }
    .dept-table { width: 100%; margin: 0; }
    .dept-table thead th { font-size: .72rem; font-weight: 600; color: var(--muted); padding: 14px 20px; border-bottom: none; background: var(--tint); }
    .dept-table tbody tr { border-bottom: 1px solid #F4EFEA; transition: background .15s; }
    .dept-table tbody tr:last-child { border-bottom: none; }
    .dept-table tbody tr:hover { background: #FFFBF8; }
    .dept-table td { padding: 16px 20px; vertical-align: middle; font-size: .88rem; color: var(--ink); }
    .dept-name { font-weight: 600; font-size: .95rem; display: flex; align-items: center; gap: 12px; }
    .dept-desc { color: var(--muted); font-size: .84rem; max-width: 360px; }
    .row-num { display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; border-radius: 8px; background: var(--tint); color: var(--muted); font-size: .76rem; font-weight: 700; }

    /* Gradient avatars */
    .dept-avatar { width: 40px; height: 40px; border-radius: 12px; color: #fff; display: flex; align-items: center; justify-content: center; font-size: .86rem; font-weight: 700; flex-shrink: 0; box-shadow: 0 4px 10px rgba(31,26,23,.12); }
    .dept-avatar.inactive { filter: grayscale(1); opacity: .55; box-shadow: none; }
    .av-0 { background: linear-gradient(135deg, #FF5E2B, #FF9A5C); }
    .av-1 { background: linear-gradient(135deg, #6D4AFF, #A78BFA); }
    .av-2 { background: linear-gradient(135deg, #0D9488, #34D399); }
    .av-3 { background: linear-gradient(135deg, #2563EB, #60A5FA); }
    .av-4 { background: linear-gradient(135deg, #DB2777, #F472B6); }

    /* Status */
    .badge-active { display: inline-flex; align-items: center; gap: 6px; background: #E3F8EC; color: #16A34A; font-size: .78rem; font-weight: 600; padding: 4px 12px; border-radius: 20px; }
    .badge-active::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: #16A34A; }
    .badge-inactive { display: inline-flex; align-items: center; gap: 6px; background: #F1EEEB; color: #7F7F7F; font-size: .78rem; font-weight: 600; padding: 4px 12px; border-radius: 20px; }
    .badge-inactive::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: #B2ADA7; }
    .btn-toggle { border: 1px solid var(--line); background: var(--tint); border-radius: 20px; padding: 4px 13px; font-size: .74rem; font-weight: 600; color: #4A4A4A; transition: all .2s; }
    .btn-toggle:hover { background: var(--brand-soft); border-color: #FFD3C2; color: var(--brand); }

    /* Actions */
    .btn-action { background: var(--tint); border: 1px solid var(--line); color: #4A4A4A; width: 34px; height: 34px; border-radius: 10px; transition: all .2s; font-size: .92rem; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; }
    .btn-action:hover { background: var(--brand-soft); color: var(--brand); border-color: #FFD3C2; }
    .btn-action.delete:hover { background: #FEF2F2; color: #DC2626; border-color: #FCA5A5; }
    .btn-action:focus-visible, .btn-toggle:focus-visible, .status-tab:focus-visible, .btn-add:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }

    .pagination-wrap { padding: 14px 20px; border-top: 1px solid #F4EFEA; background: var(--tint); display: flex; justify-content: space-between; align-items: center; }
    .pagination-info { font-size: .82rem; font-weight: 600; color: var(--muted); }
    .pagination-info b { color: var(--ink); }

    .empty-state { padding: 48px 16px; text-align: center; color: #B2ADA7; font-size: .9rem; }
    .empty-icon { width: 64px; height: 64px; border-radius: 20px; background: var(--brand-soft); color: var(--brand); display: inline-flex; align-items: center; justify-content: center; font-size: 1.8rem; margin-bottom: 12px; }
    .empty-state a { color: var(--brand); font-weight: 600; }

    /* Phones */
    @media (max-width: 575.98px) {
        .hero { padding: 18px; border-radius: 16px; }
        .hero-title { font-size: 1.3rem; }
        .hero .btn-add { width: 100%; justify-content: center; }
        .kpi-card { padding: 14px; border-radius: 16px; }
        .kpi-icon { width: 34px; height: 34px; font-size: 1rem; border-radius: 10px; }
        .kpi-value { font-size: 1.7rem; }
        .kpi-label { font-size: .74rem; margin-top: 10px; }
        .insight-text { font-size: .86rem; margin-top: 8px; }
        .dept-table thead th, .dept-table td { padding: 12px 10px; }
        .dept-avatar { width: 34px; height: 34px; font-size: .76rem; border-radius: 10px; }
        .dept-name { gap: 10px; font-size: .88rem; }
        .pagination-wrap { padding: 12px 14px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .kpi-card, .btn-add { transition: none; }
        .kpi-card:hover, .btn-add:hover { transform: none; }
    }
</style>
@endpush

@section('content')
@php
    $avClass   = fn ($n) => 'av-' . (crc32((string) $n) % 5);
    $activePct = $totalCount ? round($activeCount / $totalCount * 100) : 0;
@endphp

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success py-2 px-3 mb-3 rounded-3" style="font-size:.88rem;">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger py-2 px-3 mb-3 rounded-3" style="font-size:.88rem;">
            <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
        </div>
    @endif

    {{-- Hero --}}
    <div class="hero mb-3">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
            <div>
                <span class="hero-chip"><i class="bi bi-diagram-3"></i>Organization</span>
                <h1 class="hero-title">Department List</h1>
                <p class="hero-sub">Manage and monitor organizational structures across the enterprise.</p>
            </div>
            <a href="{{ route('admin.department.create') }}" class="btn-add d-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i> Add Department
            </a>
        </div>
    </div>

    {{-- KPI Row --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="kpi-card kpi-violet">
                <div class="kpi-icon"><i class="bi bi-diagram-3-fill"></i></div>
                <div class="kpi-label">Total departments</div>
                <div class="kpi-value">{{ str_pad($totalCount, 2, '0', STR_PAD_LEFT) }}</div>
                <div class="kpi-foot">Across the company</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="kpi-card kpi-green">
                <div class="kpi-icon"><i class="bi bi-check-circle-fill"></i></div>
                <div class="kpi-label">Active departments</div>
                <div class="kpi-value">{{ str_pad($activeCount, 2, '0', STR_PAD_LEFT) }}</div>
                <div class="kpi-foot">Currently running</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="kpi-card kpi-slate">
                <div class="kpi-icon"><i class="bi bi-pause-circle-fill"></i></div>
                <div class="kpi-label">Inactive departments</div>
                <div class="kpi-value">{{ str_pad($inactiveCount, 2, '0', STR_PAD_LEFT) }}</div>
                <div class="kpi-foot">Switched off</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="kpi-card kpi-orange">
                <div class="kpi-icon"><i class="bi bi-lightning-charge-fill"></i></div>
                @if($totalCount > 0)
                    <div class="insight-text">{{ $activeCount }} of {{ $totalCount }} department(s) are active.</div>
                    <div class="kpi-bar mt-2 mb-1"><span style="width:{{ $activePct }}%;"></span></div>
                    <div class="kpi-foot">{{ $activePct }}% active</div>
                @else
                    <div class="insight-text">No departments yet. Add your first department!</div>
                @endif
            </div>
        </div>
    </div>

    {{-- Status Filter Tabs --}}
    <div class="status-tabs">
        <a href="{{ route('admin.department.index') }}"
           class="status-tab {{ !$currentStatus ? 'active-tab' : '' }}">
            All <span class="count">{{ $totalCount }}</span>
        </a>
        <a href="{{ route('admin.department.index', ['status' => 'active']) }}"
           class="status-tab {{ $currentStatus === 'active' ? 'active-tab' : '' }}">
            Active <span class="count">{{ $activeCount }}</span>
        </a>
        <a href="{{ route('admin.department.index', ['status' => 'inactive']) }}"
           class="status-tab {{ $currentStatus === 'inactive' ? 'active-tab' : '' }}">
            Inactive <span class="count">{{ $inactiveCount }}</span>
        </a>
    </div>

    {{-- Table --}}
    <div class="dept-table-wrap">
        <div class="table-responsive">
        <table class="dept-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Department Name</th>
                    <th class="d-none d-md-table-cell">Description</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($departments as $department)
                <tr>
                    <td><span class="row-num">{{ $loop->iteration }}</span></td>
                    <td>
                        <div class="dept-name">
                            <span class="dept-avatar {{ $avClass($department->name) }} {{ $department->status === 'inactive' ? 'inactive' : '' }}">{{ strtoupper(substr($department->name, 0, 2)) }}</span>
                            {{ $department->name }}
                        </div>
                    </td>
                    <td class="d-none d-md-table-cell dept-desc">
                        {{ $department->description ?? '—' }}
                    </td>
                    <td>
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            @if($department->status === 'active')
                                <span class="badge-active">Active</span>
                            @else
                                <span class="badge-inactive">Inactive</span>
                            @endif

                            <form method="POST" action="{{ route('admin.department.toggle-status', $department->id) }}" style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-toggle">
                                    {{ $department->status === 'active' ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.department.edit', $department->id) }}" class="btn-action" aria-label="Edit {{ $department->name }}">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.department.destroy', $department->id) }}" style="display:inline;" onsubmit="return confirm('Delete this department?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action delete" aria-label="Delete {{ $department->name }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <span class="empty-icon"><i class="bi bi-diagram-3"></i></span>
                            <div>
                                @if($currentStatus)
                                    No {{ $currentStatus }} departments found.
                                @else
                                    No departments found. <a href="{{ route('admin.department.create') }}">Add one now.</a>
                                @endif
                            </div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>

        {{-- Footer --}}
        <div class="pagination-wrap">
            <span class="pagination-info">
                Showing <b>{{ $departments->count() }}</b> of <b>{{ $totalCount }}</b> department(s)
            </span>
        </div>
    </div>

@endsection