@php
    $activeTab = request('tab', 'projects');

    $resolveAdminMedia = function (?string $path, string $fallback = ''): string {
        if (empty($path)) {
            return $fallback;
        }
        if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }
        return asset(ltrim($path, '/'));
    };

    $totalItemsAll = (int) $totalProjects + (int) $totalExperiences + (int) $totalSkills;
    $adminUser = auth()->user();
    $adminAvatar = $resolveAdminMedia($profile->avatar_path ?? null, asset('images/rased2.jpg'));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Portfolio CMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
    <style>
        :root {
            --bg-canvas: #0a0e27;
            --bg-surface: #0f172a;
            --bg-surface-2: rgba(2, 6, 23, 0.78);
            --bg-card: rgba(15, 23, 42, 0.92);
            --border-subtle: rgba(148, 163, 184, 0.18);
            --border-accent: rgba(147, 51, 234, 0.35);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --purple: #9333ea;
            --purple-soft: #c084fc;
            --cyan: #06b6d4;
            --gradient-brand: linear-gradient(90deg, #9333ea, #7c3aed, #06b6d4);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: system-ui, -apple-system, sans-serif; }
        body {
            min-height: 100vh;
            background: radial-gradient(circle at 12% 8%, rgba(147, 51, 234, 0.14), transparent 36%),
                        radial-gradient(circle at 88% 12%, rgba(6, 182, 212, 0.11), transparent 34%),
                        var(--bg-canvas);
            color: var(--text-main);
            padding-bottom: 48px;
        }

        /* TOPBAR */
        .topbar {
            background: rgba(15, 23, 42, 0.92);
            border-bottom: 1px solid var(--border-accent);
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            position: sticky;
            top: 0;
            z-index: 30;
            backdrop-filter: blur(12px);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 17px;
        }
        .brand-badge {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: var(--gradient-brand);
            display: grid;
            place-items: center;
            font-size: 13px;
            font-weight: 800;
            color: #fff;
        }
        .brand span { color: var(--purple-soft); }

        .nav-pills {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
            background: rgba(2, 6, 23, 0.65);
            padding: 5px;
            border-radius: 999px;
            border: 1px solid var(--border-subtle);
        }
        .tab-btn {
            padding: 7px 15px;
            border-radius: 999px;
            background: transparent;
            border: none;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.18s ease;
        }
        .tab-btn:hover { color: var(--text-main); }
        .tab-btn.active {
            background: var(--gradient-brand);
            color: #fff;
            box-shadow: 0 4px 16px rgba(147, 51, 234, 0.35);
        }

        /* POJOK KANAN TOPBAR ALA REFERENSI */
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .action-pill-group {
            display: flex;
            align-items: center;
            gap: 4px;
            background: rgba(2, 6, 23, 0.72);
            border: 1px solid var(--border-subtle);
            padding: 5px 8px;
            border-radius: 999px;
        }
        .top-icon-btn {
            position: relative;
            width: 34px;
            height: 34px;
            border-radius: 999px;
            border: none;
            background: transparent;
            color: var(--text-main);
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .top-icon-btn:hover {
            background: rgba(147, 51, 234, 0.2);
            color: var(--purple-soft);
        }
        .notif-dot {
            position: absolute;
            top: 7px;
            right: 8px;
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #f97316;
            box-shadow: 0 0 0 2px #0f172a;
        }

        .user-pill-wrap { position: relative; }
        .user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(2, 6, 23, 0.72);
            border: 1px solid var(--border-accent);
            padding: 5px 12px 5px 6px;
            border-radius: 999px;
            cursor: pointer;
            color: var(--text-main);
            text-align: left;
            transition: border-color 0.15s ease, background 0.15s ease;
        }
        .user-pill:hover {
            border-color: var(--purple-soft);
            background: rgba(147, 51, 234, 0.12);
        }
        .user-pill-avatar {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            object-fit: cover;
            border: 1px solid rgba(192, 132, 252, 0.5);
        }
        .user-pill-meta { line-height: 1.15; }
        .user-pill-name { font-size: 12.5px; font-weight: 700; color: var(--text-main); }
        .user-pill-email {
            font-size: 11px;
            color: var(--text-muted);
            max-width: 145px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .user-pill-caret { color: var(--text-muted); font-size: 11px; margin-left: 2px; }

        .user-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            min-width: 195px;
            background: var(--bg-surface);
            border: 1px solid var(--border-accent);
            border-radius: 12px;
            padding: 6px;
            box-shadow: 0 14px 32px rgba(2, 6, 23, 0.75);
            z-index: 60;
        }
        .user-dropdown.open { display: block; }
        .user-dropdown button,
        .user-dropdown a {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            border-radius: 8px;
            border: none;
            background: transparent;
            color: var(--text-main);
            font-size: 12.5px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            text-align: left;
        }
        .user-dropdown button:hover,
        .user-dropdown a:hover { background: rgba(147, 51, 234, 0.18); }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 10px;
            border: 1px solid transparent;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            color: #fff;
            background: rgba(148, 163, 184, 0.16);
            transition: filter 0.15s ease;
        }
        .btn:hover { filter: brightness(1.1); }
        .btn-primary { background: var(--gradient-brand); }
        .btn-secondary {
            background: rgba(147, 51, 234, 0.18);
            border-color: rgba(147, 51, 234, 0.42);
            color: #e9d5ff;
        }
        .btn-danger {
            background: rgba(239, 68, 68, 0.18);
            border-color: rgba(239, 68, 68, 0.42);
            color: #fca5a5;
        }
        .btn-sm { padding: 6px 10px; font-size: 12px; border-radius: 8px; }

        /* SHELL DENGAN LEFT RAIL SELALU TERLIHAT SAAT SCROLL */
        .app-shell {
            max-width: 1320px;
            margin: 20px auto 0;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 60px 1fr;
            gap: 18px;
            align-items: start;
        }
        @media (max-width: 820px) {
            .app-shell { grid-template-columns: 1fr; }
            .left-rail {
                position: sticky !important;
                top: 68px !important;
                height: auto !important;
                flex-direction: row !important;
                justify-content: space-between !important;
                flex-wrap: wrap;
                z-index: 25;
            }
            .rail-nav-group, .rail-bottom-group { flex-direction: row !important; }
            .rail-bottom-group { padding: 4px 8px !important; }
        }

        .left-rail {
            background: var(--bg-card);
            border: 1px solid var(--border-accent);
            border-radius: 20px;
            padding: 12px 8px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            position: sticky;
            top: 74px;
            height: calc(100vh - 90px);
            z-index: 20;
            backdrop-filter: blur(12px);
        }
        .rail-nav-group {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            overflow-y: auto;
            scrollbar-width: none;
        }
        .rail-nav-group::-webkit-scrollbar { display: none; }

        .rail-btn {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 12px;
            border: 1px solid transparent;
            background: transparent;
            color: var(--text-muted);
            font-size: 15px;
            cursor: pointer;
            display: grid;
            place-items: center;
            transition: all 0.15s ease;
        }
        .rail-btn:hover { background: rgba(147, 51, 234, 0.16); color: #fff; }
        .rail-btn.active {
            background: rgba(147, 51, 234, 0.25);
            border-color: rgba(192, 132, 252, 0.5);
            color: var(--purple-soft);
        }
        .rail-divider {
            width: 24px;
            height: 1px;
            flex-shrink: 0;
            background: var(--border-subtle);
            margin: 2px 0;
        }

        /* KAPSUL TOMBOL POJOK BAWAH KIRI SELALU TERLIHAT */
        .rail-bottom-group {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
            background: rgba(2, 6, 23, 0.85);
            border: 1px solid var(--border-accent);
            border-radius: 999px;
            padding: 7px 5px;
            box-shadow: 0 8px 20px rgba(2, 6, 23, 0.55);
        }
        .rail-action-btn {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            border: 1px solid transparent;
            background: transparent;
            color: var(--text-muted);
            display: grid;
            place-items: center;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .rail-action-btn.portfolio-link:hover {
            background: rgba(6, 182, 212, 0.18);
            border-color: rgba(6, 182, 212, 0.45);
            color: #67e8f9;
        }
        .rail-action-btn.logout-btn:hover {
            background: rgba(239, 68, 68, 0.2);
            border-color: rgba(239, 68, 68, 0.45);
            color: #fca5a5;
        }

        .main-content { min-width: 0; }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }
        .page-header h1 { font-size: 24px; font-weight: 800; letter-spacing: -0.3px; }
        .page-header p { color: var(--text-muted); font-size: 13px; margin-top: 3px; }

        /* STATS ROW */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }
        .stat-box {
            background: var(--bg-card);
            border: 1px solid var(--border-accent);
            border-radius: 16px;
            padding: 16px 18px;
            position: relative;
            overflow: hidden;
        }
        .stat-box::after {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: var(--gradient-brand);
            opacity: 0.85;
        }
        .stat-top { display: flex; justify-content: space-between; align-items: center; }
        .stat-box .num { font-size: 26px; font-weight: 800; color: var(--purple-soft); }
        .stat-chip {
            font-size: 11px;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 999px;
            background: rgba(6, 182, 212, 0.14);
            color: #67e8f9;
        }
        .stat-box .label { font-size: 13px; color: var(--text-muted); margin-top: 6px; }

        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 13.5px;
        }
        .alert-success {
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(16, 185, 129, 0.4);
            color: #6ee7b7;
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.14);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #fca5a5;
        }

        .tab-panel { display: none; }
        .tab-panel.active { display: block; }

        .grid-workspace {
            display: grid;
            grid-template-columns: 380px 1fr;
            gap: 18px;
            align-items: start;
        }
        @media (max-width: 1024px) {
            .grid-workspace { grid-template-columns: 1fr; }
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-accent);
            border-radius: 16px;
            padding: 20px;
        }
        .card h2, .card h3 { font-size: 16px; margin-bottom: 14px; color: var(--text-main); }

        .card-head-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }
        .card-head-flex h2 { margin-bottom: 0; }

        .toolbar-filters {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }
        .toolbar-filters input,
        .toolbar-filters select {
            width: auto;
            min-width: 150px;
            padding: 7px 11px;
            font-size: 12.5px;
            border-radius: 10px;
        }

        .meter-box {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid var(--border-subtle);
        }
        .meter-label {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 6px;
        }
        .meter-track {
            height: 8px;
            border-radius: 999px;
            background: rgba(148, 163, 184, 0.16);
            overflow: hidden;
        }
        .meter-fill {
            height: 100%;
            border-radius: 999px;
            background: var(--gradient-brand);
        }

        .form-group { margin-bottom: 13px; }
        label { display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 5px; }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 9px 12px;
            border-radius: 10px;
            border: 1px solid var(--border-subtle);
            background: var(--bg-surface-2);
            color: var(--text-main);
            font-size: 13px;
        }
        textarea { resize: vertical; min-height: 76px; }
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: var(--purple);
        }

        .crop-preview-container {
            margin-top: 8px;
            display: none;
            border-radius: 10px;
            overflow: hidden;
            border: 1px dashed rgba(192, 132, 252, 0.55);
            background: rgba(2, 6, 23, 0.65);
            padding: 8px;
        }
        .crop-preview-container img {
            width: 100%;
            max-height: 180px;
            object-fit: contain;
            display: block;
            border-radius: 7px;
        }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td {
            padding: 11px 10px;
            text-align: left;
            border-bottom: 1px solid rgba(148, 163, 184, 0.13);
            vertical-align: middle;
        }
        th {
            color: var(--text-muted);
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .thumb {
            width: 68px;
            height: 46px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--border-subtle);
        }
        .avatar-preview {
            width: 74px;
            height: 74px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid rgba(147, 51, 234, 0.45);
            margin-bottom: 10px;
        }
        .tag-chip {
            display: inline-block;
            background: rgba(147, 51, 234, 0.2);
            color: #e9d5ff;
            border-radius: 6px;
            padding: 2px 8px;
            font-size: 11px;
            margin: 3px 3px 0 0;
        }
        .actions-cell { display: flex; gap: 6px; flex-wrap: wrap; }

        /* MODALS */
        .modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(2, 6, 23, 0.85);
            z-index: 100;
            align-items: center;
            justify-content: center;
            padding: 18px;
        }
        .modal-backdrop.open { display: flex; }
        .modal-box {
            width: 100%;
            max-width: 540px;
            max-height: 90vh;
            overflow-y: auto;
            background: var(--bg-surface);
            border: 1px solid rgba(147, 51, 234, 0.45);
            border-radius: 16px;
            padding: 22px;
        }
        .modal-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }
        .close-btn {
            background: transparent;
            border: none;
            color: var(--text-muted);
            font-size: 22px;
            cursor: pointer;
        }

        .modal-cropper-box { max-width: 780px !important; }
        .cropper-wrapper {
            max-height: 420px;
            background: #020617;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 14px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .cropper-wrapper img { max-width: 100%; display: block; }
        .cropper-controls {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
            background: rgba(2, 6, 23, 0.65);
            padding: 10px;
            border-radius: 10px;
            border: 1px solid var(--border-subtle);
        }
        .cropper-btn-group { display: flex; gap: 6px; flex-wrap: wrap; }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="brand">
            <div class="brand-badge">&lt;/&gt;</div>
            <div>Rasyid <span>Admin</span></div>
        </div>

        <nav class="nav-pills" aria-label="Navigasi Dashboard">
            <button type="button" class="tab-btn {{ $activeTab === 'projects' ? 'active' : '' }}" data-tab="projects">Projects</button>
            <button type="button" class="tab-btn {{ $activeTab === 'experiences' ? 'active' : '' }}" data-tab="experiences">Experiences</button>
            <button type="button" class="tab-btn {{ $activeTab === 'skills' ? 'active' : '' }}" data-tab="skills">Skills</button>
            <button type="button" class="tab-btn {{ $activeTab === 'profile' ? 'active' : '' }}" data-tab="profile">Profile &amp; About</button>
            <button type="button" class="tab-btn {{ $activeTab === 'account' ? 'active' : '' }}" data-tab="account">Akun Admin</button>
        </nav>

        <!-- POJOK KANAN TOPBAR ALA REFERENSI -->
        <div class="topbar-right">
            <div class="action-pill-group">
                <button type="button" class="top-icon-btn" title="Cari Data" onclick="focusActiveSearch()">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
                <button type="button" class="top-icon-btn" title="Ringkasan Konten" onclick="toggleInfoModal()">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <span class="notif-dot"></span>
                </button>
                <button type="button" class="top-icon-btn" title="Panduan Crop &amp; CMS" onclick="toggleInfoModal()">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                </button>
            </div>

            <div class="user-pill-wrap">
                <button type="button" class="user-pill" onclick="toggleUserDropdown(event)">
                    <img src="{{ $adminAvatar }}" alt="{{ $adminUser->name ?? 'Admin' }}" class="user-pill-avatar">
                    <div class="user-pill-meta">
                        <div class="user-pill-name">{{ $adminUser->name ?? ($profile->name ?? 'Admin') }}</div>
                        <div class="user-pill-email">{{ $adminUser->email ?? ($profile->email ?? 'admin@portfolio.local') }}</div>
                    </div>
                    <span class="user-pill-caret">⌄</span>
                </button>

                <div id="userDropdown" class="user-dropdown">
                    <button type="button" onclick="switchTab('profile'); closeUserDropdown();">👤 Edit Profile &amp; About</button>
                    <button type="button" onclick="switchTab('account'); closeUserDropdown();">🔐 Pengaturan Akun</button>
                    <a href="{{ route('portfolio.index') }}" target="_blank">↗ Buka Halaman Utama</a>
                </div>
            </div>
        </div>
    </header>

    <div class="app-shell">
        <aside class="left-rail" aria-label="Navigasi Samping">
            <div class="rail-nav-group">
                <button type="button" class="rail-btn {{ $activeTab === 'projects' ? 'active' : '' }}" data-tab="projects" title="Projects">🗂️</button>
                <button type="button" class="rail-btn {{ $activeTab === 'experiences' ? 'active' : '' }}" data-tab="experiences" title="Experiences">🏆</button>
                <button type="button" class="rail-btn {{ $activeTab === 'skills' ? 'active' : '' }}" data-tab="skills" title="Skills">⚡</button>
                <div class="rail-divider"></div>
                <button type="button" class="rail-btn {{ $activeTab === 'profile' ? 'active' : '' }}" data-tab="profile" title="Profile & About">👤</button>
                <button type="button" class="rail-btn {{ $activeTab === 'account' ? 'active' : '' }}" data-tab="account" title="Akun Admin">🔐</button>
            </div>

            <!-- POJOK BAWAH KIRI: KEMBALI KE TAMPILAN UTAMA & LOGOUT -->
            <div class="rail-bottom-group">
                <a href="{{ route('portfolio.index') }}" target="_blank" class="rail-action-btn portfolio-link" title="Kembali ke Tampilan Utama">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                </a>

                <form method="POST" action="{{ route('admin.logout') }}" style="display:flex;">
                    @csrf
                    <button type="submit" class="rail-action-btn logout-btn" title="Logout">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                    </button>
                </form>
            </div>
        </aside>

        <main class="main-content">
            <div class="page-header">
                <div>
                    <h1>Selamat datang, {{ $adminUser->name ?? 'Rasyid' }}</h1>
                    <p>Kelola konten portofolio, atur framing gambar dengan cropper, dan pantau ringkasan data.</p>
                </div>
                <button type="button" class="btn btn-secondary" onclick="switchTab('projects')">+ Kelola Projects</button>
            </div>

            <div class="stats-row">
                <div class="stat-box">
                    <div class="stat-top">
                        <div class="num">{{ $totalProjects }}</div>
                        <span class="stat-chip">Showcase</span>
                    </div>
                    <div class="label">Total Projects</div>
                </div>
                <div class="stat-box">
                    <div class="stat-top">
                        <div class="num">{{ $totalExperiences }}</div>
                        <span class="stat-chip">Track Record</span>
                    </div>
                    <div class="label">Total Experiences</div>
                </div>
                <div class="stat-box">
                    <div class="stat-top">
                        <div class="num">{{ $totalSkills }}</div>
                        <span class="stat-chip">Capabilities</span>
                    </div>
                    <div class="label">Total Skills</div>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Terjadi kesalahan:</strong>
                    <ul style="margin-left: 18px; margin-top: 4px;">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- TAB 1: PROJECTS -->
            <section id="tab-projects" class="tab-panel {{ $activeTab === 'projects' ? 'active' : '' }}">
                <div class="grid-workspace">
                    <div class="card">
                        <h2>Tambah Project Baru</h2>
                        <form id="formAddProject" method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label>Judul Project *</label>
                                <input type="text" name="title" required placeholder="Contoh: SmartPrint Media">
                            </div>
                            <div class="form-group">
                                <label>Deskripsi *</label>
                                <textarea name="description" required placeholder="Deskripsi singkat proyek..."></textarea>
                            </div>
                            <div class="form-group">
                                <label>Link Project / Figma / URL</label>
                                <input type="text" name="project_url" placeholder="https://...">
                            </div>
                            <div class="form-group">
                                <label>Tags (pisahkan dengan koma)</label>
                                <input type="text" name="tags_input" placeholder="Figma, UI/UX Design, Responsive">
                            </div>
                            <div class="form-group">
                                <label>Urutan Tampil</label>
                                <input type="number" name="sort_order" min="0" placeholder="Otomatis di akhir">
                            </div>
                            <div class="form-group">
                                <label>Upload Foto Project (Bisa Di-crop)</label>
                                <input type="file" id="inputAddProjectImg" name="image" accept="image/*" class="crop-trigger" data-preview="#addProjectPreview" data-hidden="#addProjectCroppedData">
                                <input type="hidden" id="addProjectCroppedData" name="cropped_image_base64">
                                <div id="addProjectPreview" class="crop-preview-container">
                                    <p style="font-size:11px;color:#c084fc;margin-bottom:4px;">Hasil Potongan (Pratinjau):</p>
                                    <img src="" alt="Preview">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width: 100%;">+ Simpan Project</button>
                        </form>

                        <div class="meter-box">
                            <div class="meter-label">
                                <span>Total Konten Portofolio</span>
                                <span>{{ $totalItemsAll }} item</span>
                            </div>
                            <div class="meter-track">
                                <div class="meter-fill" style="width: {{ min(100, max(15, $totalItemsAll * 5)) }}%;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-head-flex">
                            <h2>Daftar Projects ({{ $projects->count() }})</h2>
                            <div class="toolbar-filters">
                                <input type="text" id="searchProjectInput" placeholder="Cari judul atau tag..." oninput="filterProjectsTable()">
                            </div>
                        </div>
                        <div class="table-wrap">
                            <table id="projectsTable">
                                <thead>
                                    <tr>
                                        <th>Foto</th>
                                        <th>Judul &amp; Tags</th>
                                        <th>Urutan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($projects as $project)
                                        <tr data-search="{{ strtolower($project->title . ' ' . implode(' ', $project->tags ?? [])) }}">
                                            <td>
                                                <img src="{{ $resolveAdminMedia($project->image_path, asset('images/project-1.jpg')) }}" alt="{{ $project->title }}" class="thumb">
                                            </td>
                                            <td>
                                                <strong>{{ $project->title }}</strong>
                                                <div style="color:#94a3b8;font-size:12px;margin-top:2px;">{{ \Illuminate\Support\Str::limit($project->description, 85) }}</div>
                                                <div>
                                                    @foreach (($project->tags ?? []) as $t)
                                                        <span class="tag-chip">{{ $t }}</span>
                                                    @endforeach
                                                </div>
                                            </td>
                                            <td>{{ $project->sort_order }}</td>
                                            <td>
                                                <div class="actions-cell">
                                                    <button type="button" class="btn btn-secondary btn-sm" onclick='openEditProject(@json($project))'>Edit</button>
                                                    <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Hapus project ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4">Belum ada data project.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- TAB 2: EXPERIENCES -->
            <section id="tab-experiences" class="tab-panel {{ $activeTab === 'experiences' ? 'active' : '' }}">
                <div class="grid-workspace">
                    <div class="card">
                        <h2>Tambah Experience Baru</h2>
                        <form id="formAddExperience" method="POST" action="{{ route('admin.experiences.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label>Judul Pengalaman / Prestasi *</label>
                                <input type="text" name="title" required>
                            </div>
                            <div class="form-group">
                                <label>Kategori *</label>
                                <input type="text" name="category" required placeholder="Achievement, Event, Work, Position...">
                            </div>
                            <div class="form-group">
                                <label>Tahun *</label>
                                <input type="text" name="year" required placeholder="2026">
                            </div>
                            <div class="form-group">
                                <label>Organisasi / Instansi *</label>
                                <input type="text" name="organization" required>
                            </div>
                            <div class="form-group">
                                <label>Deskripsi *</label>
                                <textarea name="description" required></textarea>
                            </div>
                            <div class="form-group">
                                <label>Icon Emoji</label>
                                <input type="text" name="icon" value="🏆">
                            </div>
                            <div class="form-group">
                                <label>Gradient Badge CSS</label>
                                <input type="text" name="gradient" value="linear-gradient(135deg, #9333ea, #7c3aed)">
                            </div>
                            <div class="form-group">
                                <label>Urutan Tampil</label>
                                <input type="number" name="sort_order" min="0" placeholder="Otomatis di akhir">
                            </div>
                            <div class="form-group">
                                <label>Upload Foto Experience (Bisa Di-crop)</label>
                                <input type="file" id="inputAddExpImg" name="image" accept="image/*" class="crop-trigger" data-preview="#addExpPreview" data-hidden="#addExpCroppedData">
                                <input type="hidden" id="addExpCroppedData" name="cropped_image_base64">
                                <div id="addExpPreview" class="crop-preview-container">
                                    <p style="font-size:11px;color:#c084fc;margin-bottom:4px;">Hasil Potongan (Pratinjau):</p>
                                    <img src="" alt="Preview">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width: 100%;">+ Simpan Experience</button>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-head-flex">
                            <h2>Daftar Experiences ({{ $experiences->count() }})</h2>
                            <div class="toolbar-filters">
                                <input type="text" id="searchExpInput" placeholder="Cari judul atau instansi..." oninput="filterExperiencesTable()">
                                <select id="filterExpCategory" onchange="filterExperiencesTable()">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($experiences->pluck('category')->filter()->unique() as $cat)
                                        <option value="{{ strtolower($cat) }}">{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="table-wrap">
                            <table id="experiencesTable">
                                <thead>
                                    <tr>
                                        <th>Foto</th>
                                        <th>Judul &amp; Instansi</th>
                                        <th>Tahun</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($experiences as $exp)
                                        <tr data-search="{{ strtolower($exp->title . ' ' . $exp->organization . ' ' . $exp->category) }}" data-category="{{ strtolower($exp->category) }}">
                                            <td>
                                                <img src="{{ $resolveAdminMedia($exp->image_path, 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&h=400&fit=crop') }}" alt="{{ $exp->title }}" class="thumb">
                                            </td>
                                            <td>
                                                <strong>{{ $exp->icon }} {{ $exp->title }}</strong>
                                                <div style="color:#94a3b8;font-size:12px;">{{ $exp->category }} • {{ $exp->organization }}</div>
                                            </td>
                                            <td>{{ $exp->year }}</td>
                                            <td>
                                                <div class="actions-cell">
                                                    <button type="button" class="btn btn-secondary btn-sm" onclick='openEditExperience(@json($exp))'>Edit</button>
                                                    <form method="POST" action="{{ route('admin.experiences.destroy', $exp) }}" onsubmit="return confirm('Hapus experience ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4">Belum ada data experience.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- TAB 3: SKILLS -->
            <section id="tab-skills" class="tab-panel {{ $activeTab === 'skills' ? 'active' : '' }}">
                <div class="grid-workspace">
                    <div class="card">
                        <h2>Tambah Skill Baru</h2>
                        <form method="POST" action="{{ route('admin.skills.store') }}">
                            @csrf
                            <div class="form-group">
                                <label>Kategori *</label>
                                <input type="text" name="category" list="skillCategoriesList" required placeholder="Design Tools / Frontend & Web / UI/UX Design">
                                <datalist id="skillCategoriesList">
                                    <option value="Design Tools">
                                    <option value="Frontend & Web">
                                    <option value="UI/UX Design">
                                    <option value="Workflow & Tools">
                                </datalist>
                            </div>
                            <div class="form-group">
                                <label>Nama Skill *</label>
                                <input type="text" name="name" required placeholder="Contoh: Figma Slides">
                            </div>
                            <div class="form-group">
                                <label>Level Kemampuan (1 - 100) *</label>
                                <input type="number" name="level" min="1" max="100" value="75" required>
                            </div>
                            <div class="form-group">
                                <label>Urutan Tampil</label>
                                <input type="number" name="sort_order" min="0" placeholder="Otomatis di akhir">
                            </div>
                            <button type="submit" class="btn btn-primary" style="width: 100%;">+ Simpan Skill</button>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-head-flex">
                            <h2>Daftar Skills ({{ $skills->count() }})</h2>
                            <div class="toolbar-filters">
                                <input type="text" id="searchSkillInput" placeholder="Cari skill..." oninput="filterSkillsTable()">
                            </div>
                        </div>
                        <div class="table-wrap">
                            <table id="skillsTable">
                                <thead>
                                    <tr>
                                        <th>Skill</th>
                                        <th>Kategori</th>
                                        <th>Level</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($skills as $skill)
                                        <tr data-search="{{ strtolower($skill->name . ' ' . $skill->category) }}">
                                            <td><strong>{{ $skill->name }}</strong></td>
                                            <td>{{ $skill->category }}</td>
                                            <td>{{ $skill->level }}%</td>
                                            <td>
                                                <div class="actions-cell">
                                                    <button type="button" class="btn btn-secondary btn-sm" onclick='openEditSkill(@json($skill))'>Edit</button>
                                                    <form method="POST" action="{{ route('admin.skills.destroy', $skill) }}" onsubmit="return confirm('Hapus skill ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4">Belum ada data skill.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- TAB 4: PROFILE & ABOUT -->
            <section id="tab-profile" class="tab-panel {{ $activeTab === 'profile' ? 'active' : '' }}">
                <div class="card">
                    <h2>Edit Profile, Hero, About &amp; Kontak</h2>
                    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>Foto Profil Saat Ini</label><br>
                            <img src="{{ $adminAvatar }}" alt="Avatar" class="avatar-preview">
                            <input type="file" name="avatar" accept="image/*">
                        </div>

                        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;">
                            <div class="form-group">
                                <label>Nama Lengkap *</label>
                                <input type="text" name="name" value="{{ old('name', $profile->name ?? '') }}" required>
                            </div>
                            <div class="form-group">
                                <label>Nama Singkat (Navbar &amp; Code Box)</label>
                                <input type="text" name="short_name" value="{{ old('short_name', $profile->short_name ?? '') }}">
                            </div>
                            <div class="form-group">
                                <label>Role / Headline *</label>
                                <input type="text" name="role_headline" value="{{ old('role_headline', $profile->role_headline ?? '') }}" required>
                            </div>
                            <div class="form-group">
                                <label>Lokasi</label>
                                <input type="text" name="location" value="{{ old('location', $profile->location ?? '') }}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi Hero *</label>
                            <textarea name="hero_description" required>{{ old('hero_description', $profile->hero_description ?? '') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>About Paragraf 1 *</label>
                            <textarea name="about_paragraph_1" required>{{ old('about_paragraph_1', $profile->about_paragraph_1 ?? '') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>About Paragraf 2 *</label>
                            <textarea name="about_paragraph_2" required>{{ old('about_paragraph_2', $profile->about_paragraph_2 ?? '') }}</textarea>
                        </div>

                        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" value="{{ old('email', $profile->email ?? '') }}">
                            </div>
                            <div class="form-group">
                                <label>Nomor WhatsApp (Teks)</label>
                                <input type="text" name="whatsapp" value="{{ old('whatsapp', $profile->whatsapp ?? '') }}">
                            </div>
                            <div class="form-group">
                                <label>Link WhatsApp (https://wa.me/...)</label>
                                <input type="text" name="whatsapp_url" value="{{ old('whatsapp_url', $profile->whatsapp_url ?? '') }}">
                            </div>
                            <div class="form-group">
                                <label>Link CV</label>
                                <input type="text" name="cv_url" value="{{ old('cv_url', $profile->cv_url ?? '') }}">
                            </div>
                            <div class="form-group">
                                <label>GitHub URL</label>
                                <input type="text" name="github_url" value="{{ old('github_url', $profile->github_url ?? '') }}">
                            </div>
                            <div class="form-group">
                                <label>Instagram URL</label>
                                <input type="text" name="instagram_url" value="{{ old('instagram_url', $profile->instagram_url ?? '') }}">
                            </div>
                            <div class="form-group">
                                <label>LinkedIn URL</label>
                                <input type="text" name="linkedin_url" value="{{ old('linkedin_url', $profile->linkedin_url ?? '') }}">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Perubahan Profil</button>
                    </form>
                </div>
            </section>

            <!-- TAB 5: AKUN ADMIN -->
            <section id="tab-account" class="tab-panel {{ $activeTab === 'account' ? 'active' : '' }}">
                <div class="grid-workspace">
                    <div class="card">
                        <h2>Ganti Email &amp; Password Akun</h2>
                        <form method="POST" action="{{ route('admin.account.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label>Nama Akun *</label>
                                <input type="text" name="name" value="{{ old('name', $adminUser->name ?? '') }}" required>
                            </div>

                            <div class="form-group">
                                <label>Email Akun *</label>
                                <input type="email" name="email" value="{{ old('email', $adminUser->email ?? '') }}" required>
                            </div>

                            <div class="form-group">
                                <label>Password Baru (kosongkan jika tidak ganti)</label>
                                <input type="password" name="password" placeholder="Minimal 6 karakter">
                            </div>

                            <div class="form-group">
                                <label>Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" placeholder="Ulangi password baru">
                            </div>

                            <div class="form-group">
                                <label>Password Saat Ini (Wajib diisi untuk konfirmasi) *</label>
                                <input type="password" name="current_password" required>
                            </div>

                            <button type="submit" class="btn btn-primary" style="width: 100%;">Simpan Perubahan Akun</button>
                        </form>
                    </div>

                    <div class="card">
                        <h2>Daftar Akun Terdaftar ({{ $admins->count() }})</h2>
                        <p style="color:#94a3b8;font-size:13px;margin-bottom:14px;">
                            Hapus akun email/password lama yang sudah tidak dipakai (kecuali akun yang sedang aktif login saat ini).
                        </p>
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($admins as $adm)
                                        <tr>
                                            <td>
                                                <strong>{{ $adm->name }}</strong>
                                                @if (auth()->id() === $adm->id)
                                                    <span class="tag-chip">Aktif</span>
                                                @endif
                                            </td>
                                            <td>{{ $adm->email }}</td>
                                            <td>
                                                @if (auth()->id() !== $adm->id && $admins->count() > 1)
                                                    <form method="POST" action="{{ route('admin.account.destroy', $adm) }}" onsubmit="return confirm('Hapus akun {{ $adm->email }}?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                    </form>
                                                @else
                                                    <span style="color:#64748b;font-size:12px;">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- MODAL INFO RINGKAS DARI IKON TOPBAR KANAN -->
    <div id="modalInfo" class="modal-backdrop">
        <div class="modal-box">
            <div class="modal-head">
                <h3>Ringkasan &amp; Panduan Cepat</h3>
                <button type="button" class="close-btn" onclick="closeModals()">&times;</button>
            </div>
            <p style="font-size:13px;color:#cbd5e1;line-height:1.6;margin-bottom:12px;">
                Saat ini tersimpan <strong>{{ $totalProjects }}</strong> project, <strong>{{ $totalExperiences }}</strong> experience, dan <strong>{{ $totalSkills }}</strong> skill.
            </p>
            <p style="font-size:12.5px;color:#94a3b8;line-height:1.6;">
                Gunakan tombol <strong>Kembali ke Tampilan Utama</strong> atau <strong>Logout</strong> di pojok kiri bawah rail untuk membuka halaman portofolio publik atau keluar dari sesi admin.
            </p>
        </div>
    </div>

    <!-- MODAL EDIT PROJECT -->
    <div id="modalProject" class="modal-backdrop">
        <div class="modal-box">
            <div class="modal-head">
                <h3>Edit Project</h3>
                <button type="button" class="close-btn" onclick="closeModals()">&times;</button>
            </div>
            <form id="formEditProject" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Judul Project *</label>
                    <input type="text" id="editProjectTitle" name="title" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi *</label>
                    <textarea id="editProjectDesc" name="description" required></textarea>
                </div>
                <div class="form-group">
                    <label>Link Project</label>
                    <input type="text" id="editProjectUrl" name="project_url">
                </div>
                <div class="form-group">
                    <label>Tags (pisahkan dengan koma)</label>
                    <input type="text" id="editProjectTags" name="tags_input">
                </div>
                <div class="form-group">
                    <label>Urutan Tampil</label>
                    <input type="number" id="editProjectOrder" name="sort_order" min="0">
                </div>
                <div class="form-group">
                    <label>Ganti Foto Project (Bisa Di-crop)</label>
                    <input type="file" id="inputEditProjectImg" name="image" accept="image/*" class="crop-trigger" data-preview="#editProjectPreview" data-hidden="#editProjectCroppedData">
                    <input type="hidden" id="editProjectCroppedData" name="cropped_image_base64">
                    <div id="editProjectPreview" class="crop-preview-container">
                        <p style="font-size:11px;color:#c084fc;margin-bottom:4px;">Hasil Potongan Baru:</p>
                        <img src="" alt="Preview">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Update Project</button>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT EXPERIENCE -->
    <div id="modalExperience" class="modal-backdrop">
        <div class="modal-box">
            <div class="modal-head">
                <h3>Edit Experience</h3>
                <button type="button" class="close-btn" onclick="closeModals()">&times;</button>
            </div>
            <form id="formEditExperience" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Judul *</label>
                    <input type="text" id="editExpTitle" name="title" required>
                </div>
                <div class="form-group">
                    <label>Kategori *</label>
                    <input type="text" id="editExpCategory" name="category" required>
                </div>
                <div class="form-group">
                    <label>Tahun *</label>
                    <input type="text" id="editExpYear" name="year" required>
                </div>
                <div class="form-group">
                    <label>Organisasi *</label>
                    <input type="text" id="editExpOrg" name="organization" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi *</label>
                    <textarea id="editExpDesc" name="description" required></textarea>
                </div>
                <div class="form-group">
                    <label>Icon Emoji</label>
                    <input type="text" id="editExpIcon" name="icon">
                </div>
                <div class="form-group">
                    <label>Gradient Badge CSS</label>
                    <input type="text" id="editExpGradient" name="gradient">
                </div>
                <div class="form-group">
                    <label>Urutan Tampil</label>
                    <input type="number" id="editExpOrder" name="sort_order" min="0">
                </div>
                <div class="form-group">
                    <label>Ganti Foto Experience (Bisa Di-crop)</label>
                    <input type="file" id="inputEditExpImg" name="image" accept="image/*" class="crop-trigger" data-preview="#editExpPreview" data-hidden="#editExpCroppedData">
                    <input type="hidden" id="editExpCroppedData" name="cropped_image_base64">
                    <div id="editExpPreview" class="crop-preview-container">
                        <p style="font-size:11px;color:#c084fc;margin-bottom:4px;">Hasil Potongan Baru:</p>
                        <img src="" alt="Preview">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Update Experience</button>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT SKILL -->
    <div id="modalSkill" class="modal-backdrop">
        <div class="modal-box">
            <div class="modal-head">
                <h3>Edit Skill</h3>
                <button type="button" class="close-btn" onclick="closeModals()">&times;</button>
            </div>
            <form id="formEditSkill" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Kategori *</label>
                    <input type="text" id="editSkillCategory" name="category" required>
                </div>
                <div class="form-group">
                    <label>Nama Skill *</label>
                    <input type="text" id="editSkillName" name="name" required>
                </div>
                <div class="form-group">
                    <label>Level Kemampuan (1 - 100) *</label>
                    <input type="number" id="editSkillLevel" name="level" min="1" max="100" required>
                </div>
                <div class="form-group">
                    <label>Urutan Tampil</label>
                    <input type="number" id="editSkillOrder" name="sort_order" min="0">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Update Skill</button>
            </form>
        </div>
    </div>

    <!-- MODAL CROPPER INTERAKTIF -->
    <div id="modalCropper" class="modal-backdrop" style="z-index: 200;">
        <div class="modal-box modal-cropper-box">
            <div class="modal-head">
                <h3>Potong &amp; Atur Foto (Image Cropper)</h3>
                <button type="button" class="close-btn" onclick="closeCropperModal()">&times;</button>
            </div>
            <p style="font-size:12px;color:#94a3b8;margin-bottom:12px;">
                Geser kotak, atur zoom, atau putar gambar agar bagian utama tampil pas.
            </p>
            <div class="cropper-wrapper">
                <img id="cropperImageSource" src="" alt="Cropper Source">
            </div>
            <div class="cropper-controls">
                <div class="cropper-btn-group">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="setAspectRatio(1.5)">3:2 (Standar)</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="setAspectRatio(1.777)">16:9 (Widescreen)</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="setAspectRatio(1.333)">4:3</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="setAspectRatio(NaN)">Bebas</button>
                </div>
                <div class="cropper-btn-group">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="cropperRotate(-90)">↺ Putar</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="cropperRotate(90)">↻ Putar</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="cropperReset()">Reset</button>
                </div>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;">
                <button type="button" class="btn btn-secondary" onclick="closeCropperModal()">Batal</button>
                <button type="button" class="btn btn-primary" onclick="applyCrop()">Simpan &amp; Terapkan Potongan</button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    <script>
        function switchTab(target) {
            document.querySelectorAll('.tab-btn, .rail-btn').forEach((el) => {
                el.classList.toggle('active', el.getAttribute('data-tab') === target);
            });
            document.querySelectorAll('.tab-panel').forEach((panel) => {
                panel.classList.toggle('active', panel.id === 'tab-' + target);
            });
        }

        document.querySelectorAll('.tab-btn[data-tab], .rail-btn[data-tab]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-tab');
                if (target) switchTab(target);
            });
        });

        function toggleUserDropdown(e) {
            e.stopPropagation();
            document.getElementById('userDropdown')?.classList.toggle('open');
        }
        function closeUserDropdown() {
            document.getElementById('userDropdown')?.classList.remove('open');
        }
        document.addEventListener('click', () => closeUserDropdown());

        function focusActiveSearch() {
            const activePanel = document.querySelector('.tab-panel.active');
            const input = activePanel?.querySelector('.toolbar-filters input[type="text"]');
            if (input) input.focus();
        }

        function toggleInfoModal() {
            document.getElementById('modalInfo')?.classList.toggle('open');
        }

        function filterProjectsTable() {
            const q = (document.getElementById('searchProjectInput')?.value || '').toLowerCase().trim();
            document.querySelectorAll('#projectsTable tbody tr[data-search]').forEach((row) => {
                const hay = row.getAttribute('data-search') || '';
                row.style.display = hay.includes(q) ? '' : 'none';
            });
        }

        function filterExperiencesTable() {
            const q = (document.getElementById('searchExpInput')?.value || '').toLowerCase().trim();
            const cat = (document.getElementById('filterExpCategory')?.value || '').toLowerCase().trim();
            document.querySelectorAll('#experiencesTable tbody tr[data-search]').forEach((row) => {
                const hay = row.getAttribute('data-search') || '';
                const rowCat = row.getAttribute('data-category') || '';
                const matchText = hay.includes(q);
                const matchCat = !cat || rowCat === cat;
                row.style.display = (matchText && matchCat) ? '' : 'none';
            });
        }

        function filterSkillsTable() {
            const q = (document.getElementById('searchSkillInput')?.value || '').toLowerCase().trim();
            document.querySelectorAll('#skillsTable tbody tr[data-search]').forEach((row) => {
                const hay = row.getAttribute('data-search') || '';
                row.style.display = hay.includes(q) ? '' : 'none';
            });
        }

        function closeModals() {
            document.querySelectorAll('.modal-backdrop').forEach((m) => {
                if (m.id !== 'modalCropper') m.classList.remove('open');
            });
        }

        function openEditProject(project) {
            const form = document.getElementById('formEditProject');
            form.action = `/admin/projects/${project.id}`;
            document.getElementById('editProjectTitle').value = project.title ?? '';
            document.getElementById('editProjectDesc').value = project.description ?? '';
            document.getElementById('editProjectUrl').value = project.project_url ?? '';
            document.getElementById('editProjectTags').value = Array.isArray(project.tags) ? project.tags.join(', ') : '';
            document.getElementById('editProjectOrder').value = project.sort_order ?? 0;

            document.getElementById('inputEditProjectImg').value = '';
            document.getElementById('editProjectCroppedData').value = '';
            document.getElementById('editProjectPreview').style.display = 'none';

            document.getElementById('modalProject').classList.add('open');
        }

        function openEditExperience(exp) {
            const form = document.getElementById('formEditExperience');
            form.action = `/admin/experiences/${exp.id}`;
            document.getElementById('editExpTitle').value = exp.title ?? '';
            document.getElementById('editExpCategory').value = exp.category ?? '';
            document.getElementById('editExpYear').value = exp.year ?? '';
            document.getElementById('editExpOrg').value = exp.organization ?? '';
            document.getElementById('editExpDesc').value = exp.description ?? '';
            document.getElementById('editExpIcon').value = exp.icon ?? '🏆';
            document.getElementById('editExpGradient').value = exp.gradient ?? 'linear-gradient(135deg, #9333ea, #7c3aed)';
            document.getElementById('editExpOrder').value = exp.sort_order ?? 0;

            document.getElementById('inputEditExpImg').value = '';
            document.getElementById('editExpCroppedData').value = '';
            document.getElementById('editExpPreview').style.display = 'none';

            document.getElementById('modalExperience').classList.add('open');
        }

        function openEditSkill(skill) {
            const form = document.getElementById('formEditSkill');
            form.action = `/admin/skills/${skill.id}`;
            document.getElementById('editSkillCategory').value = skill.category ?? '';
            document.getElementById('editSkillName').value = skill.name ?? '';
            document.getElementById('editSkillLevel').value = skill.level ?? 75;
            document.getElementById('editSkillOrder').value = skill.sort_order ?? 0;
            document.getElementById('modalSkill').classList.add('open');
        }

        document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
            backdrop.addEventListener('click', (e) => {
                if (e.target === backdrop) {
                    if (backdrop.id === 'modalCropper') closeCropperModal();
                    else closeModals();
                }
            });
        });

        let cropperInstance = null;
        let activeInputEl = null;
        let activePreviewSelector = null;
        let activeHiddenSelector = null;

        const modalCropper = document.getElementById('modalCropper');
        const cropperImageSource = document.getElementById('cropperImageSource');

        document.querySelectorAll('.crop-trigger').forEach((input) => {
            input.addEventListener('change', (e) => {
                const file = e.target.files && e.target.files[0];
                if (!file) return;

                activeInputEl = e.target;
                activePreviewSelector = e.target.getAttribute('data-preview');
                activeHiddenSelector = e.target.getAttribute('data-hidden');

                const reader = new FileReader();
                reader.onload = (ev) => {
                    cropperImageSource.src = ev.target.result;
                    modalCropper.classList.add('open');

                    if (cropperInstance) {
                        cropperInstance.destroy();
                        cropperInstance = null;
                    }

                    cropperInstance = new Cropper(cropperImageSource, {
                        aspectRatio: 1.5,
                        viewMode: 1,
                        autoCropArea: 0.9,
                        responsive: true,
                    });
                };
                reader.readAsDataURL(file);
            });
        });

        function setAspectRatio(ratio) {
            if (cropperInstance) cropperInstance.setAspectRatio(ratio);
        }

        function cropperRotate(deg) {
            if (cropperInstance) cropperInstance.rotate(deg);
        }

        function cropperReset() {
            if (cropperInstance) cropperInstance.reset();
        }

        function closeCropperModal() {
            modalCropper.classList.remove('open');
            if (cropperInstance) {
                cropperInstance.destroy();
                cropperInstance = null;
            }
            if (activeInputEl && activeHiddenSelector) {
                const hiddenEl = document.querySelector(activeHiddenSelector);
                if (!hiddenEl || !hiddenEl.value) {
                    activeInputEl.value = '';
                }
            }
        }

        function applyCrop() {
            if (!cropperInstance) return;

            const canvas = cropperInstance.getCroppedCanvas({
                maxWidth: 1600,
                maxHeight: 1600,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });

            const base64Data = canvas.toDataURL('image/jpeg', 0.88);

            if (activeHiddenSelector) {
                const hiddenEl = document.querySelector(activeHiddenSelector);
                if (hiddenEl) hiddenEl.value = base64Data;
            }

            if (activePreviewSelector) {
                const previewBox = document.querySelector(activePreviewSelector);
                if (previewBox) {
                    const imgEl = previewBox.querySelector('img');
                    if (imgEl) imgEl.src = base64Data;
                    previewBox.style.display = 'block';
                }
            }

            if (activeInputEl) activeInputEl.value = '';

            modalCropper.classList.remove('open');
            cropperInstance.destroy();
            cropperInstance = null;
        }
    </script>
</body>
</html>