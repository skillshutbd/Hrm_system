@extends('admin.layouts.admin')

@section('title', 'TL Assignment - Skills Hut Ltd')

@push('styles')
<style>
    .page-title { font-family: 'Outfit', sans-serif; font-size: 1.2rem; font-weight: 700; color: #1A1A1A; }
    .page-subtitle { font-size: 0.85rem; color: #7F7F7F; }
    .filter-select { border: 1px solid #E2E0DD; border-radius: 8px; font-size: 0.85rem; padding: 9px 36px 9px 14px; background: #fff; color: #1A1A1A; appearance: none; cursor: pointer; min-width: 180px; }
    .filter-select:focus { outline: none; border-color: #FF5E2B; box-shadow: 0 0 0 3px rgba(255,94,43,0.1); }
    .filter-wrap { position: relative; }
    .filter-wrap .bi-chevron-down { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); font-size: 0.7rem; color: #7F7F7F; pointer-events: none; }
    .kpi-card { background: #fff; border: 1px solid #E2E0DD; border-radius: 12px; padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; }
    .kpi-label { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #7F7F7F; margin-bottom: 6px; }
    .kpi-value { font-family: 'Outfit', sans-serif; font-size: 2rem; font-weight: 800; color: #1A1A1A; }
    .kpi-value.orange { color: #FF5E2B; }
    .kpi-icon { width: 40px; height: 40px; border-radius: 50%; background: #FAF9F6; border: 1px solid #E2E0DD; display: flex; align-items: center; justify-content: center; color: #7F7F7F; font-size: 1.1rem; }
    .kpi-icon.orange { background: #FFF3EE; border-color: rgba(255,94,43,0.2); color: #FF5E2B; }
    .tl-table-wrap { background: #fff; border: 1px solid #E2E0DD; border-radius: 12px; overflow: hidden; }
    .tl-table { width: 100%; margin: 0; }
    .tl-table thead th { font-size: 0.78rem; font-weight: 700; color: #1A1A1A; padding: 16px 20px; border-bottom: 1px solid #E2E0DD; background: #fff; }
    .tl-table tbody tr { border-bottom: 1px solid #F4F4F0; transition: background 0.15s; }
    .tl-table tbody tr:last-child { border-bottom: none; }
    .tl-table tbody tr:hover { background: #FAF9F6; }
    .tl-table td { padding: 18px 20px; vertical-align: middle; }
    .emp-avatar { width: 38px; height: 38px; border-radius: 50%; background: #F4F4F0; display: flex; align-items: center; justify-content: center; font-size: 0.78rem; font-weight: 700; color: #4A4A4A; flex-shrink: 0; }
    .emp-avatar.tl-avatar { background: #FFF3EE; color: #FF5E2B; }
    .emp-name { font-size: 0.9rem; font-weight: 700; color: #1A1A1A; }
    .emp-id { font-size: 0.75rem; color: #B2ADA7; font-family: monospace; }
    .emp-designation { font-size: 0.85rem; color: #4A4A4A; }
    .badge-member { background: #F4F4F0; color: #4A4A4A; border-radius: 20px; font-size: 0.75rem; font-weight: 600; padding: 5px 12px; display: inline-flex; align-items: center; gap: 5px; }
    .badge-member::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: #B2ADA7; display: inline-block; }
    .badge-tl { background: #FFF3EE; color: #FF5E2B; border-radius: 20px; font-size: 0.75rem; font-weight: 700; padding: 5px 12px; display: inline-flex; align-items: center; gap: 5px; }
    .badge-tl::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: #FF5E2B; display: inline-block; }
    .badge-pending { background: #FEF3C7; color: #D97706; border-radius: 20px; font-size: 0.75rem; font-weight: 700; padding: 5px 12px; display: inline-flex; align-items: center; gap: 5px; }
    .badge-pending::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: #D97706; display: inline-block; }
    .btn-assign { background: #FF5E2B; color: #fff; border: none; border-radius: 6px; font-size: 0.75rem; font-weight: 800; letter-spacing: 0.5px; padding: 8px 18px; transition: all 0.2s; }
    .btn-assign:hover { background: #E04B1A; color: #fff; }
    .btn-modify { background: #fff; color: #1A1A1A; border: 1px solid #E2E0DD; border-radius: 6px; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.5px; padding: 8px 18px; transition: all 0.2s; }
    .btn-modify:hover { background: #FAF9F6; border-color: #FF5E2B; color: #FF5E2B; }
    .btn-reject { background: #fff; color: #dc3545; border: 1px solid #dc3545; border-radius: 6px; font-size: 0.75rem; font-weight: 700; padding: 8px 18px; transition: all 0.2s; }
    .btn-reject:hover { background: #FEF2F2; }
    .pagination-wrap { padding: 16px 20px; border-top: 1px solid #E2E0DD; display: flex; justify-content: space-between; align-items: center; }
    .pagination-info { font-size: 0.78rem; color: #7F7F7F; font-family: monospace; }
    .pagination { margin-bottom: 0; }
    .page-link { color: #FF5E2B; border-color: #E2E0DD; }
    .page-item.active .page-link { background-color: #FF5E2B; border-color: #FF5E2B; }

    /* ---- TL mode switch ---- */
    .btn-tl-mode { display: inline-flex; align-items: center; gap: 10px; background: #fff; border: 1px solid #E2E0DD; border-radius: 30px; padding: 8px 16px 8px 12px; font-size: 0.82rem; font-weight: 700; color: #1A1A1A; cursor: pointer; transition: border-color 0.2s, box-shadow 0.2s; }
    .btn-tl-mode:hover { border-color: #FF5E2B; }
    .btn-tl-mode:focus-visible { outline: 2px solid #1A1A1A; outline-offset: 2px; }
    .mode-dot { width: 10px; height: 10px; border-radius: 50%; background: #B2ADA7; }
    .btn-tl-mode.is-on .mode-dot { background: #059669; box-shadow: 0 0 0 4px rgba(5,150,105,0.15); }
    .mode-state { font-weight: 800; }
    .btn-tl-mode.is-on .mode-state { color: #059669; }
    .btn-tl-mode.is-off .mode-state { color: #7F7F7F; }

    /* ---- Blurred (disabled) state ---- */
    .tl-stage { position: relative; }
    .tl-section { transition: filter 0.3s ease, opacity 0.3s ease; }
    .tl-section.is-disabled { filter: blur(5px); opacity: 0.55; pointer-events: none; user-select: none; }
    .tl-overlay { position: absolute; inset: 0; z-index: 5; display: flex; align-items: flex-start; justify-content: center; padding: 90px 16px 0; }
    .tl-overlay-card { background: #fff; border: 1px solid #E2E0DD; border-radius: 14px; padding: 26px 28px; max-width: 420px; text-align: center; box-shadow: 0 12px 40px rgba(26,26,26,0.12); }
    .tl-overlay-icon { width: 46px; height: 46px; border-radius: 50%; background: #F4F4F0; color: #7F7F7F; display: inline-flex; align-items: center; justify-content: center; font-size: 1.3rem; margin-bottom: 12px; }
    .tl-overlay-title { font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 1.05rem; color: #1A1A1A; margin-bottom: 6px; }
    .tl-overlay-text { font-size: 0.84rem; color: #7F7F7F; margin-bottom: 16px; }
    @media (prefers-reduced-motion: reduce) { .tl-section { transition: none; } }

    /* ---- Modal ---- */
    .mode-modal .modal-content { border: 1px solid #E2E0DD; border-radius: 14px; }
    .mode-modal .modal-title { font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 1.1rem; }
    .mode-list { list-style: none; padding: 0; margin: 12px 0 0; font-size: 0.86rem; color: #4A4A4A; }
    .mode-list li { display: flex; gap: 10px; padding: 6px 0; }
    .mode-list i { color: #FF5E2B; margin-top: 2px; }
    .mode-note { background: #FAF9F6; border-radius: 8px; padding: 10px 14px; font-size: 0.8rem; color: #7F7F7F; margin-top: 14px; }
    .btn-confirm-on { background: #FF5E2B; color: #fff; border: none; border-radius: 8px; font-weight: 700; font-size: 0.86rem; padding: 10px 22px; }
    .btn-confirm-on:hover { background: #E04B1A; color: #fff; }
    .btn-confirm-off { background: #1A1A1A; color: #fff; border: none; border-radius: 8px; font-weight: 700; font-size: 0.86rem; padding: 10px 22px; }
    .btn-confirm-off:hover { background: #000; color: #fff; }
</style>
@endpush

@section('content')

@php
    $tlEnabled = \App\Models\Setting::tlEnabled();

    $departments = \App\Models\Department::orderBy('name')->get();

    $employeesQuery = \App\Models\Employee::with('department')
        ->when(request('department_id'), function ($query) {
            $query->where('department_id', request('department_id'));
        });

    $totalMembers  = (clone $employeesQuery)->count();
    $assignedLeads = (clone $employeesQuery)->where('role', 'team_lead')->count();

    $employees = $employeesQuery->latest()->paginate(8)->withQueryString();

    $pendingNotifications = \App\Models\Notification::where('type', 'tl_assignment_request')
        ->where('status', 'pending')
        ->orderBy('id', 'desc')
        ->get()
        ->keyBy('employee_id');

    $pendingRequests = $pendingNotifications->keys()->all();
@endphp

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success py-2 px-3 mb-3 rounded-3" style="font-size:0.88rem;">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger py-2 px-3 mb-3 rounded-3" style="font-size:0.88rem;">
            <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
        </div>
    @endif

    {{-- Header (সবসময় সক্রিয়: মোড বাটন এখানে) --}}
    <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
        <div>
            <h1 class="page-title mb-1">Team Lead Assignment</h1>
            <p class="page-subtitle mb-0">Delegate leadership responsibilities to senior staff members.</p>
        </div>

        <button type="button"
                class="btn-tl-mode {{ $tlEnabled ? 'is-on' : 'is-off' }}"
                data-bs-toggle="modal" data-bs-target="#tlModeModal"
                aria-haspopup="dialog">
            <span class="mode-dot" aria-hidden="true"></span>
            <span>TL Mode: <span class="mode-state">{{ $tlEnabled ? 'ON' : 'OFF' }}</span></span>
            <i class="bi bi-sliders" aria-hidden="true"></i>
        </button>
    </div>

    {{-- ========== TL Assign সেকশন (বন্ধ থাকলে blur + নিষ্ক্রিয়) ========== --}}
    <div class="tl-stage">
        <div class="tl-section {{ $tlEnabled ? '' : 'is-disabled' }}"
             @unless($tlEnabled) inert aria-hidden="true" @endunless>

            <div class="d-flex justify-content-end mb-3">
                <form method="GET" action="{{ url()->current() }}">
                    <div style="font-size:0.75rem; font-weight:700; color:#7F7F7F; margin-bottom:6px; text-transform:uppercase; letter-spacing:0.5px;">Filter by Department</div>
                    <div class="filter-wrap">
                        <select name="department_id" class="filter-select" onchange="this.form.submit()">
                            <option value="">All Departments</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                        <i class="bi bi-chevron-down"></i>
                    </div>
                </form>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-4">
                    <div class="kpi-card">
                        <div><div class="kpi-label">Total Members</div><div class="kpi-value">{{ $totalMembers }}</div></div>
                        <div class="kpi-icon"><i class="bi bi-people"></i></div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="kpi-card">
                        <div><div class="kpi-label">Pending Requests</div><div class="kpi-value" style="color:#D97706;">{{ count($pendingRequests) }}</div></div>
                        <div class="kpi-icon" style="background:#FFFBEB; border-color:rgba(217,119,6,0.2); color:#D97706;"><i class="bi bi-hourglass-split"></i></div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="kpi-card">
                        <div><div class="kpi-label">Assigned Leads</div><div class="kpi-value orange">{{ $assignedLeads }}</div></div>
                        <div class="kpi-icon orange"><i class="bi bi-shield-check"></i></div>
                    </div>
                </div>
            </div>

            <div class="tl-table-wrap">
                <table class="tl-table">
                    <thead>
                        <tr>
                            <th>Employee Name</th>
                            <th>Designation</th>
                            <th>Department</th>
                            <th>Current Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $employee)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="emp-avatar {{ $employee->role === 'team_lead' ? 'tl-avatar' : '' }}">
                                            {{ strtoupper(substr($employee->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="emp-name">{{ $employee->name }}</div>
                                            <div class="emp-id">{{ $employee->employee_id ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="emp-designation">{{ $employee->designation ?? 'N/A' }}</span></td>
                                <td><span class="emp-designation">{{ $employee->department->name ?? 'No Department' }}</span></td>
                                <td>
                                    @if($employee->role === 'team_lead')
                                        <span class="badge-tl">Team Lead</span>
                                    @else
                                        <span class="badge-member">Member</span>
                                    @endif
                                </td>

                                <td>
                                    @if(in_array($employee->id, $pendingRequests))
                                        <span class="badge-pending">Pending</span>
                                    @elseif($employee->role === 'team_lead')
                                        <span style="font-size:0.75rem; color:#059669; font-weight:600;">Approved</span>
                                    @else
                                        <span style="font-size:0.75rem; color:#B2ADA7;">—</span>
                                    @endif
                                </td>

                                <td>
                                    @if(isset($pendingNotifications[$employee->id]))
                                        <div class="d-flex align-items-center gap-2">
                                            <form action="{{ route('admin.tl-assignment.approve', $pendingNotifications[$employee->id]->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn-assign" style="padding:6px 14px;">
                                                    <i class="bi bi-check-lg"></i> Approve
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.tl-assignment.reject', $pendingNotifications[$employee->id]->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn-reject" style="padding:6px 14px;">
                                                    <i class="bi bi-x-lg"></i> Reject
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <form action="{{ route('admin.tl-assignment.toggle', $employee->id) }}" method="POST">
                                            @csrf
                                            @if($employee->role === 'team_lead')
                                                <button type="submit" class="btn-modify">REMOVE TL</button>
                                            @else
                                                <button type="submit" class="btn-assign">ASSIGN AS TL</button>
                                            @endif
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">No employees found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="pagination-wrap">
                    <span class="pagination-info">
                        Showing {{ $employees->firstItem() ?? 0 }}-{{ $employees->lastItem() ?? 0 }} of {{ $employees->total() }} employees
                    </span>
                    <div>{{ $employees->links() }}</div>
                </div>
            </div>
        </div>

        {{-- বন্ধ থাকলে blur-এর ওপরে বার্তা --}}
        @unless($tlEnabled)
            <div class="tl-overlay">
                <div class="tl-overlay-card" role="status">
                    <div class="tl-overlay-icon"><i class="bi bi-lock"></i></div>
                    <div class="tl-overlay-title">Team Lead mode is turned off</div>
                    <div class="tl-overlay-text">
                        Team Lead assignment, the Team Lead portal and recommendations are paused.
                        Leave requests currently go directly to HR.
                    </div>
                    <button type="button" class="btn-assign" data-bs-toggle="modal" data-bs-target="#tlModeModal">
                        Enable TL mode
                    </button>
                </div>
            </div>
        @endunless
    </div>

    {{-- ========== Pop-up: TL mode চালু/বন্ধ ========== --}}
    <div class="modal fade mode-modal" id="tlModeModal" tabindex="-1" aria-labelledby="tlModeTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.settings.update') }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="tl_module_enabled" value="{{ $tlEnabled ? 0 : 1 }}">

                    <div class="modal-header border-0 pb-0">
                        <h2 class="modal-title" id="tlModeTitle">
                            {{ $tlEnabled ? 'Turn off Team Lead mode?' : 'Turn on Team Lead mode?' }}
                        </h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        @if($tlEnabled)
                            <p class="mb-0" style="font-size:0.88rem;color:#4A4A4A;">When TL mode is off:</p>
                            <ul class="mode-list">
                                <li><i class="bi bi-x-circle"></i> Team Lead assignment is paused (this section is blurred).</li>
                                <li><i class="bi bi-x-circle"></i> The Team Lead portal is closed.</li>
                                <li><i class="bi bi-x-circle"></i> No Team Lead recommendation step. Leave requests go directly to HR.</li>
                            </ul>
                            <div class="mode-note">
                                Existing Team Lead assignments are kept, not deleted. Current Team Leads sign in as normal employees,
                                and requests waiting for a Team Lead move to HR.
                            </div>
                        @else
                            <p class="mb-0" style="font-size:0.88rem;color:#4A4A4A;">When TL mode is on:</p>
                            <ul class="mode-list">
                                <li><i class="bi bi-check-circle"></i> You can assign Team Leads and approve HR requests.</li>
                                <li><i class="bi bi-check-circle"></i> The Team Lead portal opens for assigned Team Leads.</li>
                                <li><i class="bi bi-check-circle"></i> New employee leave requests need a Team Lead recommendation before HR.</li>
                            </ul>
                            <div class="mode-note">
                                Departments without a head (HOD) still send leave requests directly to HR.
                            </div>
                        @endif
                    </div>

                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn-modify" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="{{ $tlEnabled ? 'btn-confirm-off' : 'btn-confirm-on' }}">
                            {{ $tlEnabled ? 'Turn off' : 'Turn on' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection