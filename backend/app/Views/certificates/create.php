<?php
helper('form');

$errors = session()->getFlashdata('errors') ?? [];
$error = session()->getFlashdata('error');
$certificate = $certificate ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terbitkan Sertifikat | CertiChain</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f5f7fb;
            color: #172554;
            font-family: 'Segoe UI', sans-serif;
        }

        .main-content {
            max-width: 1000px;
            margin: 0 auto;
            padding: 35px 25px;
        }

        .page-heading {
            margin-bottom: 27px;
        }

        .page-heading h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
        }

        .page-heading p {
            margin: 7px 0 0;
            color: #64748b;
            font-size: 13px;
        }

        .form-card {
            padding: 28px;
            border: 1px solid #e9edf5;
            border-radius: 14px;
            background: white;
        }

        .section-title {
            margin-bottom: 7px;
            font-size: 16px;
            font-weight: 800;
        }

        .section-description {
            margin-bottom: 24px;
            color: #64748b;
            font-size: 12px;
        }

        .form-label {
            margin-bottom: 9px;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
        }

        .form-control {
            min-height: 46px;
            border-color: #e2e8f0;
            border-radius: 9px;
            font-size: 13px;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,.10);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .form-text {
            color: #94a3b8;
            font-size: 11px;
        }

        .upload-area {
            padding: 30px 20px;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            text-align: center;
            transition: .2s;
        }

        .upload-area:focus-within {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .upload-icon {
            margin-bottom: 12px;
            font-size: 34px;
        }

        .upload-area strong {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
        }

        .upload-area p {
            margin: 0;
            color: #64748b;
            font-size: 11px;
        }

        .upload-area input {
            max-width: 350px;
            margin: 17px auto 0;
            font-size: 12px;
        }

        .security-note {
            padding: 15px;
            border-radius: 10px;
            background: #eff6ff;
            color: #1e40af;
            font-size: 12px;
            line-height: 1.7;
        }

        .security-note strong {
            display: block;
            margin-bottom: 4px;
        }

        .btn-primary {
            background: #2563eb;
            border-color: #2563eb;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            border-color: #1d4ed8;
        }

        .required {
            color: #dc2626;
        }

        .field-error {
            margin-top: 6px;
            color: #dc2626;
            font-size: 11px;
        }

        @media(max-width: 576px) {
            .main-content {
                padding: 22px 14px;
            }

            .form-card {
                padding: 19px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .form-actions a,
            .form-actions button {
                width: 100%;
            }
        }
    </style>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>

<body>

<main class="main-content">

    <div class="page-heading">
        <a href="<?= esc(site_url('admin/certificates'), 'attr') ?>"
           class="btn btn-sm btn-outline-secondary mb-2">
            ← Kembali ke Daftar Sertifikat
        </a>

        <h1 class="mt-3">Terbitkan Sertifikat</h1>

        <p>
            Lengkapi informasi penerima dan unggah dokumen
            sertifikat digital untuk diterbitkan.
        </p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= esc($error) ?>
        </div>
    <?php endif; ?>

    <?php if (! empty($errors)): ?>
        <div class="alert alert-danger">
            <strong>Periksa kembali formulir:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($errors as $message): ?>
                    <li><?= esc($message) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form
        action="<?= site_url('admin/certificates') ?>"
        method="POST"
        enctype="multipart/form-data"
    >

        <?= csrf_field() ?>

        <section class="form-card mb-4">

            <h2 class="section-title">Informasi Sertifikat</h2>

            <p class="section-description">
                Masukkan informasi yang akan dicantumkan
                dalam data sertifikat.
            </p>

            <div class="mb-4">
                <label for="recipient_name" class="form-label">
                    Nama Lengkap Penerima <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="recipient_name"
                    name="recipient_name"
                    class="form-control"
                    placeholder="Contoh: Ian Jullian Sutrisno"
                    value="<?= esc(old('recipient_name', '')) ?>"
                    maxlength="150"
                    required
                >
            </div>

            <div class="mb-4">
                <label for="certificate_title" class="form-label">
                    Nama Kegiatan / Sertifikat <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="certificate_title"
                    name="certificate_title"
                    class="form-control"
                    placeholder="Contoh: Sertifikat Peserta Seminar Nasional"
                    value="<?= esc(old('certificate_title', '')) ?>"
                    maxlength="200"
                    required
                >
            </div>

            <div class="mb-2">
                <label for="issue_date" class="form-label">
                    Tanggal Penerbitan <span class="required">*</span>
                </label>

                <input
                    type="date"
                    id="issue_date"
                    name="issue_date"
                    class="form-control"
                    value="<?= esc(old('issue_date', date('Y-m-d'))) ?>"
                    required
                >

                <div class="form-text">
                    Masukkan tanggal penerbitan sertifikat.
                </div>
            </div>

        </section>

        <section class="form-card mb-4">

            <h2 class="section-title">Dokumen Sertifikat</h2>

            <p class="section-description">
                Unggah dokumen sertifikat asli dalam format PDF.
            </p>

            <div class="upload-area">

                <div class="upload-icon">📄</div>

                <strong>Pilih Dokumen Sertifikat</strong>

                <p>
                    Format PDF dengan ukuran maksimal 5 MB.
                </p>

                <input
                    type="file"
                    id="certificate_file"
                    name="certificate_file"
                    class="form-control"
                    accept=".pdf,application/pdf"
                    required
                >

                <div id="fileName" class="form-text mt-3">
                    Belum ada dokumen dipilih.
                </div>

            </div>

        </section>

        <section class="security-note mb-4">
            <strong>🔐 Perlindungan Dokumen dengan SHA-256</strong>

            Sistem akan menghasilkan hash SHA-256 secara otomatis
            berdasarkan dokumen PDF yang diunggah.

            Hash tersebut nantinya digunakan untuk mencocokkan
            integritas dokumen dengan data yang tercatat di blockchain.
        </section>

        <div class="d-flex justify-content-end gap-2 form-actions">

            <a
                href="<?= site_url('admin/certificates') ?>"
                class="btn btn-outline-secondary px-4"
            >
                Batal
            </a>

            <button
                type="submit"
                class="btn btn-primary px-4"
            >
                Terbitkan Sertifikat →
            </button>

        </div>

    </form>

    <footer class="text-center text-secondary mt-5"
            style="font-size: 11px;">
        © 2026 CertiChain · Digital Certificate Verification System
    </footer>

</main>

<script>
    const fileInput = document.getElementById('certificate_file');
    const fileName = document.getElementById('fileName');

    fileInput.addEventListener('change', function () {
        if (this.files.length > 0) {
            const file = this.files[0];

            const fileSize = (file.size / (1024 * 1024)).toFixed(2);

            fileName.textContent =
                file.name + ' · ' + fileSize + ' MB';
        } else {
            fileName.textContent = 'Belum ada dokumen dipilih.';
        }
    });
</script>

</body>
</html>
