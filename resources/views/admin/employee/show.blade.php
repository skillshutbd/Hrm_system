@extends('admin.layouts.admin')

@section('title', 'Employee Profile - Skills Hut Ltd')

@push('styles')
<style>
    .profile-header {
        background: #fff;
        border: 1px solid #E2E0DD;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .profile-photo {
        width: 110px;
        height: 110px;
        border-radius: 14px;
        object-fit: cover;
        border: 1px solid #E2E0DD;
    }

    .profile-name {
        font-family: 'Outfit', sans-serif;
        font-size: 1.6rem;
        font-weight: 700;
        color: #1A1A1A;
        margin-bottom: 4px;
    }

    .profile-meta {
        color: #7F7F7F;
        font-size: 0.9rem;
    }

    .status-badge {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 5px 10px;
        border-radius: 20px;
        letter-spacing: 0.3px;
    }

    .status-active   { background: #ECFDF5; color: #059669; }
    .status-inactive { background: #F4F4F0; color: #7F7F7F; }
    .status-pending  { background: #FFFBEB; color: #D97706; }

    /* Employment status pills */
    .emp-type-permanent  { background: #ECFDF5; color: #059669; }
    .emp-type-probation  { background: #FFFBEB; color: #D97706; }
    .emp-type-internship { background: #EFF6FF; color: #2563EB; }
    .emp-type-trainee    { background: #F5F3FF; color: #7C3AED; }

    .prob-note { display: inline-flex; align-items: center; gap: 6px; font-size: 0.78rem; font-weight: 600; color: #7F7F7F; margin-left: 4px; }
    .prob-note.is-soon { color: #D97706; }
    .prob-note.is-over { color: #DC2626; }

    .info-card {
        background: #fff;
        border: 1px solid #E2E0DD;
        border-radius: 14px;
        padding: 20px;
        height: 100%;
    }

    .info-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1rem;
        font-weight: 700;
        color: #1A1A1A;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .info-title i { color: #FF5E2B; }

    .info-row {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        padding: 10px 0;
        border-bottom: 1px solid #F4F4F0;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        font-size: 0.82rem;
        color: #7F7F7F;
        font-weight: 600;
        flex-shrink: 0;
    }

    .info-value {
        font-size: 0.88rem;
        color: #1A1A1A;
        font-weight: 500;
        text-align: right;
        overflow-wrap: anywhere;
    }
    .info-value small { display: block; font-size: 0.72rem; color: #B2ADA7; font-weight: 500; margin-top: 2px; }

    /* Education list */
    .edu-row { display: flex; gap: 14px; padding: 14px 0; border-bottom: 1px solid #F4F4F0; }
    .edu-row:first-of-type { padding-top: 0; }
    .edu-row:last-child { border-bottom: none; padding-bottom: 0; }
    .edu-level { flex: 0 0 auto; align-self: flex-start; background: #FFF0EB; color: #FF5E2B; font-size: 0.7rem; font-weight: 700; padding: 4px 10px; border-radius: 6px; white-space: nowrap; }
    .edu-degree { font-size: 0.9rem; font-weight: 700; color: #1A1A1A; }
    .edu-sub { font-size: 0.8rem; color: #7F7F7F; margin-top: 2px; }
    .edu-empty { font-size: 0.85rem; color: #B2ADA7; }

    /* Bank mask toggle */
    .btn-reveal { background: none; border: none; color: #FF5E2B; font-size: 0.75rem; font-weight: 700; padding: 0 0 0 8px; cursor: pointer; }
    .btn-reveal:hover { text-decoration: underline; }
    .mono { font-variant-numeric: tabular-nums; letter-spacing: 0.3px; }

    .btn-edit {
        background: #FF5E2B;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.88rem;
        padding: 10px 18px;
        text-decoration: none;
    }

    .btn-edit:hover {
        background: #E04B1A;
        color: #fff;
    }

    .btn-back {
        background: #fff;
        color: #1A1A1A;
        border: 1px solid #E2E0DD;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.88rem;
        padding: 10px 18px;
        text-decoration: none;
    }

    .btn-back:hover {
        background: #FAF9F6;
        color: #1A1A1A;
    }

    @media (max-width: 575.98px) {
        .profile-header { padding: 18px; }
        .profile-photo { width: 84px; height: 84px; }
        .profile-name { font-size: 1.3rem; }
        .info-card { padding: 16px; }
    }
</style>
@endpush

@section('content')

@php
    $fmt = fn ($v, $f = 'd M Y') => $v ? \Carbon\Carbon::parse($v)->format($f) : 'N/A';

    $employmentTypes = [
        'permanent'  => 'Permanent',
        'probation'  => 'Probation',
        'internship' => 'Internship',
        'trainee'    => 'Trainee',
    ];
    $type = $employee->employment_status ?: 'permanent';

    // Probation shesh hobar hishab
    $probDays = null;
    if ($type === 'probation' && $employee->probation_end_date) {
        $probDays = (int) now()->startOfDay()->diffInDays($employee->probation_end_date->copy()->startOfDay(), false);
    }

    // Confirmation date kibhabe set hoyeche
    $confNote = null;
    if ($employee->confirmation_date) {
        if ($employee->confirmation_mode === 'auto' && $employee->confirmation_duration) {
            $confNote = 'Auto: ' . $employee->confirmation_duration . ' ' . ($employee->confirmation_duration_unit === 'days' ? 'day(s)' : 'month(s)') . ' from joining';
        } elseif ($employee->confirmation_mode === 'manual') {
            $confNote = 'Set manually';
        }
    }

    $educationLevels = [
        'ssc'      => 'SSC / Dakhil',
        'hsc'      => 'HSC / Alim',
        'diploma'  => 'Diploma',
        'bachelor' => "Bachelor's",
        'master'   => "Master's",
        'phd'      => 'PhD',
        'other'    => 'Other',
    ];

    // Bank account number mask (shesh 4 digit dekhabe)
    $acc       = (string) ($employee->bank_account_number ?? '');
    $accMasked = $acc !== '' ? str_repeat('•', max(strlen($acc) - 4, 0)) . substr($acc, -4) : '';
    $hasBank   = $employee->bank_name || $employee->bank_branch || $employee->bank_account_name || $acc !== '' || $employee->bank_routing_number;
@endphp

<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <h1 class="page-title mb-1">Employee Profile</h1>
        <p class="page-subtitle mb-0">Full employee information and contact details.</p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.employee.index') }}" class="btn-back d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back
        </a>

        <a href="{{ route('admin.employee.edit', $employee->id) }}" class="btn-edit d-flex align-items-center gap-2">
            <i class="bi bi-pencil-square"></i> Edit
        </a>

        <form action="{{ route('admin.employee.destroy', $employee->id) }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to delete this employee?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    style="background:#DC2626;color:#fff;border:none;border-radius:8px;font-weight:600;font-size:0.88rem;padding:10px 18px;cursor:pointer;">
                <i class="bi bi-trash"></i> Delete
            </button>
        </form>
    </div>
</div>

<div class="profile-header">
    <div class="d-flex align-items-center gap-4 flex-wrap">
        <div>
            @if($employee->profile_picture)
                <img src="{{ asset('storage/' . $employee->profile_picture) }}" class="profile-photo" alt="{{ $employee->name }}">
            @else
                <img src="{{ asset('images/admin_avatar.png') }}" class="profile-photo" alt="{{ $employee->name }}">
            @endif
        </div>

        <div class="flex-grow-1">
            <div class="profile-name">{{ $employee->name }}</div>

            <div class="profile-meta mb-2">
                {{ $employee->designation ?? 'N/A' }}
                @if($employee->department)
                    • {{ $employee->department->name }}
                @endif
            </div>

            <div class="d-flex align-items-center flex-wrap gap-2">
                <span class="status-badge status-{{ $employee->status }}">
                    {{ strtoupper($employee->status) }}
                </span>

                <span class="status-badge emp-type-{{ $type }}">
                    {{ strtoupper($employmentTypes[$type] ?? $type) }}
                </span>

                @if($probDays !== null)
                    <span class="prob-note {{ $probDays < 0 ? 'is-over' : ($probDays <= 14 ? 'is-soon' : '') }}">
                        <i class="bi bi-calendar-event"></i>
                        @if($probDays < 0)
                            Probation ended {{ abs($probDays) }} {{ abs($probDays) === 1 ? 'day' : 'days' }} ago
                        @elseif($probDays === 0)
                            Probation ends today
                        @else
                            Probation ends in {{ $probDays }} {{ $probDays === 1 ? 'day' : 'days' }}
                        @endif
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="info-card">
            <div class="info-title"><i class="bi bi-person-fill"></i> Basic Information</div>

            <div class="info-row">
                <div class="info-label">Employee ID</div>
                <div class="info-value">{{ $employee->employee_id ?? 'N/A' }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">NID</div>
                <div class="info-value">{{ $employee->nid ?? 'N/A' }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Name</div>
                <div class="info-value">{{ $employee->name }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Email</div>
                <div class="info-value">{{ $employee->email }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Phone</div>
                <div class="info-value">{{ $employee->phone ?? 'N/A' }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Date of Birth</div>
                <div class="info-value">{{ $fmt($employee->date_of_birth) }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Gender</div>
                <div class="info-value">{{ ucfirst($employee->gender ?? 'N/A') }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Address</div>
                <div class="info-value">{{ $employee->address ?? 'N/A' }}</div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="info-card">
            <div class="info-title"><i class="bi bi-briefcase-fill"></i> Job Information</div>

            <div class="info-row">
                <div class="info-label">Department</div>
                <div class="info-value">{{ $employee->department->name ?? 'No Department' }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Designation</div>
                <div class="info-value">{{ $employee->designation ?? 'N/A' }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Role</div>
                <div class="info-value">{{ ucwords(str_replace('_', ' ', $employee->role ?? 'N/A')) }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Joining Date</div>
                <div class="info-value">{{ $fmt($employee->hire_date) }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Employment Status</div>
                <div class="info-value">{{ $employmentTypes[$type] ?? ucfirst($type) }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Work Status</div>
                <div class="info-value">{{ ucfirst($employee->status) }}</div>
            </div>

            @if($type === 'probation')
                <div class="info-row">
                    <div class="info-label">Probation End Date</div>
                    <div class="info-value">{{ $fmt($employee->probation_end_date) }}</div>
                </div>
            @endif

            @if(in_array($type, ['probation', 'permanent'], true))
                <div class="info-row">
                    <div class="info-label">Confirmation Date</div>
                    <div class="info-value">
                        {{ $fmt($employee->confirmation_date) }}
                        @if($confNote)<small>{{ $confNote }}</small>@endif
                    </div>
                </div>
            @endif

            <div class="info-row">
                <div class="info-label">Created At</div>
                <div class="info-value">{{ $employee->created_at ? $employee->created_at->format('d M Y') : 'N/A' }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Updated At</div>
                <div class="info-value">{{ $employee->updated_at ? $employee->updated_at->format('d M Y') : 'N/A' }}</div>
            </div>
        </div>
    </div>

    {{-- Education --}}
    <div class="col-12">
        <div class="info-card">
            <div class="info-title"><i class="bi bi-mortarboard-fill"></i> Education Background</div>

            @forelse($employee->educations as $edu)
                <div class="edu-row">
                    <span class="edu-level">{{ $educationLevels[$edu->level] ?? ($edu->level ? ucfirst($edu->level) : 'Education') }}</span>
                    <div class="flex-grow-1">
                        <div class="edu-degree">{{ $edu->degree ?: ($educationLevels[$edu->level] ?? 'N/A') }}</div>
                        <div class="edu-sub">
                            {{ $edu->institution ?: 'Institution not provided' }}
                            @if($edu->major) · {{ $edu->major }} @endif
                        </div>
                        <div class="edu-sub">
                            @if($edu->passing_year) Passed {{ $edu->passing_year }} @endif
                            @if($edu->passing_year && $edu->result) · @endif
                            @if($edu->result) Result: {{ $edu->result }} @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="edu-empty">No education information added.</div>
            @endforelse
        </div>
    </div>

    {{-- Bank details --}}
    <div class="col-lg-6">
        <div class="info-card">
            <div class="info-title"><i class="bi bi-bank2"></i> Bank Details</div>

            @if($hasBank)
                <div class="info-row">
                    <div class="info-label">Bank Name</div>
                    <div class="info-value">{{ $employee->bank_name ?: 'N/A' }}</div>
                </div>

                <div class="info-row">
                    <div class="info-label">Branch</div>
                    <div class="info-value">{{ $employee->bank_branch ?: 'N/A' }}</div>
                </div>

                <div class="info-row">
                    <div class="info-label">Account Holder</div>
                    <div class="info-value">{{ $employee->bank_account_name ?: 'N/A' }}</div>
                </div>

                <div class="info-row">
                    <div class="info-label">Account Number</div>
                    <div class="info-value">
                        @if($acc !== '')
                            <span class="mono" id="acc-number" data-full="{{ $acc }}" data-masked="{{ $accMasked }}">{{ $accMasked }}</span>
                            <button type="button" class="btn-reveal" id="acc-toggle" aria-controls="acc-number" aria-pressed="false">Show</button>
                        @else
                            N/A
                        @endif
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Routing Number</div>
                    <div class="info-value mono">{{ $employee->bank_routing_number ?: 'N/A' }}</div>
                </div>
            @else
                <div class="edu-empty">No bank details added.</div>
            @endif
        </div>
    </div>

    {{-- Emergency contact --}}
    <div class="col-lg-6">
        <div class="info-card">
            <div class="info-title"><i class="bi bi-telephone-fill"></i> Emergency Contact</div>

            <div class="info-row">
                <div class="info-label">Name</div>
                <div class="info-value">{{ $employee->emergency_contact_name ?? 'N/A' }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Phone</div>
                <div class="info-value">{{ $employee->emergency_contact_phone ?? 'N/A' }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Relationship</div>
                <div class="info-value">{{ $employee->emergency_contact_relationship ?? 'N/A' }}</div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    (function () {
        const btn  = document.getElementById('acc-toggle');
        const span = document.getElementById('acc-number');
        if (!btn || !span) return;

        btn.addEventListener('click', function () {
            const shown = btn.getAttribute('aria-pressed') === 'true';
            span.textContent = shown ? span.dataset.masked : span.dataset.full;
            btn.textContent  = shown ? 'Show' : 'Hide';
            btn.setAttribute('aria-pressed', shown ? 'false' : 'true');
        });
    })();
</script>
@endpush