<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengguna | CertiChain</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --sidebar: #0f172a;
            --background: #f5f7fb;
            --text: #172554;
            --muted: #64748b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 18px;
            background: var(--sidebar);
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px;
            margin-bottom: 42px;
            color: white;
            text-decoration: none;
            font-size: 22px;
            font-weight: 800;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: var(--primary);
            font-size: 21px;
        }

        .menu-label {
            margin: 0 12px 12px;
            color: #94a3b8;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            border-radius: 9px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            color: white;
            background: #1e40af;
        }

        .sidebar-menu .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .sidebar-user {
            padding: 14px 10px;
            border-top: 1px solid #334155;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #2563eb;
            color: white;
            font-weight: 700;
        }

        .sidebar-user strong {
            display: block;
            font-size: 12px;
        }

        .sidebar-user small {
            color: #94a3b8;
            font-size: 10px;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px 38px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .topbar h1 {
            margin: 0;
            font-size: 23px;
            font-weight: 800;
        }

        .topbar p {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        .date-label {
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            background: white;
            color: #475569;
            font-size: 12px;
        }

        .welcome-card {
            position: relative;
            overflow: hidden;
            padding: 30px;
            border-radius: 16px;
            background: linear-gradient(115deg, #1e40af, #2563eb, #3b82f6);
            color: white;
            margin-bottom: 27px;
        }

        .welcome-card::after {
            content: '⛓';
            position: absolute;
            right: 65px;
            top: -40px;
            color: rgba(255,255,255,.10);
            font-size: 190px;
        }

        .welcome-card h2 {
            position: relative;
            z-index: 1;
            font-size: 24px;
            font-weight: 800;
        }

        .welcome-card p {
            position: relative;
            z-index: 1;
            max-width: 550px;
            margin: 12px 0 0;
            color: #dbeafe;
            font-size: 13px;
            line-height: 1.8;
        }

        .section-heading {
            margin: 28px 0 16px;
            font-size: 15px;
            font-weight: 800;
        }

        .info-card {
            height: 100%;
            padding: 21px;
            border: 1px solid #e9edf5;
            border-radius: 13px;
            background: white;
        }

        .info-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #eff6ff;
            color: var(--primary);
            font-size: 21px;
            margin-bottom: 17px;
        }

        .info-card h3 {
            margin: 0;
            font-size: 13px;
            font-weight: 700;
        }

        .info-card p {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .content-panel {
            height: 100%;
            padding: 23px;
            border: 1px solid #e9edf5;
            border-radius: 13px;
            background: white;
        }

        .content-panel h3 {
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .security-status {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px;
            border-radius: 10px;
            background: #f0fdf4;
        }

        .security-status .status-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #dcfce7;
            color: #15803d;
            font-size: 20px;
        }

        .security-status strong {
            display: block;
            color: #166534;
            font-size: 12px;
        }

        .security-status span {
            color: #4b7b59;
            font-size: 11px;
        }

        .empty-state {
            padding: 25px 10px;
            color: var(--muted);
            text-align: center;
        }

        .empty-state .empty-icon {
            margin-bottom: 10px;
            font-size: 32px;
        }

        .empty-state p {
            margin: 0;
            font-size: 12px;
        }

        .profile-item {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 12px;
        }

        .profile-item:last-child {
            border-bottom: none;
        }

        .profile-item span {
            color: var(--muted);
        }

        .profile-item strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .logout-form button {
            width: 100%;
            margin-top: 12px;
            padding: 11px;
            border: 1px solid #475569;
            border-radius: 8px;
            color: #fca5a5;
            background: transparent;
            font-size: 12px;
            cursor: pointer;
        }

        .logout-form button:hover {
            background: #7f1d1d;
            border-color: #7f1d1d;
            color: white;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 210px;
            }

            .main-content {
                margin-left: 210px;
                padding: 25px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .brand {
                margin-bottom: 20px;
            }

            .sidebar-menu {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .sidebar-menu a {
                padding: 9px 11px;
            }

            .sidebar-bottom {
                display: none;
            }

            .main-content {
                margin-left: 0;
                padding: 22px 15px;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
            }

            .date-label {
                display: none;
            }

            .welcome-card {
                padding: 23px;
            }

            .welcome-card::after {
                right: 0;
                font-size: 120px;
            }
        }
    </style>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>

<body>

<?php
$userName = $userName ?? 'Pengguna';
$userEmail = $userEmail ?? '';
$userInitial = strtoupper(substr(trim($userName), 0, 1));
?>

<aside class="sidebar">

    <a href="<?= esc(site_url('dashboard'), 'attr') ?>" class="brand">
        <span class="brand-icon">⛓</span>
        CertiChain
    </a>

    <div class="menu-label">Menu Utama</div>

    <nav class="sidebar-menu">
        <a href="<?= esc(site_url('dashboard'), 'attr') ?>" class="active">
            <span class="menu-icon">⌂</span>
            Dashboard
        </a>

        <a href="<?= esc(site_url('dashboard#verification'), 'attr') ?>">
            <span class="menu-icon">◈</span>
            Verifikasi Sertifikat
        </a>

        <a href="<?= esc(site_url('dashboard#history'), 'attr') ?>">
            <span class="menu-icon">◷</span>
            Riwayat Aktivitas
        </a>

        <a href="<?= esc(site_url('dashboard#profile'), 'attr') ?>">
            <span class="menu-icon">♙</span>
            Profil Saya
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="sidebar-user">
            <div class="avatar"><?= esc($userInitial) ?></div>
            <div>
                <strong><?= esc($userName) ?></strong>
                <small>Pengguna</small>
            </div>
        </div>

        <form action="<?= esc(site_url('logout'), 'attr') ?>" method="POST" class="logout-form">
            <?= csrf_field() ?>
            <button type="submit">↪ &nbsp; Keluar dari Akun</button>
        </form>
    </div>

</aside>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Dashboard</h1>
            <p>Selamat datang kembali di CertiChain.</p>
        </div>

        <div class="date-label">
            ◷ &nbsp; Panel Pengguna
        </div>
    </header>

    <section class="welcome-card">
        <h2>Halo, <?= esc($userName) ?>! 👋</h2>

        <p>
            Selamat datang di CertiChain. Melalui platform ini,
            kamu dapat memeriksa keaslian sertifikat digital
            menggunakan teknologi blockchain.
        </p>
    </section>

    <h3 class="section-heading">Layanan CertiChain</h3>

    <div class="row g-3">

        <div class="col-md-6 col-xl-4" id="verification">
            <div class="info-card">
                <div class="info-icon">◈</div>
                <h3>Verifikasi Sertifikat</h3>
                <p>
                    Periksa keaslian sertifikat digital berdasarkan
                    hash dokumen yang tercatat pada blockchain.
                </p>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="info-card">
                <div class="info-icon">⛓</div>
                <h3>Teknologi Blockchain</h3>
                <p>
                    Memanfaatkan pencatatan terdistribusi untuk
                    membantu menjaga integritas data sertifikat.
                </p>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="info-card">
                <div class="info-icon">◷</div>
                <h3>Riwayat Verifikasi</h3>
                <p>
                    Nantinya kamu dapat melihat hasil pemeriksaan
                    sertifikat yang pernah dilakukan.
                </p>
            </div>
        </div>

    </div>

    <h3 class="section-heading">Informasi Akun</h3>

    <div class="row g-3">

        <div class="col-lg-6">
            <div class="content-panel" id="profile">
                <h3>Profil Pengguna</h3>

                <div class="profile-item">
                    <span>Nama Lengkap</span>
                    <strong><?= esc($userName) ?></strong>
                </div>

                <div class="profile-item">
                    <span>Alamat Email</span>
                    <strong><?= esc($userEmail) ?></strong>
                </div>

                <div class="profile-item">
                    <span>Hak Akses</span>
                    <strong>Pengguna</strong>
                </div>

                <div class="profile-item">
                    <span>Status Akun</span>
                    <strong class="text-success">Aktif</strong>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="content-panel">
                <h3>Status Keamanan</h3>

                <div class="security-status">
                    <div class="status-icon">✓</div>
                    <div>
                        <strong>Sesi Login Aktif</strong>
                        <span>
                            Kamu berhasil masuk ke sistem CertiChain.
                        </span>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="profile-item">
                        <span>Autentikasi</span>
                        <strong class="text-success">Terverifikasi</strong>
                    </div>

                    <div class="profile-item">
                        <span>Perlindungan Password</span>
                        <strong>Hashing</strong>
                    </div>

                    <div class="profile-item">
                        <span>Blockchain</span>
                        <strong>Dalam Pengembangan</strong>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <h3 class="section-heading" id="history">Riwayat Aktivitas</h3>

    <div class="content-panel">
        <div class="empty-state">
            <div class="empty-icon">📄</div>
            <strong>Belum Ada Aktivitas</strong>
            <p>
                Riwayat verifikasi sertifikat akan ditampilkan
                di sini setelah fitur tersedia.
            </p>
        </div>
    </div>

    <footer class="text-center mt-4 mb-2 text-secondary"
            style="font-size: 11px;">
        © 2026 CertiChain · Digital Certificate Verification System
    </footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
