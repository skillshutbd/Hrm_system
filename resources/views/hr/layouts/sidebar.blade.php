@php
    $inUserMgmt = request()->routeIs('hr_admin.employee_directory') || request()->routeIs('hr_admin.teamlead_assignment');
@endphp

<aside class="app-sidebar" id="sidebar">

    <nav class="sidebar-nav mb-4">
        <ul class="nav flex-column">

            <li class="nav-item">
                <a href="{{ route('hr_admin.dashboard') }}" class="nav-link {{ request()->routeIs('hr_admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill me-3"></i>
                    <span class="nav-label">Dashboard</span>
                </a>
            </li>

            {{-- User Management Dropdown --}}
            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between align-items-center {{ $inUserMgmt ? 'active' : '' }}"
                   data-bs-toggle="collapse" href="#userManagement" role="button"
                   aria-expanded="{{ $inUserMgmt ? 'true' : 'false' }}">
                    <span class="nav-main"><i class="bi bi-people-fill me-3"></i><span class="nav-label">User Management</span></span>
                    <i class="bi bi-chevron-down nav-chevron" style="font-size:0.7rem;"></i>
                </a>

                <div class="collapse {{ $inUserMgmt ? 'show' : '' }}" id="userManagement">
                    <ul class="nav flex-column ms-4 mt-1">
                        <li class="nav-item">
                            <a href="{{ route('hr_admin.employee_directory') }}" class="nav-link sub-link {{ request()->routeIs('hr_admin.employee_directory') ? 'active' : '' }}">
                                <i class="bi bi-person-lines-fill me-2"></i> Employee Directory
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('hr_admin.teamlead_assignment') }}" class="nav-link sub-link {{ request()->routeIs('hr_admin.teamlead_assignment') ? 'active' : '' }}">
                                <i class="bi bi-person-check-fill me-2"></i> TL Assignment
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a href="{{ route('hr_admin.employee_leave.index') }}" class="nav-link {{ request()->routeIs('hr_admin.employee_leave.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event-fill me-3"></i>
                    <span class="nav-label">Leave Requests</span>
                </a>
            </li>

        </ul>
    </nav>

    <div class="sidebar-cta px-3 mb-auto">
        <a href="{{ route('hr_admin.employee.create') }}" class="btn btn-brand w-100 py-2 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i><span class="nav-label">New Hire</span>
        </a>
    </div>

    <div class="sidebar-bottom mt-4">
        <hr class="sidebar-divider">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('hr_profile.edit') }}" class="nav-link py-2">
                    <i class="bi bi-gear-fill me-3"></i>
                    <span class="nav-label">Settings</span>
                </a>
            </li>

            <li class="nav-item">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="nav-link py-2 text-danger border-0 bg-transparent w-100 text-start">
                        <i class="bi bi-box-arrow-left me-3"></i>
                        <span class="nav-label">Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>
</aside>