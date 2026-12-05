<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Skills Hut Ltd HRM')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 0; background: #F4F4F0; font-family: 'Inter', sans-serif; }

        /* =====================================================
           Layout shell: header (full width, has logo) on top,
           sidebar below it, hamburger sits outside the header
        ===================================================== */
        body { --sb-w: 200px; }          /* sidebar width; 72px icon rail when collapsed on desktop */
        html { -webkit-text-size-adjust: 100%; }
        .app-container { min-height: 100vh; background: #F4F4F0; overflow-x: hidden; }

        .app-header {
            position: fixed; top: 0; left: 0; right: 0; z-index: 104;
            height: 65px; background: #FFFFFF; border-bottom: 1px solid #E2E0DD;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 24px;
        }
        .header-logo { display: flex; align-items: center; flex-shrink: 0; margin-right: 24px; }
        .header-logo img { height: 52px; width: auto; object-fit: contain; display: block; }
        .btn-profile { background: none; border: none; }

        .app-sidebar {
            width: var(--sb-w); background: #fff;
            display: flex; flex-direction: column; padding: 16px 18px 24px 12px;
            position: fixed; top: 65px; left: 0; height: calc(100vh - 65px); overflow-y: auto; overflow-x: hidden; z-index: 101;
            border-right: 1px solid #E2E0DD;
            transition: transform .25s ease, width .25s ease;
        }

        .main-wrapper {
            margin-left: var(--sb-w); padding-top: 65px; min-height: 100vh;
            display: flex; flex-direction: column; min-width: 0;
            transition: margin-left .25s ease;
        }

        .app-content { flex: 1; min-width: 0; padding: 28px 32px; background: #F4F4F0; }

        /* Hamburger: floats on the sidebar edge, just below the header (not inside it) */
        .sidebar-toggle {
            position: fixed; top: 77px; left: calc(var(--sb-w) - 15px); z-index: 105;
            width: 30px; height: 30px; padding: 0;
            display: flex; align-items: center; justify-content: center;
            background: #fff; border: 1px solid #E2E0DD; border-radius: 50%;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
            color: #4A4A4A; font-size: 1.05rem; cursor: pointer;
            transition: left .25s ease, color .2s, border-color .2s, background .2s;
        }
        .sidebar-toggle:hover { color: #FF5E2B; border-color: #FF5E2B; background: #FAF9F6; }
        .sidebar-toggle:focus-visible { outline: 2px solid #FF5E2B; outline-offset: 2px; }

        .sidebar-backdrop {
            position: fixed; inset: 65px 0 0 0; z-index: 102;
            background: rgba(0,0,0,.35);
            opacity: 0; visibility: hidden;
            transition: opacity .25s ease, visibility .25s;
        }

        /* no slide animation while the saved state is restored on load */
        body.no-transition .app-sidebar,
        body.no-transition .app-sidebar *,
        body.no-transition .main-wrapper,
        body.no-transition .sidebar-toggle { transition: none !important; }

        /* Desktop: full sidebar by default, hamburger shrinks it to an icon rail */
        @media (min-width: 992px) {
            body.sidebar-collapsed { --sb-w: 72px; }

            body.sidebar-collapsed .app-sidebar { padding-left: 15px; padding-right: 15px; }
            body.sidebar-collapsed .app-sidebar .nav-label,
            body.sidebar-collapsed .app-sidebar .nav-chevron,
            body.sidebar-collapsed .app-sidebar .collapse { display: none !important; }

            body.sidebar-collapsed .app-sidebar .nav-link { justify-content: center !important; padding: 10px 0; }
            body.sidebar-collapsed .app-sidebar .nav-link .nav-main { display: flex; justify-content: center; }
            body.sidebar-collapsed .app-sidebar .nav-link i,
            body.sidebar-collapsed .app-sidebar .sidebar-cta .btn i { margin: 0 !important; width: auto; font-size: 1.15rem; }
            body.sidebar-collapsed .app-sidebar .sidebar-cta { padding-left: 0 !important; padding-right: 0 !important; }
            body.sidebar-collapsed .app-sidebar .sidebar-cta .btn { padding-left: 0; padding-right: 0; }
            body.sidebar-collapsed .app-sidebar .nav-link:hover { transform: none; }
        }

        /* Tablet / mobile: hidden by default, hamburger opens it over the page */
        @media (max-width: 991.98px) {
            .app-header { padding: 0 16px; }
            .header-logo { margin-right: 12px; }
            .app-sidebar { transform: translateX(-100%); z-index: 103; width: min(260px, 82vw); }
            .sidebar-nav .nav-link { padding: 11px 12px; font-size: 0.92rem; }
            .sidebar-nav .sub-link { padding: 9px 10px; font-size: 0.88rem; }
            .main-wrapper { margin-left: 0; }
            .sidebar-toggle { left: 12px; }
            .app-content { padding: 52px 16px 20px; }
            .app-footer { padding: 14px 16px; }

            body.sidebar-open .app-sidebar { transform: none; box-shadow: 0 0 30px rgba(0,0,0,.15); }
            body.sidebar-open .sidebar-backdrop { opacity: 1; visibility: visible; }
            body.sidebar-open .sidebar-toggle { left: calc(min(260px, 82vw) - 15px); }
        }

        /* =====================================================
           Sidebar
        ===================================================== */
        .sidebar-nav { padding-top: 0; margin-top: 0; list-style: none; padding-left: 0; }
        .sidebar-nav .nav-link {
            color: #A6A6A6; font-size: 0.85rem; font-weight: 500;
            border-radius: 8px; padding: 9px 10px;
            display: flex; align-items: center; transition: all 0.2s; margin-bottom: 4px;
        }
        .sidebar-nav .nav-link:hover { background: rgba(255,94,43,0.1); color: #FF5E2B; transform: translateX(2px); }
        .sidebar-nav .nav-link:hover i { color: #FF5E2B; }
        .sidebar-nav .nav-link.active { background: #FF5E2B; color: #FFFFFF; font-weight: 600; box-shadow: 0 4px 12px rgba(255,94,43,0.25); }
        .sidebar-nav .nav-link.active i { color: #FFFFFF; }
        .sidebar-nav .nav-link i { font-size: 1rem; width: 20px; color: inherit; }
        .sidebar-nav .sub-link {
            font-size: 0.82rem; font-weight: 500; border-radius: 8px; padding: 7px 10px;
            display: flex; align-items: center; transition: all 0.2s; margin-bottom: 2px;
        }

        .sidebar-divider { border-color: rgba(255,255,255,0.08); }
        .sidebar-bottom .nav-link {
            color: #A6A6A6; font-size: 0.85rem; font-weight: 500;
            border-radius: 8px; padding: 9px 10px; display: flex; align-items: center; transition: all 0.2s;
        }
        .sidebar-bottom .nav-link:hover { color: #DADADA; background: rgba(255,255,255,0.07); }
        .sidebar-bottom .nav-link.text-danger:hover { color: #DC2626 !important; background: rgba(220,38,38,0.08); }

        /* =====================================================
           Header
        ===================================================== */
        .header-search { position: relative; width: 280px; }
        .search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9A9590; font-size: 0.88rem; z-index: 1; }
        .form-control-search { padding-left: 36px; border: 1px solid #E2E0DD; border-radius: 8px; font-size: 0.85rem; background: #FAF9F6; }
        .form-control-search:focus { border-color: #FF5E2B; box-shadow: 0 0 0 3px rgba(255,94,43,0.1); background: #fff; }
        .btn-control { background: none; border: 1px solid #E2E0DD; border-radius: 8px; color: #4A4A4A; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; transition: all 0.2s; padding: 0; }
        .btn-control:hover { background: #FAF9F6; color: #FF5E2B; border-color: #FF5E2B; }
        .btn-control.active { background: #FFF0EB; color: #FF5E2B; border-color: #FF5E2B; }
        .notification-dot { width: 8px; height: 8px; padding: 0; }
        .profile-name { font-size: 0.85rem; color: #1A1A1A; }
        .profile-role { font-size: 0.7rem; color: #FF5E2B; letter-spacing: 0.5px; }
        .profile-avatar { width: 34px; height: 34px; border-radius: 50%; object-fit: cover; }
        .border-brand { border-color: #FF5E2B !important; }
        .text-brand { color: #FF5E2B !important; }
        .dropdown-menu { border-radius: 10px; font-size: 0.85rem; }
        .dropdown-item:hover { background: #FAF9F6; color: #FF5E2B; }

        .topbar-welcome { display: flex; flex-direction: column; line-height: 1.3; font-size: 0.78rem; color: #7F7F7F; }
        .topbar-welcome .welcome-text { font-size: 0.92rem; color: #1A1A1A; font-weight: 500; }
        .topbar-welcome .welcome-text strong { color: #FF5E2B; font-weight: 700; }
        .topbar-welcome .welcome-date { font-size: 0.75rem; color: #7F7F7F; display: flex; align-items: center; margin-top: 2px; }
        .topbar-welcome .welcome-date i { color: #FF5E2B; font-size: 0.78rem; }

        /* Phones */
        @media (max-width: 575.98px) {
            .header-search { display: none; }
            .app-header { padding: 0 12px; }
            .header-logo img { height: 42px; }
            .header-controls { gap: .5rem !important; }
            .app-content { padding: 52px 12px 16px; }
            .app-footer { padding: 12px; font-size: .8rem; }
            .dropdown-menu { max-width: calc(100vw - 24px); }
        }

        /* =====================================================
           Shared components
        ===================================================== */
        .page-title { font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 700; color: #1A1A1A; }
        .page-subtitle { font-size: 0.88rem; color: #7F7F7F; }
        .kpi-card { border-radius: 12px; background: #fff; transition: transform 0.2s; }
        .kpi-card:hover { transform: translateY(-2px); }
        .kpi-label { font-size: 0.72rem; letter-spacing: 0.8px; }
        .kpi-value { font-size: 2.2rem; font-weight: 700; font-family: 'Outfit', sans-serif; color: #1A1A1A; }
        .btn-brand { background-color: #FF5E2B; color: #fff; border: none; border-radius: 8px; font-weight: 600; font-size: 0.85rem; }
        .btn-brand:hover { background-color: #E04B1A; color: #fff; }
        .btn-outline-custom { border: 1px solid #E2E0DD; color: #4A4A4A; border-radius: 8px; font-weight: 600; font-size: 0.85rem; background: #fff; }
        .btn-outline-custom:hover { background-color: #FAF9F6; }

        .app-footer { width: 100%; background: #FFFFFF; border-top: 1px solid #E2E0DD; padding: 14px 32px; text-align: center; color: #7F7F7F; }

        /* =====================================================
           Notifications dropdown
        ===================================================== */
        .notif-dropdown { width: 380px; max-width: calc(100vw - 24px); padding: 0; border: 1px solid #E2E0DD; border-radius: 16px; box-shadow: 0 12px 40px rgba(0,0,0,0.12); overflow: hidden; background: #FFFFFF; }
        .notif-header { padding: 16px 20px; border-bottom: 1px solid #F4F4F0; display: flex; align-items: center; justify-content: space-between; background: linear-gradient(135deg, #FAFAFA 0%, #FFFFFF 100%); }
        .notif-header-title { font-family: 'Outfit', sans-serif; font-size: 0.95rem; font-weight: 700; color: #1A1A1A; display: flex; align-items: center; gap: 8px; }
        .notif-count-badge { background: linear-gradient(135deg, #FF5E2B 0%, #E04B1A 100%); color: #FFFFFF; font-size: 0.65rem; font-weight: 700; padding: 3px 8px; border-radius: 12px; min-width: 20px; text-align: center; }
        .notif-mark-all { font-size: 0.75rem; font-weight: 600; color: #FF5E2B; text-decoration: none; cursor: pointer; background: none; border: none; padding: 6px 12px; border-radius: 6px; transition: all 0.2s; }
        .notif-mark-all:hover { background: rgba(255,94,43,0.08); text-decoration: none; }

        .notif-list { max-height: 360px; overflow-y: auto; }
        .notif-list::-webkit-scrollbar { width: 5px; }
        .notif-list::-webkit-scrollbar-track { background: #FAFAFA; }
        .notif-list::-webkit-scrollbar-thumb { background: #E2E0DD; border-radius: 4px; }
        .notif-list::-webkit-scrollbar-thumb:hover { background: #D0CBC5; }

        .notif-item { padding: 14px 20px; border-bottom: 1px solid #F4F4F0; display: flex; align-items: flex-start; gap: 12px; transition: all 0.2s ease; cursor: pointer; position: relative; }
        .notif-item:last-child { border-bottom: none; }
        .notif-item:hover { background: #FAF9F6; }
        .notif-item.unread { background: #FFF8F5; border-left: 3px solid #FF5E2B; }
        .notif-item.unread:hover { background: #FFF0EB; }

        .notif-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; transition: transform 0.2s; }
        .notif-item:hover .notif-icon { transform: scale(1.05); }
        .notif-icon.submitted { background: linear-gradient(135deg, #EBF3FF 0%, #D6E4FF 100%); color: #2563EB; }
        .notif-icon.recommended, .notif-icon.approved { background: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%); color: #059669; }
        .notif-icon.not_recommended, .notif-icon.rejected { background: linear-gradient(135deg, #FEF2F2 0%, #FEE2E2 100%); color: #DC2626; }
        .notif-icon.default { background: linear-gradient(135deg, #F4F4F0 0%, #E8E8E4 100%); color: #7F7F7F; }

        .notif-body { flex: 1; min-width: 0; }
        .notif-msg { font-size: 0.82rem; color: #1A1A1A; line-height: 1.5; margin-bottom: 4px; font-weight: 400; }
        .notif-msg.unread { font-weight: 600; color: #0A0A0A; }
        .notif-time { font-size: 0.72rem; color: #7F7F7F; display: flex; align-items: center; gap: 4px; }
        .notif-time::before { content: '🕐'; font-size: 0.7rem; }

        .notif-dot { width: 8px; height: 8px; border-radius: 50%; background: linear-gradient(135deg, #FF5E2B 0%, #E04B1A 100%); flex-shrink: 0; margin-top: 6px; box-shadow: 0 0 0 3px rgba(255,94,43,0.15); animation: pulse 2s infinite; }
        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 3px rgba(255,94,43,0.15); }
            50%      { box-shadow: 0 0 0 6px rgba(255,94,43,0.1); }
        }
        @media (prefers-reduced-motion: reduce) {
            .notif-dot { animation: none; }
            .app-sidebar, .main-wrapper, .sidebar-toggle, .sidebar-backdrop { transition: none !important; }
        }

        .notif-footer { padding: 14px 20px; border-top: 1px solid #F4F4F0; text-align: center; background: linear-gradient(135deg, #FAFAFA 0%, #FFFFFF 100%); }
        .notif-footer a { font-size: 0.82rem; font-weight: 600; color: #FF5E2B; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; padding: 6px 16px; border-radius: 8px; transition: all 0.2s; }
        .notif-footer a:hover { background: rgba(255,94,43,0.08); text-decoration: none; }
        .notif-footer a::after { content: '→'; font-size: 1rem; transition: transform 0.2s; }
        .notif-footer a:hover::after { transform: translateX(3px); }

        .notif-empty { padding: 40px 20px; text-align: center; color: #7F7F7F; font-size: 0.85rem; }
        .notif-empty i { font-size: 2.5rem; color: #E2E0DD; display: block; margin-bottom: 12px; opacity: 0.5; }
        .notif-empty-text { font-weight: 500; color: #9A9590; }
    </style>

    @stack('styles')
</head>

<body class="no-transition">
    <div class="app-container">

        {{-- Hamburger: collapses the sidebar on desktop, opens it as a drawer on mobile --}}
        <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle menu" aria-controls="sidebar" aria-expanded="true">
            <i class="bi bi-list"></i>
        </button>
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        @include('employee.layouts.header')

        <div class="main-wrapper">

            @include('employee.layouts.sidebar')

            <main class="app-content">
                @yield('content')
            </main>

        </div>

        @include('employee.layouts.footer')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>

    <script>
        (function () {
            const body      = document.body;
            const toggle    = document.getElementById('sidebarToggle');
            const backdrop  = document.getElementById('sidebarBackdrop');
            const sidebar   = document.querySelector('.app-sidebar');
            const KEY       = 'employee_sidebar_collapsed';
            const isDesktop = () => window.matchMedia('(min-width: 992px)').matches;

            if (sidebar && !sidebar.id) sidebar.id = 'sidebar';

            function syncAria() {
                const open = isDesktop()
                    ? !body.classList.contains('sidebar-collapsed')
                    : body.classList.contains('sidebar-open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            // Restore saved desktop state without animating
            try { if (localStorage.getItem(KEY) === '1') body.classList.add('sidebar-collapsed'); } catch (e) {}
            syncAria();
            requestAnimationFrame(() => requestAnimationFrame(() => body.classList.remove('no-transition')));

            toggle.addEventListener('click', function () {
                if (isDesktop()) {
                    const collapsed = body.classList.toggle('sidebar-collapsed');
                    try { localStorage.setItem(KEY, collapsed ? '1' : '0'); } catch (e) {}
                } else {
                    body.classList.toggle('sidebar-open');
                }
                syncAria();
            });

            backdrop.addEventListener('click', function () {
                body.classList.remove('sidebar-open');
                syncAria();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && body.classList.contains('sidebar-open')) {
                    body.classList.remove('sidebar-open');
                    syncAria();
                }
            });

            // Tooltips for the icon rail
            if (sidebar) {
                sidebar.querySelectorAll('.nav-link').forEach(function (l) {
                    if (!l.getAttribute('title')) l.setAttribute('title', l.textContent.replace(/\s+/g, ' ').trim());
                });

                // In the icon rail, clicking a dropdown parent expands the sidebar and opens that menu
                sidebar.addEventListener('click', function (e) {
                    const a = e.target.closest('[data-bs-toggle="collapse"]');
                    if (a && isDesktop() && body.classList.contains('sidebar-collapsed')) {
                        e.preventDefault();
                        e.stopPropagation();
                        body.classList.remove('sidebar-collapsed');
                        try { localStorage.setItem(KEY, '0'); } catch (err) {}
                        const target = document.querySelector(a.getAttribute('href'));
                        if (target) target.classList.add('show');
                        a.setAttribute('aria-expanded', 'true');
                        syncAria();
                    }
                });

                // Close the mobile drawer after tapping a real navigation link
                sidebar.addEventListener('click', function (e) {
                    const a = e.target.closest('a[href]');
                    if (a && !isDesktop() && a.getAttribute('href') !== '#' && !a.hasAttribute('data-bs-toggle')) {
                        body.classList.remove('sidebar-open');
                        syncAria();
                    }
                });
            }

            window.addEventListener('resize', function () {
                if (isDesktop()) body.classList.remove('sidebar-open');
                syncAria();
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
