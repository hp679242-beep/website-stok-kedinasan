<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIMBA') - Dinas Ketahanan Pangan & Peternakan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --hijau-tua:   #1a4d2e;
            --hijau-muda:  #2d7a4f;
            --hijau-aksen: #4caf80;
            --hijau-light: #e8f5ee;
            --emas:        #c9a227;
            --emas-light:  #fff8e1;
            --abu-gelap:   #1e293b;
            --abu-sedang:  #475569;
            --abu-muda:    #f1f5f9;
            --putih:       #ffffff;
            --merah:       #dc3545;
            --biru:        #0d6efd;
            --sidebar-w:   260px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f0f4f8;
            color: var(--abu-gelap);
            margin: 0;
        }

        /* ===== SIDEBAR ===== */
        #sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: linear-gradient(180deg, var(--hijau-tua) 0%, #0f3320 100%);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 24px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }

        .sidebar-brand .logo-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-brand .logo-icon {
            width: 44px; height: 44px;
            background: var(--emas);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .sidebar-brand h1 {
            font-size: 18px;
            font-weight: 800;
            color: #fff;
            margin: 0;
            line-height: 1.2;
            letter-spacing: -0.3px;
        }

        .sidebar-brand p {
            font-size: 10px;
            color: rgba(255,255,255,.55);
            margin: 0;
            line-height: 1.4;
        }

        .sidebar-nav { padding: 12px 12px; flex: 1; }

        .nav-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,.35);
            text-transform: uppercase;
            padding: 8px 8px 4px;
            margin-top: 8px;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            color: rgba(255,255,255,.7);
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 500;
            text-decoration: none;
            transition: all .2s;
            margin-bottom: 2px;
        }

        .sidebar-nav .nav-link i {
            font-size: 16px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background: rgba(255,255,255,.12);
            color: #fff;
        }

        .sidebar-nav .nav-link.active {
            background: var(--hijau-aksen);
            color: #fff;
            box-shadow: 0 4px 12px rgba(76,175,128,.3);
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,.1);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .user-avatar {
            width: 36px; height: 36px;
            background: var(--emas);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px;
            font-weight: 700;
            color: var(--hijau-tua);
            flex-shrink: 0;
        }

        .user-info .name { font-size: 13px; font-weight: 600; color: #fff; }
        .user-info .role { font-size: 11px; color: rgba(255,255,255,.5); }

        .btn-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            padding: 8px;
            background: rgba(220,53,69,.2);
            color: #ff8080;
            border: 1px solid rgba(220,53,69,.3);
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all .2s;
            text-decoration: none;
        }

        .btn-logout:hover {
            background: rgba(220,53,69,.35);
            color: #ffaaaa;
        }

        /* ===== MAIN CONTENT ===== */
        #main-content {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: #fff;
            padding: 14px 28px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--abu-gelap);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-date {
            font-size: 12px;
            color: var(--abu-sedang);
            background: var(--abu-muda);
            padding: 6px 12px;
            border-radius: 20px;
        }

        .content-area {
            padding: 28px;
            flex: 1;
        }

        /* ===== CARDS ===== */
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            border: 1px solid #e2e8f0;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,.08); }

        .stat-card .icon-wrap {
            width: 52px; height: 52px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            margin-bottom: 16px;
        }

        .stat-card .value {
            font-size: 28px;
            font-weight: 800;
            color: var(--abu-gelap);
            line-height: 1;
            font-family: 'JetBrains Mono', monospace;
        }

        .stat-card .label {
            font-size: 13px;
            color: var(--abu-sedang);
            margin-top: 6px;
        }

        /* ===== TABLE ===== */
        .table-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .table-card .card-header {
            padding: 18px 24px;
            border-bottom: 1px solid #e2e8f0;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .table-card .card-header h5 {
            font-size: 15px;
            font-weight: 700;
            margin: 0;
        }

        .table thead th {
            background: var(--abu-muda);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--abu-sedang);
            border: none;
            padding: 12px 16px;
        }

        .table tbody td {
            padding: 12px 16px;
            font-size: 13.5px;
            border-color: #f1f5f9;
            vertical-align: middle;
        }

        .table tbody tr:hover { background: #fafbfc; }

        /* ===== BADGES ===== */
        .badge-masuk  { background: #e8f5ee; color: #1a7a4f; font-weight: 600; }
        .badge-keluar { background: #fef2f2; color: #c53030; font-weight: 600; }

        /* ===== FORM CONTROLS ===== */
        .form-control, .form-select {
            border-color: #e2e8f0;
            border-radius: 10px;
            font-size: 13.5px;
            padding: 9px 14px;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--hijau-aksen);
            box-shadow: 0 0 0 3px rgba(76,175,128,.15);
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--abu-gelap);
            margin-bottom: 6px;
        }

        /* ===== BUTTONS ===== */
        .btn-hijau {
            background: var(--hijau-muda);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 13.5px;
            padding: 9px 20px;
            transition: all .2s;
        }

        .btn-hijau:hover { background: var(--hijau-tua); color: #fff; }

        .btn-emas {
            background: var(--emas);
            color: var(--hijau-tua);
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13.5px;
            padding: 9px 20px;
            transition: all .2s;
        }

        .btn-emas:hover { background: #b8911f; color: var(--hijau-tua); }

        /* ===== ALERTS ===== */
        .alert-success-custom {
            background: var(--hijau-light);
            border: 1px solid #9fd4b8;
            color: var(--hijau-tua);
            border-radius: 12px;
            font-size: 13.5px;
        }

        .alert-danger-custom {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            border-radius: 12px;
            font-size: 13.5px;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .page-header h2 {
            font-size: 22px;
            font-weight: 800;
            margin: 0;
            color: var(--abu-gelap);
        }

        .page-header p {
            font-size: 13px;
            color: var(--abu-sedang);
            margin: 2px 0 0;
        }

        /* ===== KODE STYLE ===== */
        .kode-badge {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            background: var(--abu-muda);
            color: var(--abu-sedang);
            padding: 3px 8px;
            border-radius: 6px;
        }

        .no-transaksi {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            font-weight: 500;
        }

        /* ===== MOBILE ===== */
        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: var(--abu-gelap);
        }

        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main-content { margin-left: 0; }
            .sidebar-toggle { display: block; }
            .content-area { padding: 16px; }
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- SIDEBAR -->
<nav id="sidebar">
    <div class="sidebar-brand">
        <div class="logo-wrap">
            <div class="logo-icon">🌾</div>
            <div>
                <h1>SIMBA</h1>
                <p>Sistem Informasi Manajemen Barang<br>Dinas Ketahanan Pangan & Peternakan</p>
            </div>
        </div>
    </div>

    <div class="sidebar-nav">
        <div class="nav-label">Menu Utama</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>
        <a href="{{ route('barang.index') }}" class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam-fill"></i> Data Barang
        </a>

        <div class="nav-label">Transaksi</div>
        <a href="{{ route('transaksi-masuk.index') }}" class="nav-link {{ request()->routeIs('transaksi-masuk.*') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-in-down"></i> Barang Masuk
        </a>
        <a href="{{ route('transaksi-keluar.index') }}" class="nav-link {{ request()->routeIs('transaksi-keluar.*') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-up"></i> Barang Keluar
        </a>

        <div class="nav-label">Laporan</div>
        <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text-fill"></i> Cetak Laporan
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div>
                <div class="name">{{ auth()->user()->name }}</div>
                <div class="role">Administrator</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-power"></i> Keluar
            </button>
        </form>
    </div>
</nav>

<!-- MAIN CONTENT -->
<div id="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
        </div>
        <div class="topbar-right">
            <span class="topbar-date">
                <i class="bi bi-calendar3 me-1"></i>
                {{ now()->translatedFormat('d F Y') }}
            </span>
        </div>
    </div>

    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success-custom alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger-custom alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
}
</script>
@stack('scripts')
</body>
</html>
