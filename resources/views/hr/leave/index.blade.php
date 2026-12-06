@extends('hr.layouts.hr')

@section('title', 'Leave Management - Skills Hut Ltd')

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

    /* KPI cards */
    .kpi-card { position: relative; overflow: hidden; border-radius: 18px; padding: 18px 20px; height: 100%; color: #fff; box-shadow: var(--shadow); transition: transform .2s, box-shadow .2s; }
    .kpi-card:hover { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(31,26,23,.16); }
    .kpi-card::after { content: ""; position: absolute; right: -34px; bottom: -44px; width: 130px; height: 130px; border-radius: 50%; background: rgba(255,255,255,.13); }
    .kpi-card > * { position: relative; z-index: 1; }
    .kpi-amber  { background: linear-gradient(135deg, #F59E0B 0%, #FBBF24 100%); }
    .kpi-teal   { background: linear-gradient(135deg, #0D9488 0%, #34D399 100%); }
    .kpi-violet { background: linear-gradient(135deg, #6D4AFF 0%, #A78BFA 100%); }
    .kpi-icon { width: 40px; height: 40px; border-radius: 12px; background: rgba(255,255,255,.22); display: flex; align-items: center; justify-content: center; font-size: 1.15rem; }
    .kpi-label { font-size: .8rem; opacity: .95; margin-top: 12px; }
    .kpi-value { font-family: 'Outfit', sans-serif; font-size: 2rem; font-weight: 700; line-height: 1.1; margin-top: 2px; }

    /* Filter bar */
    .filter-bar { background: #fff; border: 1px solid var(--line); border-radius: 16px; padding: 14px 18px; box-shadow: var(--shadow); }
    .filter-label { font-size: .72rem; font-weight: 600; color: var(--muted); margin-bottom: 5px; }
    .filter-select, .filter-date-input { border: 1px solid var(--line); border-radius: 10px; font-size: .84rem; font-weight: 500; padding: 8px 12px; background: var(--tint); color: var(--ink); transition: all .2s; }
    .filter-select { padding-right: 30px; appearance: none; cursor: pointer; }
    .filter-select:hover, .filter-date-input:hover { border-color: #FFD3C2; }
    .filter-select:focus, .filter-date-input:focus { outline: none; border-color: var(--brand); box-shadow: 0 0 0 3px rgba(255,94,43,.12); background: #fff; }
    .btn-export { border: 1px solid var(--line); background: var(--tint); color: #4A4A4A; border-radius: 10px; font-size: .84rem; font-weight: 600; padding: 9px 16px; transition: all .2s; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
    .btn-export:hover { background: var(--brand-soft); color: var(--brand); border-color: #FFD3C2; }
    .btn-export.solid { background: var(--brand); color: #fff; border-color: var(--brand); box-shadow: 0 6px 16px rgba(255,94,43,.35); }
    .btn-export.solid:hover { background: var(--brand-dark); color: #fff; }

    /* Table */
    .leave-table-wrap { background: #fff; border: 1px solid var(--line); border-radius: 18px; overflow: hidden; box-shadow: var(--shadow); }
    .leave-table { width: 100%; margin: 0; }
    .leave-table thead th { font-size: .72rem; font-weight: 600; color: var(--muted); padding: 14px 20px; border-bottom: none; background: var(--tint); white-space: nowrap; }
    .leave-table tbody tr { border-bottom: 1px solid #F4EFEA; transition: background .15s; }
    .leave-table tbody tr:last-child { border-bottom: none; }
    .leave-table tbody tr:hover { background: #FFFBF8; }
    .leave-table td { padding: 16px 20px; vertical-align: middle; font-size: .86rem; color: var(--ink); }

    .emp-avatar { width: 40px; height: 40px; border-radius: 50%; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: .85rem; flex-shrink: 0; }
    .av-0 { background: linear-gradient(135deg, #FF5E2B, #FF9A5C); }
    .av-1 { background: linear-gradient(135deg, #6D4AFF, #A78BFA); }
    .av-2 { background: linear-gradient(135deg, #0D9488, #34D399); }
    .av-3 { background: linear-gradient(135deg, #2563EB, #60A5FA); }
    .av-4 { background: linear-gradient(135deg, #DB2777, #F472B6); }
    .emp-name { font-size: .92rem; font-weight: 600; color: var(--ink); }
    .emp-role { font-size: .76rem; color: var(--muted); }
    .duration-date { font-size: .86rem; color: var(--ink); }
    .duration-year { font-size: .74rem; color: #B2ADA7; }
    .days-count { font-size: .86rem; font-weight: 600; color: var(--ink); }

    .badge-pending  { display: inline-block; background: #FEF3C7; color: #D97706; font-size: .76rem; font-weight: 600; padding: 4px 12px; border-radius: 20px; }
    .badge-approved { display: inline-block; background: #E3F8EC; color: #16A34A; font-size: .76rem; font-weight: 600; padding: 4px 12px; border-radius: 20px; }
    .badge-rejected { display: inline-block; background: #FDE8E8; color: #DC2626; font-size: .76rem; font-weight: 600; padding: 4px 12px; border-radius: 20px; }
    .tl-status-tag { font-size: .72rem; color: var(--muted); margin-top: 4px; display: block; }
    .waiting-tl { font-size: .76rem; color: #D97706; font-weight: 600; white-space: nowrap; }

    .btn-approve { background: var(--brand); color: #fff; border: none; border-radius: 8px; font-size: .78rem; font-weight: 600; padding: 6px 14px; transition: all .2s; display: flex; align-items: center; gap: 4px; box-shadow: 0 4px 10px rgba(255,94,43,.3); }
    .btn-approve:hover { background: var(--brand-dark); color: #fff; }
    .btn-reject { background: #fff; color: #4A4A4A; border: 1px solid var(--line); border-radius: 8px; font-size: .78rem; font-weight: 600; padding: 6px 12px; transition: all .2s; display: flex; align-items: center; gap: 4px; }
    .btn-reject:hover { background: #FEF2F2; color: #DC2626; border-color: #FCA5A5; }
    .btn-view { background: #E6F0FF; color: #2563EB; border: 1px solid #BFDBFE; border-radius: 8px; font-size: .78rem; font-weight: 600; padding: 6px 12px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; transition: all .15s; white-space: nowrap; }
    .btn-view:hover { background: #2563EB; color: #fff; border-color: #2563EB; }
    .btn-approve:focus-visible, .btn-reject:focus-visible, .btn-view:focus-visible, .btn-export:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }

    /* Pagination */
    .pagination-info { font-size: .84rem; font-weight: 600; color: var(--muted); }
    .pagination-info b { color: var(--ink); }
    .pagination { margin-bottom: 0; gap: 4px; }
    .page-link { color: var(--brand); border: 1px solid var(--line); border-radius: 10px !important; font-weight: 600; font-size: .84rem; }
    .page-link:hover { background: var(--brand-soft); color: var(--brand-dark); border-color: #FFD3C2; }
    .page-item.active .page-link { background: var(--brand); border-color: var(--brand); color: #fff; box-shadow: 0 4px 10px rgba(255,94,43,.3); }

    /* Bottom cards */
    .section-card { border-radius: 18px; border: 1px solid var(--line); background: #fff; padding: 20px; height: 100%; box-shadow: var(--shadow); }
    .section-title { display: flex; align-items: center; gap: 10px; font-family: 'Outfit', sans-serif; font-size: 1.02rem; font-weight: 600; color: var(--ink); }
    .title-icon { width: 32px; height: 32px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: .95rem; flex-shrink: 0; }
    .ti-orange { background: #FFF1EB; color: #FF5E2B; }
    .section-sub { font-size: .8rem; color: var(--muted); margin: 6px 0 16px; }
    .insight-num { font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 700; line-height: 1.1; }
    .insight-lbl { font-size: .78rem; font-weight: 600; margin-bottom: 4px; }

    .staff-card { position: relative; overflow: hidden; border-radius: 18px; padding: 20px; color: #fff; height: 100%; box-shadow: var(--shadow);
                  background: linear-gradient(135deg, #1F1A17 0%, #3B2519 55%, #7A3A1C 100%); }
    .staff-card::before { content: ""; position: absolute; right: -50px; top: -70px; width: 220px; height: 220px; border-radius: 50%; background: radial-gradient(circle, rgba(255,94,43,.5), transparent 70%); }
    .staff-card > * { position: relative; z-index: 1; }
    .staff-title { display: flex; align-items: center; gap: 10px; font-family: 'Outfit', sans-serif; font-size: 1.02rem; font-weight: 600; }
    .staff-title .title-icon { background: rgba(255,255,255,.16); color: #fff; }
    .staff-subtitle { font-size: .8rem; color: rgba(255,255,255,.7); margin: 6px 0 16px; }
    .staff-item { background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.12); border-radius: 12px; padding: 10px 14px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
    .staff-item:last-child { margin-bottom: 0; }
    .staff-avatar { width: 38px; height: 38px; border-radius: 50%; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: .8rem; flex-shrink: 0; }
    .staff-name { font-size: .88rem; font-weight: 600; color: #fff; }
    .staff-status { font-size: .74rem; color: rgba(255,255,255,.7); }
    .staff-icon { color: rgba(255,255,255,.75); font-size: 1.05rem; }

    /* Phones */
    @media (max-width: 575.98px) {
        .hero { padding: 18px; border-radius: 16px; }
        .hero-title { font-size: 1.3rem; }
        .kpi-card { padding: 14px; border-radius: 16px; }
        .kpi-icon { width: 34px; height: 34px; font-size: 1rem; border-radius: 10px; }
        .kpi-value { font-size: 1.6rem; }
        .kpi-label { font-size: .74rem; margin-top: 10px; }
        .filter-bar { padding: 14px; }
        .filter-select, .filter-date-input { max-width: 100%; }
        .leave-table thead th, .leave-table td { padding: 12px 10px; }
        .emp-avatar { width: 34px; height: 34px; font-size: .76rem; }
        .section-card, .staff-card { padding: 14px; border-radius: 16px; }
    }

    @media (prefers-reduced-motion: reduce) { .kpi-card { transition: none; } .kpi-card:hover { transform: none; } }
</style>
@endpush

@section('content')
@php
    $avClass = fn ($n) => 'av-' . (crc32((string) $n) % 5);
@endphp

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success py-2 px-3 mb-3 rounded-3" style="font-size:.88rem;">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger py-2 px-3 mb-3 rounded-3" style="font-size:.88rem;">
            <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
        </div>
    @endif

    {{-- Hero --}}
    <div class="hero mb-3">
        <span class="hero-chip"><i class="bi bi-calendar-event"></i>Time off</span>
        <h1 class="hero-title">Leave Management</h1>
        <p class="hero-sub">Review and manage employee time-off requests.</p>
    </div>

    {{-- KPI cards --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-4">
            <div class="kpi-card kpi-amber">
                <div class="kpi-icon"><i class="bi bi-hourglass-split"></i></div>
                <div class="kpi-label">Pending</div>
                <div class="kpi-value">{{ str_pad($pendingCount, 2, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>
        <div class="col-6 col-sm-4">
            <div class="kpi-card kpi-teal">
                <div class="kpi-icon"><i class="bi bi-check-circle-fill"></i></div>
                <div class="kpi-label">Approved today</div>
                <div class="kpi-value">{{ str_pad($approvedTodayCount, 2, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>
        <div class="col-6 col-sm-4">
            <div class="kpi-card kpi-violet">
                <div class="kpi-icon"><i class="bi bi-airplane-fill"></i></div>
                <div class="kpi-label">On leave today</div>
                <div class="kpi-value">{{ str_pad($onLeaveTodayCount, 2, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('hr_admin.employee_leave.index') }}"
          class="filter-bar d-flex align-items-end justify-content-between flex-wrap gap-3 mb-3">

        <div class="d-flex align-items-end gap-3 flex-wrap">
            <div>
                <div class="filter-label">Leave type</div>
                <select name="leave_type_id" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Types</option>
                    @foreach($leaveTypes as $type)
                        <option value="{{ $type->id }}" {{ request('leave_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <div class="filter-label">Status</div>
                <select name="status" class="filter-select" onchange="this.form.submit()">
                    <option value="all" {{ !request('status') || request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                    <option value="pending"  {{ request('status') == 'pending'  ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <div>
                <div class="filter-label">From</div>
                <input type="date" name="from" class="filter-date-input" value="{{ request('from') }}" onchange="this.form.submit()">
            </div>

            <div>
                <div class="filter-label">To</div>
                <input type="date" name="to" class="filter-date-input" value="{{ request('to') }}" onchange="this.form.submit()">
            </div>

            @if(request()->hasAny(['leave_type_id', 'status', 'from', 'to']))
                <a href="{{ route('hr_admin.employee_leave.index') }}" class="btn-export">
                    <i class="bi bi-x-lg"></i> Clear
                </a>
            @endif
        </div>

        <a href="{{ route('hr_admin.leave.export-csv', request()->query()) }}" class="btn-export solid">
            <i class="bi bi-download"></i> Export
        </a>
    </form>

    {{-- Table --}}
    <div class="leave-table-wrap mb-3">
        <div class="table-responsive">
        <table class="leave-table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th class="d-none d-md-table-cell">Leave Type</th>
                    <th>Duration</th>
                    <th class="d-none d-sm-table-cell">Days</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaves as $leave)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="emp-avatar {{ $avClass($leave->employee->name ?? '?') }}">{{ strtoupper(substr($leave->employee->name ?? '?', 0, 2)) }}</div>
                            <div>
                                <div class="emp-name">{{ $leave->employee->name ?? 'Unknown' }}</div>
                                <div class="emp-role">
                                    {{ $leave->employee->designation ?? '' }}
                                    @if($leave->employee?->department) • {{ $leave->employee->department->name }} @endif
                                </div>
                                <div class="emp-role d-md-none">{{ $leave->leaveType->name ?? '—' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="d-none d-md-table-cell"><span>{{ $leave->leaveType->name ?? '—' }}</span></td>
                    <td>
                        <div class="duration-date">
                            {{ \Carbon\Carbon::parse($leave->from_date)->format('M d') }} -
                            {{ \Carbon\Carbon::parse($leave->to_date)->format('M d') }}
                        </div>
                        <div class="duration-year">{{ \Carbon\Carbon::parse($leave->from_date)->format('Y') }}</div>
                    </td>
                    <td class="d-none d-sm-table-cell"><span class="days-count">{{ $leave->duration }} {{ $leave->duration == 1 ? 'Day' : 'Days' }}</span></td>
                    <td>
                        @if($leave->status === 'pending')
                            <span class="badge-pending">Pending</span>

                            {{-- TL-related text only when TL mode is ON --}}
                            @if($tlEnabled)
                                @if($leave->tl_status === 'recommended')
                                    <span class="tl-status-tag">Recommended by TL</span>
                                @elseif($leave->tl_status === 'not_recommended')
                                    <span class="tl-status-tag">Declined by TL</span>
                                @elseif($leave->tl_status === 'pending')
                                    <span class="tl-status-tag">Awaiting TL</span>
                                @endif
                            @endif
                        @elseif($leave->status === 'approved')
                            <span class="badge-approved">Approved</span>
                        @else
                            <span class="badge-rejected">Rejected</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            @if($leave->status === 'pending')
                                @if(! $leave->waiting_for_tl)
                                    <form method="POST" action="{{ route('hr.leave.approve', $leave->id) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn-approve"><i class="bi bi-check"></i> Approve</button>
                                    </form>
                                    <button type="button" class="btn-reject" onclick="openAdminLeaveRejectModal({{ $leave->id }})">
                                        <i class="bi bi-x"></i> Reject
                                    </button>
                                @else
                                    <span class="waiting-tl"><i class="bi bi-hourglass-split"></i> Waiting for TL</span>
                                @endif
                            @endif

                            {{-- View Button --}}
                            <a href="{{ route('hr.leave.show', $leave->id) }}" class="btn-view">
                                <i class="bi bi-eye"></i> View
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5" style="color:#B2ADA7;">
                        <i class="bi bi-calendar2-x d-block mb-2" style="font-size:2rem;"></i>
                        No leave requests found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <span class="pagination-info">
            Showing <b>{{ $leaves->firstItem() ?? 0 }}–{{ $leaves->lastItem() ?? 0 }}</b> of <b>{{ $leaves->total() }}</b> requests
        </span>
        {{ $leaves->links() }}
    </div>

    {{-- Bottom --}}
    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <div class="section-card">
                <div class="section-title"><span class="title-icon ti-orange"><i class="bi bi-lightning-charge-fill"></i></span>Quick insight</div>
                <div class="section-sub">Snapshot of current leave activity.</div>
                <div class="d-flex flex-wrap gap-4">
                    <div>
                        <div class="insight-lbl" style="color:var(--muted);">Total requests</div>
                        <div class="insight-num" style="color:var(--ink);">{{ $leaves->total() }}</div>
                    </div>
                    <div>
                        <div class="insight-lbl" style="color:#D97706;">Pending</div>
                        <div class="insight-num" style="color:#D97706;">{{ $pendingCount }}</div>
                    </div>
                    <div>
                        <div class="insight-lbl" style="color:#16A34A;">Approved today</div>
                        <div class="insight-num" style="color:#16A34A;">{{ $approvedTodayCount }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Staff on Leave --}}
        <div class="col-12 col-lg-5">
            <div class="staff-card">
                <div class="staff-title"><span class="title-icon"><i class="bi bi-airplane-fill"></i></span>Staff on leave</div>
                <div class="staff-subtitle">Currently out of office.</div>

                @forelse($staffOnLeave as $sl)
                <div class="staff-item">
                    <div class="d-flex align-items-center gap-3">
                        <div class="staff-avatar {{ $avClass($sl->employee->name ?? '?') }}">{{ strtoupper(substr($sl->employee->name ?? '?', 0, 2)) }}</div>
                        <div>
                            <div class="staff-name">{{ $sl->employee->name ?? 'Unknown' }}</div>
                            <div class="staff-status">
                                Returning {{ \Carbon\Carbon::parse($sl->to_date)->isToday() ? 'today' : \Carbon\Carbon::parse($sl->to_date)->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                    <i class="bi bi-airplane staff-icon"></i>
                </div>
                @empty
                <div style="font-size:.85rem; color:rgba(255,255,255,.75); text-align:center; padding:20px 0;">
                    No one is on leave today.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Reject Modal --}}
    <div class="modal fade" id="adminLeaveRejectModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:14px;border:1px solid var(--line);">
                <div class="modal-header" style="border-bottom:1px solid #F4F4F0;">
                    <h6 class="modal-title" style="font-family:'Outfit',sans-serif;font-weight:700;">Reject leave request</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="adminLeaveRejectForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <label style="font-size:.82rem;font-weight:600;color:#4A4A4A;margin-bottom:7px;display:block;">
                            Reason for rejection <span class="text-danger">*</span>
                        </label>
                        <textarea name="hr_note" rows="4" required
                                  style="width:100%;border:1px solid var(--line);border-radius:8px;padding:10px 14px;font-size:.88rem;resize:vertical;"
                                  placeholder="Explain why this leave is being rejected..."></textarea>
                    </div>
                    <div class="modal-footer" style="border-top:1px solid #F4F4F0;">
                        <button type="button" class="btn btn-sm" style="background:#fff;border:1px solid var(--line);border-radius:8px;font-weight:600;" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-sm" style="background:#DC2626;color:#fff;border:none;border-radius:8px;font-weight:600;padding:8px 20px;">Reject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    function openAdminLeaveRejectModal(leaveId) {
        const url = "{{ route('hr.leave.reject', ':id') }}".replace(':id', leaveId);
        document.getElementById('adminLeaveRejectForm').action = url;
        new bootstrap.Modal(document.getElementById('adminLeaveRejectModal')).show();
    }
</script>
@endpush