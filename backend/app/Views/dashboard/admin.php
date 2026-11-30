<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | CertiChain</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --dark: #0f172a;
            --background: #f5f7fb;
            --muted: #64748b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: #172554;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            width: 250px;
            height: 100vh;
            padding: 28px 18px;
            background: var(--dark);
            color: white;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 42px;
            padding: 0 12px;
            color: white;
            font-size: 22px;
            font-weight: 800;
            text-decoration: none;
        }

        .brand-icon {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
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
            font-size: 13px;
            text-decoration: none;
            transition: .2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            color: white;
            background: #1e40af;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 10px;
            border-top: 1px solid #334155;
        }

        .avatar {
            display: grid;
            place-items: center;
            width: 39px;
            height: 39px;
            border-radius: 50%;
            background: var(--primary);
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

        .logout-button {
            width: 100%;
            margin-top: 12px;
            padding: 11px;
            border: 1px solid #475569;
            border-radius: 8px;
            background: transparent;
            color: #fca5a5;
            font-size: 12px;
            cursor: pointer;
        }

        .logout-button:hover {
            border-color: #7f1d1d;
            background: #7f1d1d;
            color: white;
        }

        .main-content {
            min-height: 100vh;
            margin-left: 250px;
            padding: 30px 38px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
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

        .admin-badge {
            padding: 10px 15px;
            border: 1px solid #dbeafe;
            border-radius: 9px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 700;
        }

        .welcome-card {
            position: relative;
            overflow: hidden;
            margin-bottom: 28px;
            padding: 30px;
            border-radius: 16px;
            background: linear-gradient(115deg, #172554, #1e40af, #2563eb);
            color: white;
        }

        .welcome-card::after {
            position: absolute;
            top: -40px;
            right: 55px;
            color: rgba(255,255,255,.1);
            font-size: 190px;
            content: '⛓';
        }

        .welcome-card h2 {
            position: relative;
            z-index: 1;
            margin: 0;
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

        .stat-card {
            height: 100%;
            padding: 21px;
            border: 1px solid #e9edf5;
            border-radius: 13px;
            background: white;
        }

        .stat-icon {
            display: grid;
            place-items: center;
            width: 43px;
            height: 43px;
            margin-bottom: 16px;
            border-radius: 12px;
            background: #eff6ff;
            color: var(--primary);
            font-size: 21px;
        }

        .stat-card span {
            color: var(--muted);
            font-size: 12px;
        }

        .stat-card h3 {
            margin: 8px 0 0;
            font-size: 22px;
            font-weight: 800;
        }

        .stat-card small {
            display: block;
            margin-top: 8px;
            color: #94a3b8;
            font-size: 11px;
        }

        .panel {
            height: 100%;
            padding: 23px;
            border: 1px solid #e9edf5;
            border-radius: 13px;
            background: white;
        }

        .panel h3 {
            margin-bottom: 18px;
            font-size: 14px;
            font-weight: 800;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .feature-item:last-child {
            border-bottom: none;
        }

        .feature-icon {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: #eff6ff;
            color: var(--primary);
            font-size: 19px;
        }

        .feature-item strong {
            display: block;
            font-size: 12px;
        }

        .feature-item p {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .status-item {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 12px;
        }

        .status-item:last-child {
            border-bottom: none;
        }

        .status-item span {
            color: var(--muted);
        }

        .status-warning {
            color: #b45309;
            font-weight: 700;
        }

        .status-success {
            color: #15803d;
            font-weight: 700;
        }

        .notice {
            margin-top: 18px;
            padding: 14px;
            border-radius: 10px;
            background: #fffbeb;
            color: #92400e;
            font-size: 11px;
            line-height: 1.7;
        }

        .empty-state {
            padding: 24px 10px;
            text-align: center;
            color: var(--muted);
        }

        .empty-state div {
            margin-bottom: 10px;
            font-size: 32px;
        }

        .empty-state strong {
            font-size: 13px;
        }

        .empty-state p {
            margin: 7px 0 0;
            font-size: 12px;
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
$userName = $userName ?? 'Administrator';
$userEmail = $userEmail ?? '';
$userInitial = strtoupper(substr(trim($userName), 0, 1));
?>

<aside class="sidebar">

    <a href="<?= esc(site_url('admin/dashboard'), 'attr') ?>" class="brand">
        <span class="brand-icon">⛓</span>
        CertiChain
    </a>

    <div class="menu-label">Administrator</div>

    <nav class="sidebar-menu">
        <a href="<?= esc(site_url('admin/dashboard'), 'attr') ?>" class="active">
            <span class="menu-icon">⌂</span>
            Dashboard
        </a>

        <a href="<?= esc(site_url('admin/certificates'), 'attr') ?>">
            <span class="menu-icon">▤</span>
            Kelola Sertifikat
        </a>

        <a href="<?= esc(site_url('admin/dashboard#users'), 'attr') ?>">
            <span class="menu-icon">♙</span>
            Data Pengguna
        </a>

        <a href="<?= esc(site_url('admin/dashboard#blockchain'), 'attr') ?>">
            <span class="menu-icon">⛓</span>
            Monitoring Blockchain
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="sidebar-user">
            <div class="avatar"><?= esc($userInitial) ?></div>
            <div>
                <strong><?= esc($userName) ?></strong>
                <small>Administrator</small>
            </div>
        </div>

        <form action="<?= esc(site_url('logout'), 'attr') ?>" method="POST">
            <?= csrf_field() ?>
            <button type="submit" class="logout-button">
                ↪ &nbsp; Keluar dari Akun
            </button>
        </form>
    </div>

</aside>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Dashboard Administrator</h1>
            <p>Kelola sistem verifikasi sertifikat digital CertiChain.</p>
        </div>

        <div class="admin-badge">
            ♙ &nbsp; Administrator
        </div>
    </header>

    <section class="welcome-card">
        <h2>Selamat datang, <?= esc($userName) ?>! 👋</h2>

        <p>
            Ini adalah pusat pengelolaan CertiChain. Kamu dapat
            mengelola penerbitan sertifikat, memantau data pengguna,
            serta memonitor pencatatan hash dokumen pada blockchain.
        </p>
    </section>

    <h3 class="section-heading">Ringkasan Sistem</h3>

    <div class="row g-3">

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">▤</div>
                <span>Total Sertifikat</span>
                <h3>0</h3>
                <small>Data akan tersedia setelah modul sertifikat dibuat.</small>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">♙</div>
                <span>Total Pengguna</span>
                <h3>0</h3>
                <small>Data akan dihubungkan ke database.</small>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">⛓</div>
                <span>Transaksi Blockchain</span>
                <h3>0</h3>
                <small>Integrasi smart contract belum dilakukan.</small>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">◈</div>
                <span>Aktivitas Verifikasi</span>
                <h3>0</h3>
                <small>Menunggu implementasi fitur verifikasi.</small>
            </div>
        </div>

    </div>

    <h3 class="section-heading">Pengelolaan Sistem</h3>

    <div class="row g-3">

        <div class="col-lg-6">
            <div class="panel" id="certificates">
                <h3>Modul Administrasi</h3>

                <div class="feature-item">
                    <div class="feature-icon">▤</div>
                    <div>
                        <strong>Pengelolaan Sertifikat</strong>
                        <p>
                            Menerbitkan, melihat, dan mengelola
                            dokumen sertifikat digital.
                        </p>
                    </div>
                </div>

                <div class="feature-item" id="users">
                    <div class="feature-icon">♙</div>
                    <div>
                        <strong>Pengelolaan Pengguna</strong>
                        <p>
                            Melihat daftar akun pengguna dan
                            informasi hak akses.
                        </p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">◈</div>
                    <div>
                        <strong>Verifikasi Dokumen</strong>
                        <p>
                            Memeriksa integritas dokumen berdasarkan
                            hash yang tersimpan.
                        </p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">◷</div>
                    <div>
                        <strong>Riwayat Aktivitas</strong>
                        <p>
                            Melihat catatan penerbitan dan aktivitas
                            sistem.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="panel" id="blockchain">
                <h3>Status Infrastruktur</h3>

                <div class="status-item">
                    <span>Backend CodeIgniter</span>
                    <strong class="status-success">Siap</strong>
                </div>

                <div class="status-item">
                    <span>Database MySQL</span>
                    <strong class="status-success">Terkonfigurasi</strong>
                </div>

                <div class="status-item">
                    <span>Smart Contract</span>
                    <strong class="status-warning">Belum dibuat</strong>
                </div>

                <div class="status-item">
                    <span>Jaringan Blockchain</span>
                    <strong class="status-warning">Belum terhubung</strong>
                </div>

                <div class="status-item">
                    <span>Integrasi Wallet</span>
                    <strong class="status-warning">Belum tersedia</strong>
                </div>

                <div class="notice">
                    <strong>Informasi:</strong> Status di atas menunjukkan
                    tahap pengembangan saat ini. Fitur blockchain belum
                    aktif dan akan dihubungkan pada tahap implementasi
                    smart contract.
                </div>
            </div>
        </div>

    </div>

    <h3 class="section-heading">Aktivitas Terbaru</h3>

    <div class="panel">
        <div class="empty-state">
            <div>📋</div>
            <strong>Belum Ada Aktivitas</strong>
            <p>
                Aktivitas administrasi dan transaksi blockchain
                akan ditampilkan di sini setelah modul tersedia.
            </p>
        </div>
    </div>

    <footer class="text-center mt-4 mb-2 text-secondary"
            style="font-size: 11px;">
        © 2026 CertiChain · Administrator Panel
    </footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
