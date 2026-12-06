@extends('employee.layouts.employee')

@section('title', 'Dashboard - Skills Hut Ltd')

@push('styles')
<style>
    :root {
        --brand: #FF5E2B;
        --brand-dark: #E04B1A;
        --brand-soft: #FFF1EB;
        --ink: #1F1A17;
        --muted: #8A817B;
        --line: #EFEAE5;
        --soft: #F4EFEA;
        --tint: #FBF7F4;
        --shadow: 0 1px 2px rgba(31,26,23,.04), 0 8px 24px rgba(31,26,23,.06);

        --annual: #10B981;  --annual-2: #6EE7B7;
        --sick:   #F43F5E;  --sick-2:   #FDA4AF;
        --casual: #F59E0B;  --casual-2: #FCD34D;
        --other:  #3B82F6;  --other-2:  #93C5FD;
    }

    /* ---------- Hero ---------- */
    .hero { position: relative; overflow: hidden; border-radius: 20px; padding: 26px 30px; color: #fff; box-shadow: var(--shadow);
            background: linear-gradient(120deg, #1F1A17 0%, #3B2519 55%, #7A3A1C 100%); }
    .hero::before { content: ""; position: absolute; right: -60px; top: -90px; width: 320px; height: 320px; border-radius: 50%; background: radial-gradient(circle, rgba(255,94,43,.6), transparent 70%); }
    .hero::after { content: ""; position: absolute; left: 38%; bottom: -130px; width: 260px; height: 260px; border-radius: 50%; background: radial-gradient(circle, rgba(255,160,90,.24), transparent 70%); }
    .hero > * { position: relative; z-index: 1; }
    .hero-date { display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.18); border-radius: 20px; padding: 4px 12px; font-size: .74rem; margin-bottom: 10px; }
    .hero-title { font-family: 'Outfit', sans-serif; font-size: clamp(1.4rem, 4vw, 1.8rem); font-weight: 700; margin: 0 0 4px; }
    .hero-sub { color: rgba(255,255,255,.74); font-size: .88rem; margin: 0; }

    .btn-brand { background: var(--brand); color: #fff; border: none; border-radius: 10px; font-size: .86rem; font-weight: 700; padding: 10px 18px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 6px 16px rgba(255,94,43,.35); transition: background .2s, transform .2s; }
    .btn-brand:hover { background: var(--brand-dark); color: #fff; transform: translateY(-1px); }
    .btn-brand:focus-visible, .cal-nav a:focus-visible, .btn-view:focus-visible, .rec-tab:focus-visible, .cal-scroll:focus-visible { outline: 2px solid var(--ink); outline-offset: 2px; }

    /* ---------- KPI cards ---------- */
    .kpi-card { position: relative; overflow: hidden; border-radius: 18px; padding: 20px; height: 100%; color: #fff; box-shadow: var(--shadow); transition: transform .2s, box-shadow .2s; }
    .kpi-card:hover { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(31,26,23,.16); }
    .kpi-card::after { content: ""; position: absolute; right: -34px; bottom: -44px; width: 140px; height: 140px; border-radius: 50%; background: rgba(255,255,255,.13); }
    .kpi-card > * { position: relative; z-index: 1; }
    .kpi-orange { background: linear-gradient(135deg, #FF5E2B 0%, #FF9A5C 100%); }
    .kpi-violet { background: linear-gradient(135deg, #6D4AFF 0%, #A78BFA 100%); }
    .kpi-teal   { background: linear-gradient(135deg, #0D9488 0%, #34D399 100%); }
    .kpi-dark   { background: linear-gradient(135deg, #1F2937 0%, #475569 100%); }
    .kpi-head { display: flex; justify-content: space-between; align-items: center; }
    .kpi-icon { width: 42px; height: 42px; border-radius: 12px; background: rgba(255,255,255,.22); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
    .kpi-chip { font-size: .68rem; font-weight: 700; background: rgba(255,255,255,.22); border-radius: 20px; padding: 4px 10px; }
    .kpi-label { font-size: .8rem; opacity: .92; margin-top: 14px; }
    .kpi-value { font-family: 'Outfit', sans-serif; font-size: 2.2rem; font-weight: 700; line-height: 1.1; margin: 2px 0 8px; }
    .kpi-value.sm { font-size: 1.45rem; padding: 6px 0 4px; }
    .kpi-foot { display: flex; align-items: center; gap: 10px; font-size: .74rem; opacity: .92; }
    .kpi-bar { height: 6px; border-radius: 6px; background: rgba(255,255,255,.3); overflow: hidden; width: 80px; flex-shrink: 0; }
    .kpi-bar span { display: block; height: 100%; border-radius: 6px; background: #fff; }

    /* ---------- Panels ---------- */
    .panel { background: #fff; border: 1px solid var(--line); border-radius: 18px; padding: 22px; box-shadow: var(--shadow); }
    .panel-head { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; }
    .panel-title { display: flex; align-items: center; gap: 10px; font-family: 'Outfit', sans-serif; font-size: 1.05rem; font-weight: 700; color: var(--ink); margin: 0; }
    .title-icon { width: 32px; height: 32px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: .95rem; flex-shrink: 0; }
    .ti-orange { background: #FFF1EB; color: #FF5E2B; }
    .ti-violet { background: #F0EBFF; color: #6D4AFF; }
    .ti-teal   { background: #E0F7F3; color: #0D9488; }
    .ti-amber  { background: #FEF3C7; color: #D97706; }
    .ti-blue   { background: #E6F0FF; color: #2563EB; }
    .ti-pink   { background: #FDE7F0; color: #DB2777; }

    /* Below-the-fold panels render lazily (faster first paint) */
    .defer { content-visibility: auto; contain-intrinsic-size: auto 560px; }

    /* ---------- Leave rings ---------- */
    .rings { display: grid; grid-template-columns: repeat(auto-fit, minmax(110px, 1fr)); gap: 14px; text-align: center; }
    .ring-card { border-radius: 16px; padding: 16px 8px 14px; background: var(--tint); border: 1px solid var(--line); transition: transform .2s, box-shadow .2s; }
    .ring-card:hover { transform: translateY(-3px); box-shadow: 0 10px 22px rgba(31,26,23,.09); }
    .ring-card.rc-annual { background: linear-gradient(160deg, #ECFDF5 0%, #fff 70%); }
    .ring-card.rc-sick   { background: linear-gradient(160deg, #FFF1F2 0%, #fff 70%); }
    .ring-card.rc-casual { background: linear-gradient(160deg, #FFFBEB 0%, #fff 70%); }
    .ring-card.rc-other  { background: linear-gradient(160deg, #EFF6FF 0%, #fff 70%); }
    .ring { position: relative; width: 96px; max-width: 100%; aspect-ratio: 1; margin: 0 auto 10px; }
    .ring svg { transform: rotate(-90deg); width: 100%; height: 100%; }
    .ring-track { fill: none; stroke: #EDE8E3; stroke-width: 9; }
    .ring-value { fill: none; stroke-width: 9; stroke-linecap: round; }
    .ring-number { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-family: 'Outfit', sans-serif; font-size: 1.55rem; font-weight: 700; color: var(--ink); }
    .ring-name { font-weight: 700; font-size: .9rem; color: var(--ink); }
    .ring-sub { font-size: .76rem; color: var(--muted); }

    /* ---------- Team availability ---------- */
    .avail-list { list-style: none; margin: 0; padding: 0; }
    .avail-item { display: flex; align-items: center; gap: 12px; padding: 11px 0; border-bottom: 1px solid var(--soft); }
    .avail-item:last-child { border-bottom: none; padding-bottom: 0; }
    .avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; flex: 0 0 auto; border: 2px solid #fff; box-shadow: 0 0 0 2px var(--brand-soft); }
    .avatar-ph { width: 40px; height: 40px; border-radius: 50%; color: #fff; font-weight: 700; font-size: .78rem; display: flex; align-items: center; justify-content: center; flex: 0 0 auto; }
    .av-0 { background: linear-gradient(135deg, #FF5E2B, #FF9A5C); }
    .av-1 { background: linear-gradient(135deg, #6D4AFF, #A78BFA); }
    .av-2 { background: linear-gradient(135deg, #0D9488, #34D399); }
    .av-3 { background: linear-gradient(135deg, #2563EB, #60A5FA); }
    .av-4 { background: linear-gradient(135deg, #DB2777, #F472B6); }
    .avail-name { font-size: .88rem; font-weight: 700; color: var(--ink); line-height: 1.2; }
    .chip { display: inline-block; font-size: .68rem; font-weight: 700; padding: 3px 10px; border-radius: 20px; margin-top: 3px; }
    .chip-available { background: #D1FAE5; color: #047857; }
    .chip-leave { background: #FEE2E2; color: #B91C1C; }

    /* ---------- Calendar (week view) ---------- */
    .cal-top { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; }
    .cal-controls { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }
    .seg-week { background: linear-gradient(135deg, #FF5E2B, #FF9A5C); color: #fff; font-size: .8rem; font-weight: 700; padding: 6px 18px; border-radius: 20px; box-shadow: 0 4px 12px rgba(255,94,43,.3); }
    .cal-nav { display: flex; align-items: center; flex-wrap: wrap; gap: 6px; }
    .cal-nav a { border: 1px solid var(--line); background: #fff; color: var(--ink); border-radius: 10px; padding: 5px 11px; font-size: .8rem; font-weight: 700; text-decoration: none; transition: all .2s; }
    .cal-nav a:hover { background: var(--brand-soft); color: var(--brand); border-color: #FFD3C2; }
    .cal-range { font-size: .8rem; color: var(--muted); font-weight: 600; margin: 0 4px; white-space: nowrap; }
    .cal-hint { display: none; font-size: .74rem; color: var(--muted); margin: -8px 0 10px; }

    .cal-scroll { overflow-x: auto; border: 1px solid var(--line); border-radius: 12px; -webkit-overflow-scrolling: touch; }
    .cal { width: 100%; min-width: 760px; border-collapse: separate; border-spacing: 0; table-layout: fixed; }
    .cal th, .cal td { border-right: 1px solid #F1ECE7; border-bottom: 1px solid #F1ECE7; padding: 5px; vertical-align: top; }
    .cal th:last-child, .cal td:last-child { border-right: none; }
    .cal tbody tr:last-child td { border-bottom: none; }
    .cal thead th { text-align: center; background: var(--tint); font-weight: 600; font-size: .68rem; color: var(--muted); padding: 8px 4px; }
    .cal thead th b { display: block; font-family: 'Outfit', sans-serif; font-size: 1.3rem; color: var(--ink); line-height: 1.2; }
    .cal thead th.today { background: linear-gradient(180deg, #FFE3D6, #FFF1EB); }
    .cal thead th.today b { color: var(--brand); }
    /* Sticky first column: swipe korleo member-er nam dekha jay */
    .cal thead th.corner { position: sticky; left: 0; z-index: 3; width: 112px; background: linear-gradient(135deg, #FF5E2B, #FF8A55); color: #fff; font-size: .8rem; font-weight: 700; text-align: left; padding-left: 12px; }
    .cal td.member { position: sticky; left: 0; z-index: 2; background: linear-gradient(135deg, #FFEDE4, #FFE0D1); font-size: .78rem; font-weight: 700; color: var(--ink); height: 70px; padding-left: 12px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .cal td.weekend { background: #F8F5F2; }
    .cal td.is-today { box-shadow: inset 0 0 0 2px var(--brand); }
    .cell-tag { border-radius: 8px; padding: 6px 7px; font-size: .68rem; line-height: 1.3; font-weight: 600; color: #2D2926; min-height: 100%; overflow-wrap: anywhere; border-left: 3px solid transparent; }
    .tag-annual  { background: linear-gradient(135deg, #D1FAE5, #ECFDF5); border-left-color: #10B981; }
    .tag-sick    { background: linear-gradient(135deg, #FFE4E6, #FFF1F2); border-left-color: #F43F5E; }
    .tag-casual  { background: linear-gradient(135deg, #FEF3C7, #FFFBEB); border-left-color: #F59E0B; }
    .tag-other   { background: linear-gradient(135deg, #DBEAFE, #EFF6FF); border-left-color: #3B82F6; }
    .tag-holiday { background: linear-gradient(135deg, #E4DDFB, #F3EFFE); border-left-color: #7C5CF0; }
    .tag-anniv   { background: linear-gradient(135deg, #CFF5E0, #E8FAF0); border-left-color: #16A34A; }
    .tag-pending { background: #fff; border: 1px dashed var(--brand); border-left: 3px solid var(--brand); }
    .legend { display: flex; flex-wrap: wrap; gap: 8px 18px; margin-top: 16px; font-size: .76rem; color: var(--muted); }
    .legend i { display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 6px; vertical-align: -1px; }

    /* ---------- Leave record ---------- */
    .rec-table { width: 100%; border-collapse: collapse; }
    .rec-table th { font-size: .72rem; font-weight: 700; color: var(--muted); background: var(--tint); padding: 10px 12px; text-align: left; border: none; }
    .rec-table th:first-child { border-radius: 10px 0 0 10px; }
    .rec-table th:last-child { border-radius: 0 10px 10px 0; }
    .rec-table td { padding: 14px 12px; font-size: .85rem; color: var(--ink); border-bottom: 1px solid var(--soft); vertical-align: middle; }
    .rec-table tbody tr:last-child td { border-bottom: none; }
    .rec-table tbody tr:hover td { background: #FFFBF8; }
    .td-progress { min-width: 250px; }
    .pill { font-size: .7rem; font-weight: 700; padding: 4px 11px; border-radius: 20px; border: 1px solid transparent; display: inline-block; white-space: nowrap; }
    .pill-approved { background: #E3F8EC; color: #16A34A; border-color: #BBF0D1; }
    .pill-rejected { background: #FDE8E8; color: #DC2626; border-color: #FECACA; }
    .pill-pending  { background: #FEF3C7; color: #D97706; border-color: #FDE68A; }
    .btn-view { background: #E6F0FF; color: #2563EB; border: 1px solid #BFDBFE; border-radius: 8px; padding: 5px 14px; font-size: .78rem; font-weight: 700; text-decoration: none; transition: all .15s; }
    .btn-view:hover { background: #2563EB; color: #fff; border-color: #2563EB; }
    .note-cell { color: var(--muted); max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

    /* Status tabs */
    .rec-tabs { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 14px; }
    .rec-tab { border: 1px solid var(--line); background: var(--tint); color: #4A4A4A; border-radius: 20px; padding: 5px 14px; font-size: .78rem; font-weight: 700; cursor: pointer; white-space: nowrap; flex: 0 0 auto; transition: all .2s; }
    .rec-tab .count { color: var(--muted); font-weight: 600; margin-left: 4px; }
    .rec-tab:hover { background: var(--brand-soft); color: var(--brand); border-color: #FFD3C2; }
    .rec-tab.active { background: linear-gradient(135deg, #FF5E2B, #FF9A5C); border-color: transparent; color: #fff; box-shadow: 0 4px 12px rgba(255,94,43,.3); }
    .rec-tab.active .count { color: rgba(255,255,255,.85); }

    /* ---------- Approval tracker ---------- */
    .track { list-style: none; margin: 0; padding: 0; display: flex; }
    .track-step { flex: 1 1 0; position: relative; text-align: center; min-width: 0; padding: 0 4px; }
    .track-step + .track-step::before { content: ""; position: absolute; top: 13px; right: 50%; width: 100%; height: 2px; background: var(--line); }
    .track-step.is-done + .track-step.is-done::before,
    .track-step.is-done + .track-step.is-current::before,
    .track-step.is-done + .track-step.is-rejected::before { background: linear-gradient(90deg, #10B981, #34D399); }
    .track-dot { position: relative; z-index: 1; width: 26px; height: 26px; border-radius: 50%; margin: 0 auto 6px; display: flex; align-items: center; justify-content: center; font-size: .72rem; font-weight: 700; background: #fff; border: 2px solid var(--line); color: var(--muted); }
    .is-done .track-dot { background: linear-gradient(135deg, #10B981, #34D399); border-color: #10B981; color: #fff; }
    .is-current .track-dot { border-color: var(--brand); color: var(--brand); box-shadow: 0 0 0 4px rgba(255,94,43,.14); }
    .is-rejected .track-dot { background: linear-gradient(135deg, #EF4444, #F87171); border-color: #EF4444; color: #fff; }
    .is-skipped .track-dot { border-style: dashed; }
    .track-label { display: block; font-size: .76rem; font-weight: 700; color: var(--ink); line-height: 1.2; }
    .is-waiting .track-label, .is-skipped .track-label { color: var(--muted); font-weight: 600; }
    .track-meta { display: block; font-size: .7rem; color: var(--muted); margin-top: 2px; }
    .track-note { display: block; font-size: .7rem; color: #B45309; margin-top: 3px; font-style: italic; overflow-wrap: anywhere; }

    .track-compact { min-width: 250px; }
    .track-compact .track-step { padding: 0 2px; }
    .track-compact .track-step + .track-step::before { top: 9px; }
    .track-compact .track-dot { width: 20px; height: 20px; font-size: .6rem; margin-bottom: 4px; }
    .track-compact .track-label { font-size: .64rem; font-weight: 600; }

    .track-card { border: 1px solid #FFD9C8; background: linear-gradient(135deg, #FFF6F1 0%, #fff 60%); position: relative; overflow: hidden; }
    .track-card::before { content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background: linear-gradient(180deg, #FF5E2B, #FF9A5C); }
    .track-card-meta { font-size: .82rem; color: var(--muted); }

    /* ---------- Holidays ---------- */
    .holiday-list { list-style: none; margin: 0; padding: 0; }
    .holiday-item { display: flex; align-items: center; gap: 12px; padding: 11px 0; border-bottom: 1px solid var(--soft); }
    .holiday-item:last-child { border-bottom: none; }
    .holiday-badge { width: 46px; flex: 0 0 46px; border-radius: 12px; text-align: center; padding: 5px 0 6px; color: #fff; line-height: 1.1; }
    .holiday-badge b { display: block; font-family: 'Outfit', sans-serif; font-size: 1.15rem; }
    .holiday-badge span { font-size: .62rem; font-weight: 700; letter-spacing: .6px; text-transform: uppercase; opacity: .92; }
    .hb-0 { background: linear-gradient(135deg, #FF5E2B, #FF9A5C); }
    .hb-1 { background: linear-gradient(135deg, #6D4AFF, #A78BFA); }
    .hb-2 { background: linear-gradient(135deg, #0D9488, #34D399); }
    .hb-3 { background: linear-gradient(135deg, #2563EB, #60A5FA); }
    .hb-4 { background: linear-gradient(135deg, #DB2777, #F472B6); }
    .holiday-name { font-size: .85rem; font-weight: 700; color: var(--ink); }
    .holiday-day { font-size: .74rem; color: var(--muted); }
    .empty { color: #B2ADA7; font-size: .84rem; text-align: center; padding: 18px 0; }

    /* ---------- HR support ---------- */
    .support-card { position: relative; overflow: hidden; border-radius: 18px; padding: 22px; color: #fff; box-shadow: var(--shadow); background: linear-gradient(135deg, #6D4AFF 0%, #A78BFA 100%); }
    .support-card::after { content: ""; position: absolute; right: -40px; bottom: -50px; width: 160px; height: 160px; border-radius: 50%; background: rgba(255,255,255,.14); }
    .support-card > * { position: relative; z-index: 1; }
    .support-card .panel-title { color: #fff; }
    .support-card .avatar { box-shadow: 0 0 0 2px rgba(255,255,255,.5); }
    .support-card .avatar-ph { background: rgba(255,255,255,.25); }
    .support-card .avail-name { color: #fff; }
    .btn-white { background: #fff; color: #5B3FE0; border: none; border-radius: 10px; font-size: .84rem; font-weight: 700; padding: 10px 16px; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 6px; transition: transform .2s; }
    .btn-white:hover { transform: translateY(-1px); color: #5B3FE0; }

    @media (prefers-reduced-motion: no-preference) {
        .ring-value { transition: stroke-dasharray .6s ease; }
    }
    @media (prefers-reduced-motion: reduce) {
        .kpi-card, .ring-card, .btn-brand { transition: none; }
        .kpi-card:hover, .ring-card:hover { transform: none; }
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 991.98px) {
        .cal-hint { display: block; }
    }

    @media (max-width: 767.98px) {
        .rec-tabs { flex-wrap: nowrap; overflow-x: auto; padding-bottom: 8px; -webkit-overflow-scrolling: touch; gap: 8px; }
        .rec-tab { flex-shrink: 0; }

        .rec-table, .rec-table tbody { display: block; }
        .rec-table thead { display: none; }
        .rec-table tbody tr { display: block; border: 1px solid var(--line); border-radius: 14px; padding: 12px 16px; margin-bottom: 12px; background: #fff; box-shadow: var(--shadow); }
        .rec-table tbody tr[hidden] { display: none; }
        .rec-table td { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; padding: 8px 0; border-bottom: 1px dashed var(--soft); text-align: right; }
        .rec-table tbody tr td:last-child { border-bottom: none; }
        .rec-table td::before { content: attr(data-label); flex: 0 0 90px; font-size: .72rem; font-weight: 700; color: var(--muted); text-align: left; }
        .rec-table td.empty { display: block; text-align: center; padding: 16px 0; }
        .rec-table td.empty::before { content: none; }
        .rec-table td.td-progress { display: block; min-width: 0; text-align: left; }
        .rec-table td.td-progress::before { display: block; margin-bottom: 8px; }
        .note-cell { max-width: 60%; word-break: break-word; white-space: normal; }
        .track-compact { min-width: 0; width: 100%; }
    }

    @media (max-width: 575.98px) {
        .hero { padding: 18px; border-radius: 16px; }
        .hero .btn-brand { width: 100%; justify-content: center; }
        .kpi-card { padding: 14px; border-radius: 16px; }
        .kpi-icon { width: 34px; height: 34px; font-size: 1rem; border-radius: 10px; }
        .kpi-value { font-size: 1.7rem; }
        .kpi-value.sm { font-size: 1.15rem; }
        .kpi-label { font-size: .74rem; margin-top: 10px; }
        .kpi-foot { font-size: .68rem; }
        .kpi-chip { display: none; }
        .kpi-bar { width: 44px; }

        .panel { padding: 16px; border-radius: 16px; }
        .panel-head { flex-direction: column; align-items: flex-start; }
        .panel-head .btn-brand { width: 100%; justify-content: center; }

        .cal { min-width: 600px; }
        .cal thead th.corner { width: 80px; min-width: 80px; }
        .cal td.member { font-size: .72rem; padding-left: 8px; min-width: 80px; }
        .cal-range { white-space: normal; text-align: center; }

        .rings { grid-template-columns: repeat(2, 1fr); gap: 12px; }
        .ring { width: 84px; }
        .ring-number { font-size: 1.3rem; }

        .track:not(.track-compact) { flex-direction: column; gap: 16px; }
        .track:not(.track-compact) .track-step { display: flex; align-items: flex-start; gap: 12px; text-align: left; padding: 0; position: relative; }
        .track:not(.track-compact) .track-step::before { display: none; }
        .track:not(.track-compact) .track-dot { margin: 0; flex-shrink: 0; }
        .track:not(.track-compact) .track-step:not(:last-child)::after { content: ""; position: absolute; left: 12px; top: 26px; bottom: -16px; width: 2px; background: var(--line); }
        .track:not(.track-compact) .track-step.is-done:not(:last-child)::after { background: #10B981; }
    }
</style>
@endpush

@section('content')

@php
    use Carbon\Carbon;

    $me = auth('employee')->user();

    $typeClass = function ($name) {
        $n = strtolower($name ?? '');
        return match (true) {
            str_contains($n, 'annual') => 'annual',
            str_contains($n, 'sick')   => 'sick',
            str_contains($n, 'casual') => 'casual',
            default                    => 'other',
        };
    };

    $ordinal = function ($n) {
        $n = (int) $n;
        $suffix = in_array($n % 100, [11, 12, 13]) ? 'th' : ([1 => 'st', 2 => 'nd', 3 => 'rd'][$n % 10] ?? 'th');
        return $n . $suffix;
    };

    $initials = fn ($name) => strtoupper(mb_substr($name ?? 'E', 0, 2));
    $avClass  = fn ($n) => 'av-' . (crc32((string) $n) % 5);
    $circ = 2 * pi() * 42;

    // Approval tracker renderer (alada partial lagbe na)
    $renderTracker = function ($leave, $compact = false) {
        $icons = [
            'done'     => 'bi-check-lg',
            'rejected' => 'bi-x-lg',
            'current'  => 'bi-hourglass-split',
            'skipped'  => 'bi-dash-lg',
        ];

        $html = '<ol class="track ' . ($compact ? 'track-compact' : '') . '" aria-label="Leave approval progress">';

        foreach ($leave->tracking as $i => $s) {
            $inner = isset($icons[$s['state']])
                ? '<i class="bi ' . $icons[$s['state']] . '" aria-hidden="true"></i>'
                : ($i + 1);

            $html .= '<li class="track-step is-' . e($s['state']) . '">'
                  . '<span class="track-dot"><span class="visually-hidden">' . e(ucfirst($s['state'])) . ':</span>' . $inner . '</span>'
                  . '<span class="track-label">' . e($s['label']) . '</span>';

            if (! $compact) {
                if ($s['meta'] && $s['meta'] !== '-') {
                    $html .= '<span class="track-meta">' . e($s['meta']) . '</span>';
                }
                if ($s['note']) {
                    $html .= '<span class="track-note">“' . e($s['note']) . '”</span>';
                }
            }

            $html .= '</li>';
        }

        return $html . '</ol>';
    };

    // ---- Leave tracking / record (ek bar-e compute) ----
    $activeLeave = $recentLeaves->firstWhere('status', 'pending');

    $counts      = $recentLeaves->countBy(fn ($l) => in_array($l->status, ['approved', 'rejected'], true) ? $l->status : 'pending');
    $cntPending  = $counts['pending']  ?? 0;
    $cntApproved = $counts['approved'] ?? 0;
    $cntRejected = $counts['rejected'] ?? 0;

    $leaveShowRoute = \Route::has('employee.leave.show');

    // ---- KPI numbers ----
    $balanceList    = collect($balances);
    $totalRemaining = (float) $balanceList->sum('remaining');
    $totalAllowed   = (float) $balanceList->sum('allowed');
    $remainingPct   = $totalAllowed > 0 ? min(100, round($totalRemaining / $totalAllowed * 100)) : 0;
    $nextHoliday    = collect($holidays)->first();
    $nextHolidayAt  = $nextHoliday ? Carbon::parse($nextHoliday->date) : null;

    // ---- Calendar: shob kichu ek bar-e precompute, cell-er bhitore Carbon::parse nai ----
    $dayMeta = $days->map(fn ($d) => [
        'key'     => $d->toDateString(),
        'md'      => $d->format('m-d'),
        'year'    => $d->year,
        'today'   => $d->isToday(),
        'weekend' => $d->isFriday() || $d->isSaturday(), // Bangladesh weekend
        'dow'     => strtoupper($d->format('D')),
        'num'     => $d->format('d'),
    ])->values();

    $dayKeys = $dayMeta->pluck('key')->all();

    // [employee_id][Y-m-d] => ['label' => ..., 'class' => ..., 'pending' => bool]
    $calMap = [];
    foreach ($weekLeaves as $empId => $list) {
        foreach ($list as $l) {
            $lf = Carbon::parse($l->from_date);
            $lt = Carbon::parse($l->to_date);
            $fromKey = $lf->toDateString();
            $toKey   = $lt->toDateString();
            $typeName = $l->leaveType->name ?? '';

            $entry = [
                'label'   => ($typeName ?: 'Leave')
                    . ($lf->isSameDay($lt) ? ' for 1 day' : ' from ' . $ordinal($lf->day) . ' to ' . $ordinal($lt->day)),
                'class'   => $l->status === 'pending' ? 'tag-pending' : 'tag-' . $typeClass($typeName),
                'pending' => $l->status === 'pending',
            ];

            foreach ($dayKeys as $k) {
                if ($k >= $fromKey && $k <= $toKey) {
                    $calMap[$empId][$k] ??= $entry;
                }
            }
        }
    }
@endphp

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
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <span class="hero-date"><i class="bi bi-calendar3"></i>{{ now()->format('l, d M Y') }}</span>
            <h1 class="hero-title">Welcome back, {{ $me->name ?? 'Employee' }}!</h1>
            <p class="hero-sub">
                {{ $me->designation ?? '' }}@if($me->department) · {{ $me->department->name }}@endif
            </p>
        </div>
        <a href="{{ route('employee.leave.create') }}" class="btn-brand">
            <i class="bi bi-plus-circle"></i> Request a leave
        </a>
    </div>
</div>

{{-- KPI cards --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
        <div class="kpi-card kpi-orange">
            <div class="kpi-head"><div class="kpi-icon"><i class="bi bi-calendar2-check-fill"></i></div></div>
            <div class="kpi-label">Leave days remaining</div>
            <div class="kpi-value">{{ rtrim(rtrim(number_format($totalRemaining, 1), '0'), '.') }}</div>
            <div class="kpi-foot">
                <div class="kpi-bar"><span style="width:{{ $remainingPct }}%;"></span></div>
                {{ $remainingPct }}% of {{ rtrim(rtrim(number_format($totalAllowed, 1), '0'), '.') }}
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card kpi-violet">
            <div class="kpi-head">
                <div class="kpi-icon"><i class="bi bi-hourglass-split"></i></div>
                <span class="kpi-chip">{{ $cntPending ? 'In review' : 'All clear' }}</span>
            </div>
            <div class="kpi-label">Pending requests</div>
            <div class="kpi-value">{{ $cntPending }}</div>
            <div class="kpi-foot">Awaiting approval</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card kpi-teal">
            <div class="kpi-head"><div class="kpi-icon"><i class="bi bi-patch-check-fill"></i></div></div>
            <div class="kpi-label">Approved leaves</div>
            <div class="kpi-value">{{ $cntApproved }}</div>
            <div class="kpi-foot">{{ $cntRejected }} rejected</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card kpi-dark">
            <div class="kpi-head"><div class="kpi-icon"><i class="bi bi-stars"></i></div></div>
            <div class="kpi-label">Next holiday</div>
            @if($nextHolidayAt)
                <div class="kpi-value sm">{{ $nextHolidayAt->format('M d') }}</div>
                <div class="kpi-foot">{{ $nextHoliday->name }}</div>
            @else
                <div class="kpi-value sm">None yet</div>
                <div class="kpi-foot">No holidays added</div>
            @endif
        </div>
    </div>
</div>

<div class="row g-3">

    {{-- ================= Main column ================= --}}
    <div class="col-xl-9">

        {{-- Current request tracker --}}
        @if($activeLeave)
            @php
                $af = Carbon::parse($activeLeave->from_date);
                $at = Carbon::parse($activeLeave->to_date);
            @endphp
            <div class="panel track-card mb-3">
                <div class="panel-head">
                    <div>
                        <h2 class="panel-title"><span class="title-icon ti-orange"><i class="bi bi-signpost-split-fill"></i></span>Track your leave request</h2>
                        <div class="track-card-meta mt-1">
                            {{ $activeLeave->leaveType->name ?? 'Leave' }} ·
                            {{ $af->isSameDay($at) ? $af->format('M d, Y') : $af->format('M d') . ' – ' . $at->format('M d, Y') }} ·
                            {{ $activeLeave->duration }} {{ $activeLeave->duration == 1 ? 'day' : 'days' }}
                        </div>
                    </div>
                    <span class="pill pill-pending">{{ $activeLeave->stage_label }}</span>
                </div>

                {!! $renderTracker($activeLeave) !!}
            </div>
        @endif

        <div class="row g-3 mb-3">

            {{-- Leave management --}}
            <div class="col-lg-8">
                <div class="panel h-100">
                    <div class="panel-head">
                        <h2 class="panel-title"><span class="title-icon ti-violet"><i class="bi bi-pie-chart-fill"></i></span>Leave Management</h2>
                        <a href="{{ route('employee.leave.create') }}" class="btn-brand btn-block-sm">
                            <i class="bi bi-plus-circle"></i> Request a leave
                        </a>
                    </div>

                    <div class="rings">
                        @forelse($balances as $b)
                            @php
                                $key = $typeClass($b->name);
                                $pct = $b->allowed > 0 ? min(1, $b->remaining / $b->allowed) : 0;
                                $gid = 'ringGrad' . $loop->index;
                            @endphp
                            <div class="ring-card rc-{{ $key }}">
                                <div class="ring" role="img" aria-label="{{ $b->name }}: {{ $b->remaining }} of {{ $b->allowed }} days remaining">
                                    <svg viewBox="0 0 100 100" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="{{ $gid }}" x1="0" y1="0" x2="1" y2="1">
                                                <stop offset="0%" style="stop-color: var(--{{ $key }});"></stop>
                                                <stop offset="100%" style="stop-color: var(--{{ $key }}-2);"></stop>
                                            </linearGradient>
                                        </defs>
                                        <circle class="ring-track" cx="50" cy="50" r="42"></circle>
                                        <circle class="ring-value" cx="50" cy="50" r="42"
                                                stroke="url(#{{ $gid }})"
                                                style="stroke-dasharray: {{ round($pct * $circ, 1) }} {{ round($circ, 1) }};"></circle>
                                    </svg>
                                    <div class="ring-number">{{ str_pad($b->remaining, 2, '0', STR_PAD_LEFT) }}</div>
                                </div>
                                <div class="ring-name">{{ $b->name }}</div>
                                <div class="ring-sub">remaining of {{ $b->allowed }}</div>
                            </div>
                        @empty
                            <div class="empty" style="grid-column: 1 / -1;">No leave types are set up yet. Ask HR to add them.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Team availability --}}
            <div class="col-lg-4">
                <div class="panel h-100">
                    <div class="panel-head">
                        <h2 class="panel-title"><span class="title-icon ti-teal"><i class="bi bi-people-fill"></i></span>Team Availability</h2>
                    </div>

                    <ul class="avail-list">
                        @forelse($team as $member)
                            @php $away = $todayLeaves->get($member->id); @endphp
                            <li class="avail-item">
                                @if($member->profile_picture)
                                    <img src="{{ asset('storage/' . $member->profile_picture) }}" class="avatar" alt="" width="40" height="40" loading="lazy" decoding="async">
                                @else
                                    <div class="avatar-ph {{ $avClass($member->name) }}">{{ $initials($member->name) }}</div>
                                @endif
                                <div>
                                    <div class="avail-name">{{ $member->name }}</div>
                                    @if($away)
                                        <span class="chip chip-leave">{{ $away->leaveType->name ?? 'On leave' }}</span>
                                    @else
                                        <span class="chip chip-available">Available</span>
                                    @endif
                                </div>
                            </li>
                        @empty
                            <li class="empty">No teammates in your department yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        {{-- Calendar (week) --}}
        <div class="panel mb-3 defer">
            <div class="cal-top">
                <h2 class="panel-title"><span class="title-icon ti-blue"><i class="bi bi-calendar3-week-fill"></i></span>Calendar</h2>
                <div class="cal-controls">
                    <span class="seg-week">Week</span>
                    <div class="cal-nav">
                        <a href="{{ route('employee.dashboard', ['week' => $weekOffset - 1]) }}" aria-label="Previous week"><i class="bi bi-chevron-left"></i></a>
                        <span class="cal-range">{{ $days->first()->format('M d') }} – {{ $days->last()->format('M d, Y') }}</span>
                        <a href="{{ route('employee.dashboard', ['week' => $weekOffset + 1]) }}" aria-label="Next week"><i class="bi bi-chevron-right"></i></a>
                        @if($weekOffset !== 0)
                            <a href="{{ route('employee.dashboard') }}">This week</a>
                        @endif
                    </div>
                </div>
            </div>

            <p class="cal-hint"><i class="bi bi-arrow-left-right"></i> Swipe sideways to see the full week</p>

            <div class="cal-scroll" tabindex="0" role="region" aria-label="Weekly team leave calendar">
                <table class="cal">
                    <thead>
                        <tr>
                            <th class="corner">Team Member</th>
                            @foreach($dayMeta as $m)
                                <th class="{{ $m['today'] ? 'today' : '' }}">
                                    {{ $m['dow'] }}
                                    <b>{{ $m['num'] }}</b>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($calendarRows as $row)
                            @php
                                $rowName = $row->id === $me->id ? $row->name . ' (You)' : $row->name;
                                $rowMap  = $calMap[$row->id] ?? [];

                                // Hire date ek bar-e parse (employment anniversary-er jonno)
                                $hire     = $row->hire_date ? Carbon::parse($row->hire_date) : null;
                                $hireMd   = $hire?->format('m-d');
                                $hireYear = $hire?->year;
                            @endphp
                            <tr>
                                <td class="member" title="{{ $rowName }}">{{ $rowName }}</td>
                                @foreach($dayMeta as $m)
                                    @php
                                        $entry   = $rowMap[$m['key']] ?? null;
                                        $holiday = $holidayDates[$m['key']] ?? null;
                                        $years   = ($hireMd && $hireMd === $m['md'] && $m['year'] > $hireYear) ? $m['year'] - $hireYear : null;
                                    @endphp
                                    <td class="{{ $m['weekend'] ? 'weekend' : '' }} {{ $m['today'] ? 'is-today' : '' }}">
                                        @if($holiday)
                                            <div class="cell-tag tag-holiday">Public Holiday: {{ $holiday }}</div>
                                        @elseif($entry)
                                            <div class="cell-tag {{ $entry['class'] }}">
                                                {{ $entry['label'] }}@if($entry['pending']) <em>(pending)</em>@endif
                                            </div>
                                        @elseif($years)
                                            <div class="cell-tag tag-anniv">{{ $ordinal($years) }} Employment anniversary</div>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="legend">
                <span><i style="background:#10B981"></i>Annual Leave</span>
                <span><i style="background:#F43F5E"></i>Sick Leave</span>
                <span><i style="background:#F59E0B"></i>Casual Leave</span>
                <span><i style="background:#3B82F6"></i>Other Leave</span>
                <span><i style="background:#7C5CF0"></i>Public Holiday</span>
                <span><i style="background:#16A34A"></i>Employment anniversary</span>
            </div>
        </div>

        {{-- Leave record --}}
        <div class="panel defer">
            <div class="panel-head">
                <h2 class="panel-title"><span class="title-icon ti-amber"><i class="bi bi-clock-history"></i></span>Leave Record</h2>
                <a href="{{ route('employee.leave.history') }}" class="btn-brand btn-block-sm">View all history</a>
            </div>

            {{-- Status tabs --}}
            <div class="rec-tabs" role="group" aria-label="Filter leave records by status">
                <button type="button" class="rec-tab active" data-filter="all" aria-pressed="true">All<span class="count">{{ $recentLeaves->count() }}</span></button>
                <button type="button" class="rec-tab" data-filter="pending" aria-pressed="false">Pending<span class="count">{{ $cntPending }}</span></button>
                <button type="button" class="rec-tab" data-filter="approved" aria-pressed="false">Approved<span class="count">{{ $cntApproved }}</span></button>
                <button type="button" class="rec-tab" data-filter="rejected" aria-pressed="false">Rejected<span class="count">{{ $cntRejected }}</span></button>
            </div>

            <div class="table-responsive">
                <table class="rec-table">
                    <thead>
                        <tr>
                            <th>Leave type</th>
                            <th>Status</th>
                            <!--<th>Progress</th>-->
                            <th>Date</th>
                            <th>Notes</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="recBody">
                        @forelse($recentLeaves as $leave)
                            @php
                                $from  = Carbon::parse($leave->from_date);
                                $to    = Carbon::parse($leave->to_date);
                                $st    = $leave->status ?? 'pending';
                                $stKey = in_array($st, ['approved', 'rejected'], true) ? $st : 'pending';
                            @endphp
                            <tr data-status="{{ $stKey }}">
                                <td data-label="Leave type" style="font-weight:600;">
                                    <div>
                                        {{ $leave->leaveType->name ?? 'N/A' }}
                                        <div style="font-size:.74rem;color:var(--muted);font-weight:500;">{{ $leave->duration }} {{ $leave->duration == 1 ? 'day' : 'days' }}</div>
                                    </div>
                                </td>
                                <td data-label="Status"><span class="pill pill-{{ $stKey }}">{{ $leave->stage_label }}</span></td>
                                <!--<td data-label="Progress" class="td-progress">{!! $renderTracker($leave, true) !!}</td>-->
                                <td data-label="Date" style="color:var(--muted);">
                                    {{ $from->isSameDay($to) ? $from->format('M d, Y') : $from->format('M d') . ' – ' . $to->format('M d, Y') }}
                                </td>
                                <td data-label="Notes" class="note-cell" title="{{ $leave->reason }}">{{ $leave->reason }}</td>
                                <td data-label="Action">
                                    <a href="{{ $leaveShowRoute ? route('employee.leave.show', $leave->id) : route('employee.leave.history') }}" class="btn-view">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">No leave requests yet. Use "Request a leave" to submit your first one.</td>
                            </tr>
                        @endforelse
                        <tr id="recEmpty" hidden>
                            <td colspan="6" class="empty" role="status">No requests with this status.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ================= Side column ================= --}}
    <div class="col-xl-3">
        <div class="panel">
            <div class="panel-head">
                <h2 class="panel-title"><span class="title-icon ti-pink"><i class="bi bi-balloon-heart-fill"></i></span>Upcoming Holidays</h2>
            </div>

            <ul class="holiday-list">
                @forelse($holidays as $h)
                    @php $hd = Carbon::parse($h->date); @endphp
                    <li class="holiday-item">
                        <div class="holiday-badge hb-{{ $loop->index % 5 }}">
                            <b>{{ $hd->format('d') }}</b>
                            <span>{{ $hd->format('M') }}</span>
                        </div>
                        <div>
                            <div class="holiday-name">{{ $h->name }}</div>
                            <div class="holiday-day">{{ $hd->format('l, Y') }}</div>
                        </div>
                    </li>
                @empty
                    <li class="empty">No upcoming holidays have been added yet.</li>
                @endforelse
            </ul>
        </div>

        @if(isset($hrManager) && $hrManager)
            <div class="support-card mt-3">
                <h2 class="panel-title mb-3"><span class="title-icon" style="background:rgba(255,255,255,.22);color:#fff;"><i class="bi bi-headset"></i></span>HR Support</h2>
                <div class="d-flex align-items-center gap-3">
                    @if($hrManager->profile_picture ?? null)
                        <img src="{{ asset('storage/' . $hrManager->profile_picture) }}" class="avatar" alt="" width="40" height="40" loading="lazy" decoding="async">
                    @else
                        <div class="avatar-ph">{{ $initials($hrManager->name) }}</div>
                    @endif
                    <div>
                        <div class="avail-name">{{ $hrManager->name }}</div>
                        <div style="font-size:.78rem;color:rgba(255,255,255,.8);">HR</div>
                    </div>
                </div>
                <a href="mailto:{{ $hrManager->email }}" class="btn-white mt-3 w-100"><i class="bi bi-envelope-fill"></i> Email HR</a>
            </div>
        @endif
    </div>

</div>

@endsection

@push('scripts')
<script>
    (function () {
        const tabs  = document.querySelectorAll('.rec-tab');
        const rows  = document.querySelectorAll('#recBody tr[data-status]');
        const empty = document.getElementById('recEmpty');

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                const filter = tab.dataset.filter;
                let visible = 0;

                tabs.forEach(function (t) {
                    const on = t === tab;
                    t.classList.toggle('active', on);
                    t.setAttribute('aria-pressed', on ? 'true' : 'false');
                });

                rows.forEach(function (tr) {
                    const show = filter === 'all' || tr.dataset.status === filter;
                    tr.hidden = !show;
                    if (show) visible++;
                });

                // Row thakle tabei "No requests" message dekhabe
                empty.hidden = visible > 0 || rows.length === 0;
            });
        });
    })();
</script>
@endpush