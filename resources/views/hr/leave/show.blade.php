@extends('hr.layouts.hr')

@section('title', 'Leave Request Detail - Skills Hut Ltd')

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

/* ── Breadcrumb ─────────────────────────────── */
.breadcrumb-custom { font-size: .8rem; color: var(--muted); display: flex; align-items: center; flex-wrap: wrap; gap: 6px; margin-bottom: 14px; }
.breadcrumb-custom a { color: var(--brand); text-decoration: none; font-weight: 600; }
.breadcrumb-custom a:hover { text-decoration: underline; }
.breadcrumb-custom i { font-size: .65rem; color: #B2ADA7; }

/* ── Hero ───────────────────────────────────── */
.hero { position: relative; overflow: hidden; border-radius: 20px; padding: 24px 28px; color: #fff; box-shadow: var(--shadow);
        background: linear-gradient(120deg, #1F1A17 0%, #3B2519 55%, #7A3A1C 100%); }
.hero::before { content: ""; position: absolute; right: -60px; top: -90px; width: 300px; height: 300px; border-radius: 50%; background: radial-gradient(circle, rgba(255,94,43,.55), transparent 70%); }
.hero::after { content: ""; position: absolute; left: 35%; bottom: -120px; width: 240px; height: 240px; border-radius: 50%; background: radial-gradient(circle, rgba(255,160,90,.22), transparent 70%); }
.hero > * { position: relative; z-index: 1; }
.hero-title { font-family: 'Outfit', sans-serif; font-size: 1.6rem; font-weight: 700; margin: 0 0 4px; }
.hero-sub { color: rgba(255,255,255,.72); font-size: .88rem; margin: 0; }
.hero-chip { display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.18); border-radius: 20px; padding: 4px 12px; font-size: .74rem; margin-bottom: 10px; }
.btn-back { background: rgba(255,255,255,.12); color: #fff; border: 1px solid rgba(255,255,255,.25); border-radius: 10px; padding: 9px 18px; font-size: .86rem; font-weight: 600; transition: all .2s; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; }
.btn-back:hover { background: rgba(255,255,255,.22); color: #fff; }

/* ── Cards ──────────────────────────────────── */
.info-card { background: #fff; border: 1px solid var(--line); border-radius: 18px; padding: 22px; box-shadow: var(--shadow); }
.section-title { font-family: 'Outfit', sans-serif; font-size: 1rem; font-weight: 600; color: var(--ink); padding-bottom: 12px; border-bottom: 1px solid #F4EFEA; margin-bottom: 14px; display: flex; align-items: center; gap: 10px; }
.title-icon { width: 32px; height: 32px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: .95rem; flex-shrink: 0; }
.ti-orange { background: #FFF1EB; color: #FF5E2B; }
.ti-violet { background: #F0EBFF; color: #6D4AFF; }
.ti-teal   { background: #E0F7F3; color: #0D9488; }
.ti-blue   { background: #E6F0FF; color: #2563EB; }
.ti-amber  { background: #FEF3C7; color: #D97706; }

/* ── Info rows ──────────────────────────────── */
.info-row { display: flex; gap: 12px; padding: 11px 0; border-bottom: 1px solid #F4EFEA; }
.info-row:last-child { border-bottom: none; }
.info-label { font-size: .78rem; font-weight: 600; color: var(--muted); width: 150px; flex-shrink: 0; }
.info-value { font-size: .9rem; color: var(--ink); flex: 1; min-width: 0; overflow-wrap: anywhere; }

/* ── Status banner ──────────────────────────── */
.status-banner { border-radius: 14px; padding: 14px 20px; display: flex; align-items: center; gap: 10px; font-size: .9rem; font-weight: 600; }
.status-banner i { font-size: 1.1rem; }
.status-banner.pending  { background: linear-gradient(120deg, #FFFBEB, #FEF3C7); border: 1px solid #FDE68A; color: #92400E; }
.status-banner.approved { background: linear-gradient(120deg, #F0FDF6, #E3F8EC); border: 1px solid #A7F3D0; color: #065F46; }
.status-banner.rejected { background: linear-gradient(120deg, #FEF6F6, #FDE8E8); border: 1px solid #FECACA; color: #991B1B; }

/* ── Badges ─────────────────────────────────── */
.badge-pending, .badge-tl-pending { background: #FEF3C7; color: #D97706; border-radius: 20px; font-size: .76rem; font-weight: 600; padding: 4px 12px; }
.badge-approved, .badge-recommended { background: #E3F8EC; color: #16A34A; border-radius: 20px; font-size: .76rem; font-weight: 600; padding: 4px 12px; }
.badge-rejected, .badge-not-recommended { background: #FDE8E8; color: #DC2626; border-radius: 20px; font-size: .76rem; font-weight: 600; padding: 4px 12px; }

/* ── TL note ────────────────────────────────── */
.tl-note-box { background: var(--tint); border: 1px solid var(--line); border-radius: 12px; padding: 14px 16px; font-size: .86rem; color: #4A4A4A; line-height: 1.6; border-left: 3px solid var(--brand); }

/* ── Action buttons ─────────────────────────── */
.btn-approve { background: var(--brand); color: #fff; border: none; border-radius: 10px; padding: 11px 28px; font-size: .9rem; font-weight: 600; transition: all .2s; display: inline-flex; align-items: center; gap: 6px; width: 100%; justify-content: center; box-shadow: 0 6px 16px rgba(255,94,43,.35); }
.btn-approve:hover { background: var(--brand-dark); color: #fff; }
.btn-reject { background: #fff; color: #DC2626; border: 1px solid #FCA5A5; border-radius: 10px; padding: 11px 28px; font-size: .9rem; font-weight: 600; transition: all .2s; display: inline-flex; align-items: center; gap: 6px; width: 100%; justify-content: center; }
.btn-reject:hover { background: #FEF2F2; }
.btn-approve:focus-visible, .btn-reject:focus-visible, .btn-back:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }

.decision-card { background: linear-gradient(160deg, #fff 0%, var(--brand-soft) 100%); border-color: #FFD3C2; }

/* ── Duration badge ─────────────────────────── */
.duration-badge { background: #E6F0FF; color: #1D4ED8; border-radius: 20px; font-size: .84rem; font-weight: 700; padding: 4px 14px; display: inline-block; }

/* ── Attachment ─────────────────────────────── */
.attachment-btn { background: var(--tint); border: 1px solid var(--line); border-radius: 10px; color: #4A4A4A; font-size: .82rem; font-weight: 600; padding: 8px 16px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: all .2s; }
.attachment-btn:hover { background: var(--brand-soft); color: var(--brand); border-color: #FFD3C2; }

/* ── Employee photo ─────────────────────────── */
.emp-photo { width: 80px; height: 80px; border-radius: 18px; object-fit: cover; border: 4px solid #fff; box-shadow: 0 6px 16px rgba(31,26,23,.16); }
.emp-banner { margin: -22px -22px 0; height: 56px; border-radius: 18px 18px 0 0; background: linear-gradient(135deg, #FF5E2B, #FF9A5C); }
.emp-head { display: flex; align-items: flex-end; gap: 14px; margin-top: -32px; margin-bottom: 8px; }

/* ── Leave summary ──────────────────────────── */
.summary-tiles { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-top: 4px; }
.summary-tile { border-radius: 12px; padding: 10px 8px; text-align: center; }
.summary-tile .n { font-family: 'Outfit', sans-serif; font-size: 1.3rem; font-weight: 700; line-height: 1.1; }
.summary-tile .l { font-size: .7rem; font-weight: 600; margin-top: 2px; }
.st-allowed { background: #E6F0FF; color: #2563EB; }
.st-used { background: #FDE8E8; color: #DC2626; }
.st-left { background: #E3F8EC; color: #16A34A; }

/* ── Phones ─────────────────────────────────── */
@media (max-width: 575.98px) {
    .hero { padding: 18px; border-radius: 16px; }
    .hero-title { font-size: 1.3rem; }
    .info-card { padding: 16px; border-radius: 16px; }
    .emp-banner { margin: -16px -16px 0; }
    .info-row { flex-direction: column; gap: 2px; }
    .info-label { width: auto; }
}
</style>
@endpush

@section('content')

@php
    $bannerClass = match($leave->status) {
        'approved' => 'approved',
        'rejected' => 'rejected',
        default    => 'pending',
    };
    $bannerIcon = match($leave->status) {
        'approved' => 'bi-check-circle-fill',
        'rejected' => 'bi-x-circle-fill',
        default    => 'bi-hourglass-split',
    };
    $bannerText = match($leave->status) {
        'approved' => 'This leave request has been approved.',
        'rejected' => 'This leave request has been rejected.',
        default    => 'This leave request is awaiting your final decision.',
    };
@endphp

{{-- Breadcrumb --}}
<div class="breadcrumb-custom">
    <a href="{{ route('hr_admin.dashboard') }}">Dashboard</a>
    <i class="bi bi-chevron-right"></i>
    <a href="{{ route('hr_admin.employee_leave.index') }}">Leave Requests</a>
    <i class="bi bi-chevron-right"></i>
    <span>{{ $leave->employee->name ?? 'Leave' }} — #{{ $leave->id }}</span>
</div>

{{-- Hero --}}
<div class="hero mb-3">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <span class="hero-chip"><i class="bi bi-calendar2-check"></i>Request #{{ $leave->id }}</span>
            <h1 class="hero-title">Leave Request Detail</h1>
            <p class="hero-sub">Review full details before making a final decision.</p>
        </div>
        <a href="{{ route('hr_admin.employee_leave.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

{{-- Alerts --}}
@if(session('success'))
    <div class="alert alert-success py-2 px-3 mb-3 rounded-3" style="font-size:.88rem;">
        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger py-2 px-3 mb-3 rounded-3" style="font-size:.88rem;">
        <i class="bi bi-x-circle me-1"></i> {{ session('error') }}
    </div>
@endif

{{-- Status banner --}}
<div class="status-banner {{ $bannerClass }} mb-3">
    <i class="bi {{ $bannerIcon }}"></i>
    {{ $bannerText }}
</div>

{{-- Main content --}}
<div class="row g-3">

    {{-- LEFT COLUMN --}}
    <div class="col-12 col-lg-8">

        {{-- Employee Info --}}
        <div class="info-card mb-3">
            <div class="emp-banner"></div>
            <div class="emp-head">
                <img src="{{ $leave->employee->profile_picture
                             ? asset('storage/'.$leave->employee->profile_picture)
                             : asset('images/admin_avatar.png') }}"
                     class="emp-photo" alt="{{ $leave->employee->name }}">
                <div class="pb-1">
                    <div style="font-family:'Outfit',sans-serif; font-size:1.1rem; font-weight:600; color:var(--ink);">
                        {{ $leave->employee->name }}
                    </div>
                    <div style="font-size:.84rem; color:var(--brand); font-weight:600;">
                        {{ $leave->employee->designation ?? 'N/A' }}
                    </div>
                    <div style="font-size:.78rem; color:var(--muted);">
                        {{ $leave->employee->department->name ?? 'N/A' }}
                        &nbsp;·&nbsp; {{ $leave->employee->employee_id }}
                    </div>
                </div>
            </div>
            <div class="section-title mt-3">
                <span class="title-icon ti-orange"><i class="bi bi-person-fill"></i></span> Employee information
            </div>
            <div class="info-row">
                <div class="info-label">Email</div>
                <div class="info-value">{{ $leave->employee->email }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Phone</div>
                <div class="info-value">{{ $leave->employee->phone ?? '—' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Department</div>
                <div class="info-value">{{ $leave->employee->department->name ?? '—' }}</div>
            </div>
        </div>

        {{-- Leave Details --}}
        <div class="info-card mb-3">
            <div class="section-title">
                <span class="title-icon ti-violet"><i class="bi bi-calendar2-check-fill"></i></span> Leave details
            </div>
            <div class="info-row">
                <div class="info-label">Leave type</div>
                <div class="info-value">{{ $leave->leaveType->name ?? '—' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">From date</div>
                <div class="info-value">{{ \Carbon\Carbon::parse($leave->from_date)->format('d M Y') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">To date</div>
                <div class="info-value">{{ \Carbon\Carbon::parse($leave->to_date)->format('d M Y') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Duration</div>
                <div class="info-value">
                    <span class="duration-badge">
                        {{ $leave->duration }} {{ $leave->duration == 1 ? 'day' : 'days' }}
                    </span>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Reason</div>
                <div class="info-value">{{ $leave->reason }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Submitted</div>
                <div class="info-value">{{ $leave->created_at->format('d M Y, h:i A') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Attachment</div>
                <div class="info-value">
                    @if($leave->attachment)
                        <a href="{{ asset('storage/'.$leave->attachment) }}" target="_blank" class="attachment-btn">
                            <i class="bi bi-paperclip"></i> View document
                        </a>
                    @else
                        <span style="color:#B2ADA7;">No attachment</span>
                    @endif
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Status</div>
                <div class="info-value">
                    @if($leave->status === 'approved')
                        <span class="badge-approved">Approved</span>
                    @elseif($leave->status === 'rejected')
                        <span class="badge-rejected">Rejected</span>
                    @else
                        <span class="badge-pending">Pending</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- TL Recommendation --}}
        <div class="info-card">
            <div class="section-title">
                <span class="title-icon ti-teal"><i class="bi bi-person-check-fill"></i></span> Team lead recommendation
            </div>
            <div class="info-row">
                <div class="info-label">TL status</div>
                <div class="info-value">
                    @if($leave->tl_status === 'recommended')
                        <span class="badge-recommended">Recommended</span>
                    @elseif($leave->tl_status === 'not_recommended')
                        <span class="badge-not-recommended">Not recommended</span>
                    @else
                        <span class="badge-tl-pending">Awaiting TL</span>
                    @endif
                </div>
            </div>
            @if($leave->tl_note)
            <div class="info-row">
                <div class="info-label">TL note</div>
                <div class="info-value">
                    <div class="tl-note-box">{{ $leave->tl_note }}</div>
                </div>
            </div>
            @endif
            @if($leave->tl_reviewed_at)
            <div class="info-row">
                <div class="info-label">Reviewed at</div>
                <div class="info-value">
                    {{ \Carbon\Carbon::parse($leave->tl_reviewed_at)->format('d M Y, h:i A') }}
                </div>
            </div>
            @endif
        </div>

    </div>

    {{-- RIGHT COLUMN --}}
    <div class="col-12 col-lg-4">

        {{-- Action Card --}}
        @if($leave->status === 'pending')
        <div class="info-card decision-card mb-3">
            <div class="section-title">
                <span class="title-icon ti-amber"><i class="bi bi-shield-check"></i></span> Final decision
            </div>
            <p style="font-size:.84rem; color:var(--muted); margin-bottom:18px;">
                @if($leave->tl_status === 'not_recommended')
                    ⚠️ Team Lead has <strong>not recommended</strong> this request.
                    You can still approve or reject.
                @elseif($leave->tl_status === 'recommended')
                    ✅ Team Lead has <strong>recommended</strong> this request.
                @else
                    Team Lead has not reviewed this yet.
                @endif
            </p>

            <div class="d-flex flex-column gap-2">

                {{-- Approve --}}
                <form method="POST" action="{{ route('hr.leave.approve', $leave->id) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-approve">
                        <i class="bi bi-check-lg"></i> Approve leave
                    </button>
                </form>

                {{-- Reject with note --}}
                <form method="POST" action="{{ route('hr.leave.reject', $leave->id) }}" id="rejectForm">
                    @csrf @method('PATCH')
                    <textarea name="hr_note" id="hrNoteField"
                              placeholder="Rejection reason (required)..."
                              style="display:none; width:100%; border:1px solid #FECACA;
                                     border-radius:10px; padding:10px; font-size:.84rem;
                                     margin-bottom:8px; resize:none;"
                              rows="3"></textarea>
                    <button type="button" class="btn-reject" onclick="toggleReject()">
                        <i class="bi bi-x-lg"></i> Reject leave
                    </button>
                </form>

            </div>
        </div>
        @endif

        {{-- Already decided --}}
        @if(in_array($leave->status, ['approved', 'rejected']))
        <div class="info-card mb-3 text-center">
            <i class="bi bi-{{ $leave->status === 'approved' ? 'check-circle-fill' : 'x-circle-fill' }}"
               style="font-size:2.2rem;
                      color:{{ $leave->status === 'approved' ? '#16A34A' : '#DC2626' }};"></i>
            <p style="font-size:.86rem; color:var(--muted); margin-top:10px; margin-bottom:0;">
                @if($leave->status === 'approved')
                    This leave has been approved.
                @else
                    This leave has been rejected.
                    @if($leave->hr_note)
                        <br><strong>Reason:</strong> {{ $leave->hr_note }}
                    @endif
                @endif
            </p>
        </div>
        @endif

        {{-- Leave Summary --}}
        <div class="info-card">
            <div class="section-title">
                <span class="title-icon ti-blue"><i class="bi bi-bar-chart-fill"></i></span> Leave summary
            </div>
            @php
                $used = \App\Models\Leave::where('employee_id', $leave->employee_id)
                    ->where('leave_type_id', $leave->leave_type_id)
                    ->where('status', 'approved')
                    ->sum('duration');
                $allowed   = $leave->leaveType->days_allowed ?? 0;
                $remaining = max(0, $allowed - $used);
            @endphp
            <div class="info-row">
                <div class="info-label">Leave type</div>
                <div class="info-value">{{ $leave->leaveType->name ?? '—' }}</div>
            </div>
            <div class="summary-tiles mt-2">
                <div class="summary-tile st-allowed"><div class="n">{{ $allowed }}</div><div class="l">Allowed / yr</div></div>
                <div class="summary-tile st-used"><div class="n">{{ $used }}</div><div class="l">Used</div></div>
                <div class="summary-tile st-left"><div class="n">{{ $remaining }}</div><div class="l">Remaining</div></div>
            </div>
            <div class="info-row mt-2">
                <div class="info-label">Requesting</div>
                <div class="info-value" style="color:#D97706; font-weight:600;">
                    {{ $leave->duration }} days
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
function toggleReject() {
    const note  = document.getElementById('hrNoteField');
    const form  = document.getElementById('rejectForm');
    const isVisible = note.style.display !== 'none';

    if (isVisible) {
        // Second click — submit
        if (!note.value.trim()) {
            note.style.border = '1px solid #DC2626';
            note.placeholder  = 'Please enter a rejection reason...';
            note.focus();
            return;
        }
        form.submit();
    } else {
        // First click — show textarea
        note.style.display = 'block';
        note.focus();
    }
}
</script>
@endpush