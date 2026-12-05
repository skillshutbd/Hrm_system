@php
    $settingsUrl = \Illuminate\Support\Facades\Route::has('employee.edit')
        ? route('employee.edit')
        : route('hr_profile.edit');
@endphp

<aside class="app-sidebar" id="sidebar">

    <nav class="sidebar-nav mb-4">
        <ul class="nav flex-column">

            <li class="nav-item">
                <a href="{{ route('employee.dashboard') }}" class="nav-link {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill me-3"></i>
                    <span class="nav-label">Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('employee.leave.history') }}" class="nav-link {{ request()->routeIs('employee.leave.history*') || request()->routeIs('employee_leave.history*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event-fill me-3"></i>
                    <span class="nav-label">Leave Requests</span>
                </a>
            </li>

        </ul>
    </nav>

    <div class="sidebar-cta px-3 mb-auto">
        <a href="{{ route('employee.leave.create') }}" class="btn btn-brand w-100 py-2 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i><span class="nav-label">Apply Leave</span>
        </a>
    </div>

    <div class="sidebar-bottom mt-4">
        <hr class="sidebar-divider">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ $settingsUrl }}" class="nav-link py-2">
                    <i class="bi bi-gear-fill me-3"></i>
                    <span class="nav-label">Settings</span>
                </a>
            </li>

            <li class="nav-item">
                <form method="POST" action="{{ route('employee.logout') }}">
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
