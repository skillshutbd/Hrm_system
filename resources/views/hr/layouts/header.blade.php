@php
    $hrAdmin = auth('Hr')->user();

    $hrNotifications = \App\Models\LeaveNotification::where('recipient_type', 'hr')
        ->where('recipient_id', $hrAdmin->id ?? 0)
        ->with('leave.employee')
        ->latest()
        ->take(10)
        ->get();

    $iconMap = [
        'leave_recommended'  => ['icon' => 'bi-calendar-check', 'class' => 'recommended'],
        'leave_submitted'    => ['icon' => 'bi-calendar-plus',  'class' => 'submitted'],
        'tl_recommended'     => ['icon' => 'bi-check-circle',   'class' => 'recommended'],
        'tl_not_recommended' => ['icon' => 'bi-x-circle',       'class' => 'not_recommended'],
    ];

    $hrUnreadCount = $hrNotifications->whereNull('read_at')->count();
@endphp

<header class="app-header">

    {{-- Left: Logo + greeting --}}
    <div class="d-flex align-items-center">
        <a href="{{ route('hr_admin.dashboard') }}" class="header-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Skills Hut Logo">
        </a>

        <div class="topbar-welcome d-none d-lg-flex">
            <div class="welcome-text">
                Welcome back, <strong>{{ $hrAdmin->name ?? 'HR Admin' }}</strong> ðŸ‘‹
            </div>
        </div>
    </div>

    {{-- Right: notifications + profile --}}
    <div class="header-controls d-flex align-items-center gap-3">

        {{-- â”€â”€ Notification Dropdown â”€â”€ --}}
        <div class="dropdown">
            <button class="btn btn-control position-relative {{ $hrUnreadCount > 0 ? 'active' : '' }}"
                    id="hr-notif-btn"
                    data-bs-toggle="dropdown"
                    data-bs-auto-close="outside"
                    aria-expanded="false"
                    aria-label="Notifications">
                <i class="bi bi-bell fs-5"></i>
                @if($hrUnreadCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                          style="font-size:.6rem; padding:3px 5px;">
                        {{ $hrUnreadCount > 99 ? '99+' : $hrUnreadCount }}
                    </span>
                @endif
            </button>

            <div class="dropdown-menu dropdown-menu-end notif-dropdown mt-2">
                <div class="notif-header">
                    <span class="notif-header-title">
                        Notifications
                        @if($hrUnreadCount > 0)
                            <span class="notif-count-badge">{{ $hrUnreadCount }}</span>
                        @endif
                    </span>
                    <form method="POST" action="{{ route('hr_admin.notifications.mark-all-read') }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="notif-mark-all">Mark all as read</button>
                    </form>
                </div>

                <div class="notif-list">
                    @forelse($hrNotifications as $notif)
                    @php
                        $map      = $iconMap[$notif->type] ?? ['icon' => 'bi-bell', 'class' => 'default'];
                        $isUnread = is_null($notif->read_at);
                    @endphp
                    <div class="notif-item {{ $isUnread ? 'unread' : '' }}"
                         onclick="markHrRead({{ $notif->id }}, this)">
                        <div class="notif-icon {{ $map['class'] }}">
                            <i class="bi {{ $map['icon'] }}"></i>
                        </div>
                        <div class="notif-body">
                            <div class="notif-msg {{ $isUnread ? 'unread' : '' }}">
                                {{ $notif->message }}
                            </div>
                            <div class="notif-time">{{ $notif->created_at->diffForHumans() }}</div>
                        </div>
                        @if($isUnread)
                            <div class="notif-dot"></div>
                        @endif
                    </div>
                    @empty
                    <div class="notif-empty">
                        <i class="bi bi-bell-slash"></i>
                        <div class="notif-empty-text">No notifications yet</div>
                    </div>
                    @endforelse
                </div>

                @if($hrNotifications->count() > 0)
                <div class="notif-footer">
                    <a href="{{ route('hr_admin.notifications.index') }}">View all notifications</a>
                </div>
                @endif
            </div>
        </div>

        <div class="vr mx-1 d-none d-sm-block" style="height: 24px;"></div>

        {{-- â”€â”€ Profile Dropdown â”€â”€ --}}
        <div class="dropdown" id="user-profile-dropdown">
            <button class="btn btn-profile d-flex align-items-center gap-2 text-start p-1"
                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="profile-info text-end d-none d-sm-block">
                    <span class="profile-name d-block fw-semibold mb-0">{{ $hrAdmin->name ?? 'HR Admin' }}</span>
                    <span class="profile-role text-uppercase">HR Admin</span>
                </div>
                <div class="profile-avatar-container">
                    <img src="{{ asset('images/avatar.png') }}"
                         alt="HR Avatar"
                         class="profile-avatar border border-2 border-brand">
                </div>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                <li>
                    <a class="dropdown-item py-2" href="{{ route('hr_admin.profile') }}">
                        <i class="bi bi-person-fill me-2"></i>My Profile
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('hr_admin.logout') }}">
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

@push('scripts')
<script>
function markHrRead(notifId, element) {
    fetch(`/hr_admin/notifications/${notifId}/read`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
        }
    }).then(() => {
        element.classList.remove('unread');
        element.querySelector('.notif-msg')?.classList.remove('unread');
        const dot = element.querySelector('.notif-dot');
        if (dot) dot.remove();

        const badge = document.querySelector('#hr-notif-btn .badge');
        if (badge) {
            const count = parseInt(badge.textContent) - 1;
            if (count <= 0) {
                badge.remove();
                document.getElementById('hr-notif-btn').classList.remove('active');
            } else {
                badge.textContent = count;
            }
        }
    });
}
</script>
@endpush