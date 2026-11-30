<?php

$errors = $errors ?? [];
$result = $result ?? null;
$certificateCode = $certificateCode ?? '';

$status = $result['status'] ?? '';

$statusConfigurations = [
    'valid' => [
        'class' => 'result-valid',
        'icon' => '✓',
        'title' => 'Sertifikat Asli dan Valid',
        'subtitle' => 'Dokumen berhasil diverifikasi dan sertifikat masih berlaku.',
    ],
    'revoked' => [
        'class' => 'result-revoked',
        'icon' => '!',
        'title' => 'Sertifikat Telah Dicabut',
        'subtitle' => 'Dokumen cocok dengan catatan blockchain, tetapi sertifikat tidak lagi berlaku.',
    ],
    'document_mismatch' => [
        'class' => 'result-invalid',
        'icon' => '!',
        'title' => 'Dokumen Tidak Cocok',
        'subtitle' => 'Hash dokumen berbeda dari catatan yang tersimpan di blockchain.',
    ],
    'not_found' => [
        'class' => 'result-invalid',
        'icon' => '?',
        'title' => 'Sertifikat Tidak Ditemukan',
        'subtitle' => 'Kode sertifikat tidak ditemukan dalam sistem CertiChain.',
    ],
    'not_on_chain' => [
        'class' => 'result-warning',
        'icon' => '!',
        'title' => 'Belum Tercatat di Blockchain',
        'subtitle' => 'Data sertifikat ditemukan, tetapi belum tersedia pada blockchain.',
    ],
    'service_error' => [
        'class' => 'result-warning',
        'icon' => '!',
        'title' => 'Layanan Sedang Tidak Tersedia',
        'subtitle' => 'Verifikasi blockchain belum dapat diselesaikan. Silakan coba kembali.',
    ],
    'invalid' => [
        'class' => 'result-invalid',
        'icon' => '!',
        'title' => 'Sertifikat Tidak Valid',
        'subtitle' => 'Sistem tidak dapat memastikan keabsahan sertifikat.',
    ],
];

$statusDisplay = $statusConfigurations[$status] ?? null;

$certificate = $result['certificate'] ?? null;

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta
        name="description"
        content="Verifikasi keaslian dan integritas sertifikat digital menggunakan teknologi blockchain CertiChain."
    >

    <title>Verifikasi Sertifikat | CertiChain</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="/assets/css/app.css">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --text-main: #172554;
            --text-muted: #64748b;
            --border: #e8edf5;
            --surface: #ffffff;
            --background: #f5f7fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--background);
            color: var(--text-main);
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar-public {
            min-height: 75px;
            padding: 15px 0;
            border-bottom: 1px solid var(--border);
            background: rgba(255, 255, 255, .95);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--text-main);
            font-size: 19px;
            font-weight: 800;
            text-decoration: none;
        }

        .brand-icon {
            display: grid;
            width: 39px;
            height: 39px;
            place-items: center;
            border-radius: 11px;
            background: #2563eb;
            color: white;
            font-size: 19px;
        }

        .brand small {
            display: block;
            margin-top: -2px;
            color: var(--text-muted);
            font-size: 9px;
            font-weight: 500;
            letter-spacing: 1.2px;
        }

        .navbar-link {
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .navbar-link:hover {
            color: var(--primary);
        }

        .main-container {
            width: 100%;
            max-width: 1050px;
            margin: auto;
            padding: 58px 24px 35px;
        }

        .hero {
            max-width: 690px;
            margin: 0 auto 34px;
            text-align: center;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 16px;
            padding: 8px 13px;
            border: 1px solid #dbeafe;
            border-radius: 30px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .hero h1 {
            margin: 0;
            color: #172554;
            font-size: clamp(27px, 5vw, 39px);
            font-weight: 850;
            letter-spacing: -1.1px;
            line-height: 1.2;
        }

        .hero p {
            max-width: 570px;
            margin: 15px auto 0;
            color: #64748b;
            font-size: 14px;
            line-height: 1.8;
        }

        .verification-card {
            max-width: 690px;
            margin: auto;
            padding: 30px;
            border: 1px solid var(--border);
            border-radius: 17px;
            background: var(--surface);
            box-shadow: 0 12px 35px rgba(15, 23, 42, .045);
        }

        .card-heading {
            margin-bottom: 25px;
        }

        .card-heading h2 {
            margin: 0;
            color: #172554;
            font-size: 17px;
            font-weight: 800;
        }

        .card-heading p {
            margin: 7px 0 0;
            color: var(--text-muted);
            font-size: 12px;
        }

        .form-label {
            margin-bottom: 8px;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
        }

        .form-control {
            min-height: 46px;
            border: 1px solid #dce3ed;
            border-radius: 9px;
            color: #1e293b;
            font-size: 13px;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .11);
        }

        .form-text {
            color: #94a3b8;
            font-size: 10px;
        }

        .file-box {
            padding: 16px;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
        }

        .file-box .form-control {
            min-height: 40px;
            border: none;
            background: transparent;
            font-size: 12px;
        }

        .file-description {
            margin-top: 8px;
            color: #64748b;
            font-size: 10px;
        }

        .btn-verify {
            display: flex;
            width: 100%;
            min-height: 47px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 22px;
            border: none;
            border-radius: 9px;
            background: var(--primary);
            color: white;
            font-size: 13px;
            font-weight: 750;
            transition: .2s ease;
        }

        .btn-verify:hover {
            background: var(--primary-dark);
            color: white;
        }

        .btn-verify:disabled {
            opacity: .65;
        }

        .result-card {
            margin-top: 25px;
            padding: 23px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: white;
        }

        .result-heading {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .result-icon {
            display: grid;
            flex: 0 0 43px;
            width: 43px;
            height: 43px;
            place-items: center;
            border-radius: 50%;
            font-size: 23px;
            font-weight: 800;
        }

        .result-heading h3 {
            margin: 1px 0 6px;
            font-size: 16px;
            font-weight: 800;
        }

        .result-heading p {
            margin: 0;
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
        }

        .result-valid {
            border-color: #bbf7d0;
            background: #f0fdf4;
        }

        .result-valid .result-icon {
            background: #dcfce7;
            color: #15803d;
        }

        .result-valid h3 {
            color: #166534;
        }

        .result-revoked {
            border-color: #fecaca;
            background: #fef2f2;
        }

        .result-revoked .result-icon,
        .result-invalid .result-icon {
            background: #fee2e2;
            color: #b91c1c;
        }

        .result-revoked h3,
        .result-invalid h3 {
            color: #991b1b;
        }

        .result-invalid {
            border-color: #fecaca;
            background: #fffafa;
        }

        .result-warning {
            border-color: #fde68a;
            background: #fffbeb;
        }

        .result-warning .result-icon {
            background: #fef3c7;
            color: #a16207;
        }

        .result-warning h3 {
            color: #92400e;
        }

        .result-details {
            margin-top: 21px;
            padding-top: 17px;
            border-top: 1px solid rgba(148, 163, 184, .25);
        }

        .result-details h4 {
            margin-bottom: 13px;
            font-size: 12px;
            font-weight: 800;
        }

        .result-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 10px 0;
            border-bottom: 1px solid rgba(148, 163, 184, .15);
            font-size: 11px;
        }

        .result-row:last-child {
            border-bottom: none;
        }

        .result-row .label {
            color: #64748b;
        }

        .result-row .value {
            color: #1e293b;
            font-weight: 700;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .document-hash {
            margin-top: 13px;
            padding: 12px;
            border-radius: 8px;
            background: rgba(148, 163, 184, .12);
            color: #334155;
            font-family: Consolas, monospace;
            font-size: 10px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .security-info {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-top: 22px;
            padding: 15px;
            border: 1px solid #dbeafe;
            border-radius: 10px;
            background: #eff6ff;
            color: #1e40af;
            font-size: 11px;
            line-height: 1.8;
        }

        .security-info strong {
            display: block;
            margin-bottom: 3px;
        }

        .alert-validation {
            margin-bottom: 20px;
            border-radius: 9px;
            font-size: 12px;
        }

        .footer {
            margin-top: 36px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            color: #94a3b8;
            font-size: 10px;
            text-align: center;
            line-height: 1.9;
        }

        @media (max-width: 576px) {
            .main-container {
                padding: 38px 15px 25px;
            }

            .verification-card {
                padding: 21px 17px;
            }

            .result-card {
                padding: 18px;
            }

            .result-row {
                flex-direction: column;
                gap: 4px;
            }

            .result-row .value {
                text-align: left;
            }

            .navbar-public {
                padding: 12px 0;
            }
        }
    </style>
</head>

<body>

<nav class="navbar-public">
    <div class="container d-flex align-items-center justify-content-between">

        <a href="<?= esc(site_url('/'), 'attr') ?>" class="brand">
            <span class="brand-icon">✓</span>

            <span>
                CertiChain
                <small>DIGITAL CERTIFICATE SYSTEM</small>
            </span>
        </a>

        <a href="<?= esc(site_url('login'), 'attr') ?>" class="navbar-link">
            Portal Admin →
        </a>

    </div>
</nav>

<main class="main-container">

    <section class="hero">

        <div class="hero-label">
            <span>◆</span>
            Blockchain Verification
        </div>

        <h1>
            Verifikasi Keaslian<br>
            Sertifikat Digital
        </h1>

        <p>
            Pastikan sertifikat digital Anda asli dan belum dicabut.
            CertiChain menggunakan teknologi blockchain untuk
            memeriksa integritas dokumen secara transparan.
        </p>

    </section>

    <section class="verification-card">

        <div class="card-heading">
            <h2>Periksa Sertifikat Anda</h2>

            <p>
                Masukkan kode sertifikat dan unggah dokumen PDF
                yang ingin diperiksa.
            </p>
        </div>

        <?php if (! empty($errors)): ?>

            <div class="alert alert-danger alert-validation">

                <strong>Verifikasi belum dapat diproses.</strong>

                <ul class="mb-0 mt-2">
                    <?php foreach ($errors as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>

            </div>

        <?php endif; ?>

        <form
            action="<?= esc(site_url('verify'), 'attr') ?>"
            method="post"
            enctype="multipart/form-data"
            id="verificationForm"
        >

            <?= csrf_field() ?>

            <div class="mb-4">

                <label for="certificate_code" class="form-label">
                    Kode Sertifikat
                </label>

                <input
                    type="text"
                    name="certificate_code"
                    id="certificate_code"
                    class="form-control"
                    placeholder="Contoh: CERT-20261130-108F4D"
                    value="<?= esc($certificateCode) ?>"
                    maxlength="50"
                    pattern="CERT-[0-9]{8}-[A-Fa-f0-9]{6}"
                    autocomplete="off"
                    required
                >

                <div class="form-text">
                    Masukkan kode yang tercantum pada dokumen sertifikat.
                </div>

            </div>

            <div class="mb-2">

                <label for="certificate_file" class="form-label">
                    Dokumen Sertifikat (PDF)
                </label>

                <div class="file-box">

                    <input
                        type="file"
                        name="certificate_file"
                        id="certificate_file"
                        class="form-control"
                        accept=".pdf,application/pdf"
                        required
                    >

                    <div class="file-description">
                        Format PDF · Maksimal 5 MB · Dokumen tidak disimpan ulang ke server.
                    </div>

                </div>

            </div>

            <button type="submit" class="btn-verify" id="verifyButton">
                <span>⌕</span>
                Verifikasi Sertifikat
            </button>

        </form>

        <?php if ($result !== null && $statusDisplay !== null): ?>

            <section class="result-card <?= esc($statusDisplay['class']) ?>">

                <div class="result-heading">

                    <div class="result-icon">
                        <?= esc($statusDisplay['icon']) ?>
                    </div>

                    <div>
                        <h3>
                            <?= esc($statusDisplay['title']) ?>
                        </h3>

                        <p>
                            <?= esc($result['message'] ?? $statusDisplay['subtitle']) ?>
                        </p>
                    </div>

                </div>

                <?php if (! empty($result['certificate'])): ?>

                    <div class="result-details">

                        <h4>Informasi Sertifikat</h4>

                        <div class="result-row">
                            <span class="label">Kode Sertifikat</span>

                            <span class="value">
                                <?= esc($result['certificate']['certificate_code']) ?>
                            </span>
                        </div>

                        <div class="result-row">
                            <span class="label">Nama Penerima</span>

                            <span class="value">
                                <?= esc($result['certificate']['recipient_name']) ?>
                            </span>
                        </div>

                        <div class="result-row">
                            <span class="label">Nama Kegiatan</span>

                            <span class="value">
                                <?= esc($result['certificate']['certificate_title']) ?>
                            </span>
                        </div>

                        <div class="result-row">
                            <span class="label">Tanggal Terbit</span>

                            <span class="value">
                                <?= esc($result['certificate']['issue_date']) ?>
                            </span>
                        </div>

                        <div class="result-row">
                            <span class="label">Kecocokan Hash</span>

                            <span class="value">
                                <?= ! empty($result['documentHashMatches'])
                                    ? 'Sesuai dengan blockchain'
                                    : 'Tidak cocok' ?>
                            </span>
                        </div>

                    </div>

                <?php endif; ?>

                <?php if (! empty($result['documentHash'])): ?>

                    <div class="result-details">

                        <h4>Hash SHA-256 Dokumen yang Diperiksa</h4>

                        <code class="document-hash">
                            <?= esc($result['documentHash']) ?>
                        </code>

                    </div>

                <?php endif; ?>

            </section>

        <?php endif; ?>

        <div class="security-info">

            <span style="font-size: 19px;">ⓘ</span>

            <div>
                <strong>Bagaimana verifikasi dilakukan?</strong>

                CertiChain menghitung hash SHA-256 dari dokumen PDF,
                kemudian membandingkannya dengan catatan pada smart
                contract. Dokumen tidak disimpan ulang oleh sistem
                selama proses verifikasi.
            </div>

        </div>

    </section>

    <footer class="footer">

        <strong>CertiChain</strong><br>

        Digital Certificate Verification System<br>

        © 2026 CertiChain. All rights reserved.

    </footer>

</main>

<script>
    const verificationForm = document.getElementById('verificationForm');
    const verifyButton = document.getElementById('verifyButton');
    const fileInput = document.getElementById('certificate_file');

    if (verificationForm) {
        verificationForm.addEventListener('submit', function () {
            if (!verificationForm.checkValidity()) {
                return;
            }

            verifyButton.disabled = true;
            verifyButton.textContent = 'Memeriksa Sertifikat...';
        });
    }

    if (fileInput) {
        fileInput.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                return;
            }

            const maxSize = 5 * 1024 * 1024;

            if (file.size > maxSize) {
                alert('Ukuran PDF maksimal 5 MB.');
                this.value = '';
            }
        });
    }
</script>

</body>
</html>
