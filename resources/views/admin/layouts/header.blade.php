@php
    $pendingNotificationsCount = \App\Models\Notification::where('status', 'pending')->count();
    $recentNotifications = \App\Models\Notification::where('status', 'pending')
        ->latest()
        ->take(5)
        ->get();

    $hour = \Carbon\Carbon::now()->hour;
    $greeting = match (true) {
        $hour < 12 => 'Good Morning',
        $hour < 17 => 'Good Afternoon',
        default    => 'Good Evening',
    };
@endphp

<header class="app-header">

    {{-- Left: Logo + greeting --}}
    <div class="d-flex align-items-center">
        <a href="{{ route('admin.dashboard') }}" class="header-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Skills Hut Logo">
        </a>

        <div class="welcome-text d-none d-md-block" style="font-size:0.92rem; color:#1A1A1A;">
            <!--{{ $greeting }}, <strong style="color:#FF5E2B;">{{ $employeeAuth->name ?? 'Super Admin' }}</strong> ðŸ‘‹-->
        </div>
    </div>

    {{-- Right: notifications + profile --}}
    <div class="header-controls d-flex align-items-center gap-3">

        <div class="dropdown">
            <button class="btn btn-control position-relative" id="btn-notifications" data-bs-toggle="dropdown" aria-label="Notifications">
                <i class="bi bi-bell fs-5"></i>
                @if($pendingNotificationsCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.6rem;">
                        {{ $pendingNotificationsCount }}
                    </span>
                @endif
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="min-width:320px; max-width:calc(100vw - 24px); border-radius:12px;">
                <li class="px-3 py-2 border-bottom">
                    <span style="font-size:0.82rem; font-weight:700; color:#1A1A1A;">Notifications</span>
                    @if($pendingNotificationsCount > 0)
                        <span class="badge bg-danger ms-2" style="font-size:0.65rem;">{{ $pendingNotificationsCount }} pending</span>
                    @endif
                </li>

                @forelse($recentNotifications as $notification)
                    <li>
                        <div class="dropdown-item py-2" style="white-space:normal; cursor:default;">
                            <div style="font-size:0.82rem; color:#1A1A1A;">{{ $notification->message }}</div>
                            <div style="font-size:0.72rem; color:#B2ADA7; margin-top:2px;">
                                {{ $notification->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </li>
                @empty
                    <li>
                        <div class="dropdown-item py-3 text-center" style="font-size:0.82rem; color:#B2ADA7;">
                            No notifications
                        </div>
                    </li>
                @endforelse

                @if($pendingNotificationsCount > 0)
                    <li class="border-top">
                        <a href="{{ route('admin.notifications.index') }}" class="dropdown-item py-2 text-center" style="font-size:0.78rem; color:#FF5E2B; font-weight:600;">
                            View All Notifications
                        </a>
                    </li>
                @endif
            </ul>
        </div>

        <div class="vr mx-1 d-none d-sm-block" style="height: 24px;"></div>

        <div class="dropdown" id="user-profile-dropdown">
            <button class="btn btn-profile d-flex align-items-center gap-2 text-start p-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="profile-info text-end d-none d-sm-block">
                    <span class="profile-name d-block fw-semibold mb-0">{{ auth()->user()->name ?? 'Admin User' }}</span>
                    <span class="profile-role text-uppercase">{{ auth()->user()->role ?? 'Super Admin' }}</span>
                </div>
                <div class="profile-avatar-container">
                    <img src="{{ asset('images/avatar.png') }}" alt="Admin Avatar" class="profile-avatar border border-2 border-brand">
                </div>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                <li>
                    <a class="dropdown-item py-2" href="{{ route('admin.profile') }}">
                        <i class="bi bi-person-fill me-2"></i>My Profile
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item py-2 text-danger">
                            <i class="bi bi-box-arrow-left me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>