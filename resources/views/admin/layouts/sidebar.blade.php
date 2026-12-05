<aside class="app-sidebar" id="sidebar">

    <nav class="sidebar-nav mb-4">
        <ul class="nav flex-column">

            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill me-3"></i>
                    <span class="nav-label">Dashboard</span>
                </a>
            </li>

            {{-- User Management Dropdown --}}
            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('admin.employee.*') || request()->routeIs('admin.tl.*') ? 'active' : '' }}"
                   data-bs-toggle="collapse" href="#userManagement" role="button"
                   aria-expanded="{{ request()->routeIs('admin.employee.*') || request()->routeIs('admin.tl.*') ? 'true' : 'false' }}">
                    <span class="nav-main"><i class="bi bi-people-fill me-3"></i><span class="nav-label">User Management</span></span>
                    <i class="bi bi-chevron-down nav-chevron" style="font-size:0.7rem;"></i>
                </a>
                <div class="collapse {{ request()->routeIs('admin.employee.*') || request()->routeIs('admin.tl.*') ? 'show' : '' }}" id="userManagement">
                    <ul class="nav flex-column ms-4 mt-1">
                        <li class="nav-item">
                            <a href="{{ route('admin.employee.index') }}" class="nav-link sub-link {{ request()->routeIs('admin.employee.*') ? 'active' : '' }}">
                                <i class="bi bi-person-lines-fill me-2"></i> Employee Directory
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.teamlead.index') }}" class="nav-link sub-link {{ request()->routeIs('admin.tl.*') ? 'active' : '' }}">
                                <i class="bi bi-person-check-fill me-2"></i> TL Assignment
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.department.index') }}" class="nav-link {{ request()->routeIs('admin.department.*') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3-fill me-3"></i>
                    <span class="nav-label">Department List</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('admin.employee_leave.*') || request()->routeIs('admin.leave.*') ? 'active' : '' }}"
                   data-bs-toggle="collapse" href="#leaveMenu" role="button"
                   aria-expanded="{{ request()->routeIs('admin.employee_leave.*') || request()->routeIs('admin.leave.*') ? 'true' : 'false' }}">
                    <span class="nav-main"><i class="bi bi-calendar-event-fill me-3"></i><span class="nav-label">Leave Management</span></span>
                    <i class="bi bi-chevron-down nav-chevron" style="font-size:0.7rem;"></i>
                </a>
                <div class="collapse {{ request()->routeIs('admin.employee_leave.*') || request()->routeIs('admin.leave.*') ? 'show' : '' }}" id="leaveMenu">
                    <ul class="nav flex-column ms-4 mt-1">
                        <li class="nav-item">
                            <a href="{{ route('admin.employee_leave.index') }}" class="nav-link sub-link {{ request()->routeIs('admin.employee_leave.*') ? 'active' : '' }}">
                                <i class="bi bi-list-check me-2"></i> Leave Requests
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.leave.index') }}" class="nav-link sub-link {{ request()->routeIs('admin.leave.*') ? 'active' : '' }}">
                                <i class="bi bi-gear me-2"></i> Leave Types
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

        </ul>
    </nav>

    <div class="sidebar-cta px-3 mb-auto">
        <a href="{{ route('admin.employee.create') }}" class="btn btn-brand w-100 py-2 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i><span class="nav-label">New Hire</span>
        </a>
    </div>

    <div class="sidebar-bottom mt-4">
        <hr class="sidebar-divider">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('profile.edit') }}" class="nav-link py-2 {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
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