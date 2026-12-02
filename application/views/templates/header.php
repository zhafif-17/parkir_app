<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($title) ? htmlspecialchars($title) . ' - ' : '' ?>Parkir Kendaraan</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<style>
    :root {
        --app-font-body: 'Inter', sans-serif;
        --app-font-heading: 'Plus Jakarta Sans', sans-serif;
        --app-page: #f4f6fb;
        --app-sidebar: #1b2635;
        --app-sidebar-hover: #223744;
        --app-accent: #19b99c;
        --app-primary: #087f6c;
        --app-border: #e5e9f0;
        --app-muted: #5f6e82;
        --bs-primary: var(--app-primary);
        --bs-primary-rgb: 8, 127, 108;
        --bs-link-color: var(--app-primary);
        --bs-link-hover-color: #066554;
    }
    body {
        background-color: var(--app-page);
        color: #253247;
        font-family: var(--app-font-body);
        font-variant-numeric: tabular-nums;
    }
    button, input, select, textarea, .btn { font-family: var(--app-font-body); }
    h1, h2, h3, h4, h5, h6, .page-title, .dashboard-stat-title, .card-title {
        font-family: var(--app-font-heading);
    }
    td, .value, .revenue-chart text { font-variant-numeric: tabular-nums; }
    .sidebar { flex: 0 0 230px; min-height: 100vh; background-color: var(--app-sidebar); }
    .sidebar a { color: #a7b3c4; text-decoration: none; display: block; padding: 10px 18px; border-radius: 6px; margin: 2px 8px; }
    .sidebar a:hover { background-color: var(--app-sidebar-hover); color: #fff; }
    .sidebar a.active { background-color: #1d343e; color: #fff; box-shadow: inset 3px 0 var(--app-accent); }
    .sidebar .brand { color: #fff; font-weight: 700; padding: 18px; font-size: 1.1rem; border-bottom: 1px solid #344153; }
    .sidebar-logo { width: 36px; height: 36px; flex: 0 0 36px; object-fit: contain; }
    .sidebar-toggle, .sidebar-close { display: none; }
    .main-content { padding: 24px; }
    .card { border-color: var(--app-border); }
    .stat-card { border-radius: 9px; box-shadow: 0 1px 3px rgba(24, 39, 61, .06); }
    .stat-card .value { font-size: 1.8rem; font-weight: 700; }
    .revenue-chart { height: 220px; }
    .revenue-chart svg { display: block; width: 100%; height: 100%; font-family: var(--app-font-body); }
    .revenue-chart-status { display: flex; height: 100%; align-items: center; justify-content: center; text-align: center; color: var(--app-muted); }
    .topbar { background: #fff; border-bottom: 1px solid var(--app-border); padding: 12px 24px; }
    .text-muted { color: var(--app-muted) !important; }
    .table-data { margin-bottom: 0; color: #5f6e82; font-size: .9rem; }
    .table-data > :not(caption) > * > * { padding: .72rem .95rem; border-bottom-color: #e9edf3; vertical-align: middle; }
    .table-data thead th {
        background: #f8f9fb;
        color: #65748b;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
        white-space: nowrap;
        border-bottom: 1px solid #e1e6ee;
    }
    .table-data tbody tr:hover > * { background: #f8fafc; }
    .table-data tbody tr:last-child > * { border-bottom: 0; }
    .table-data .badge.bg-success,
    .table-data .badge.bg-secondary,
    .table-data .badge.bg-warning,
    .table-data .badge.bg-danger {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: 0;
        background: transparent !important;
        font-size: .85em;
        font-weight: 500;
    }
    .table-data .badge.bg-success { color: #147a3d !important; }
    .table-data .badge.bg-secondary { color: #5f6e82 !important; }
    .table-data .badge.bg-warning { color: #916200 !important; }
    .table-data .badge.bg-danger { color: #b42318 !important; }
    .table-data .badge.bg-success::before,
    .table-data .badge.bg-secondary::before,
    .table-data .badge.bg-warning::before,
    .table-data .badge.bg-danger::before {
        content: "";
        width: 7px;
        height: 7px;
        flex: 0 0 7px;
        border-radius: 50%;
        background: currentColor;
    }
    .btn-dark {
        --bs-btn-color: #fff;
        --bs-btn-bg: var(--app-primary);
        --bs-btn-border-color: var(--app-primary);
        --bs-btn-hover-color: #fff;
        --bs-btn-hover-bg: #066554;
        --bs-btn-hover-border-color: #066554;
        --bs-btn-active-bg: #055748;
        --bs-btn-active-border-color: #055748;
        --bs-btn-disabled-bg: #087f6c;
        --bs-btn-disabled-border-color: #087f6c;
    }
    .btn-outline-dark {
        --bs-btn-color: #34445a;
        --bs-btn-border-color: #aeb8c6;
        --bs-btn-hover-color: #fff;
        --bs-btn-hover-bg: var(--app-sidebar);
        --bs-btn-hover-border-color: var(--app-sidebar);
        --bs-btn-active-bg: #121b28;
        --bs-btn-active-border-color: #121b28;
    }
    @media (max-width: 767.98px) {
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1050;
            width: 280px !important;
            max-width: 85vw;
            height: 100vh;
            height: 100dvh;
            min-height: 0;
            overflow-y: auto;
            transform: translateX(-100%);
            transition: transform .2s ease;
        }
        body.sidebar-open .sidebar { transform: translateX(0); }
        body.sidebar-open { overflow: hidden; }
        body.sidebar-open .flex-grow-1::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: 1040;
            background: rgba(15, 25, 39, .55);
        }
        .sidebar .brand { min-height: 60px; }
        .sidebar-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            padding: 0;
            border: 0;
        }
        .sidebar-close {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            padding: 0;
            border: 0;
            border-radius: 6px;
            background: transparent;
            color: #fff;
        }
        .sidebar-close:hover { background: var(--app-sidebar-hover); }
        .flex-grow-1 { width: 100%; min-width: 0; }
    }
    @media (min-width: 768px) and (max-width: 991.98px) {
        .flex-grow-1 { min-width: 0; }
    }
    @media (max-width: 767.98px) {
        .topbar { flex-wrap: wrap; gap: 8px; padding: 12px 16px; }
        .main-content { padding: 16px; }
        .revenue-chart { height: 140px; }
        .dashboard-actions { flex-direction: column; }
        .dashboard-actions .btn { width: 100%; min-height: 44px; }
        .filter-toggle { min-height: 44px; }
        .filter-chevron { transition: transform .15s ease; }
        .filter-toggle[aria-expanded="true"] .filter-chevron { transform: rotate(180deg); }
        .main-content .card-body > .d-flex { flex-wrap: wrap; }
        .main-content .card-body .d-flex.gap-2 { flex-wrap: wrap; width: 100%; }
        .main-content .card-body .d-flex.gap-2 .form-control { flex: 1 1 140px; min-width: 0; }
    }
    @media (prefers-reduced-motion: reduce) {
        .sidebar { transition: none; }
        .filter-chevron { transition: none; }
    }
    table.dataTable thead th { white-space: nowrap; }
    @media print {
        .no-print { display: none !important; }
    }
</style>
</head>
<body>
<div class="d-flex">
