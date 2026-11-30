<?php
helper('form');

$errors = session()->getFlashdata('errors') ?? [];
$error = session()->getFlashdata('error');
$certificate = $certificate ?? ($cert ?? []);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Sertifikat | CertiChain</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f5f7fb;
            color: #172554;
            font-family: 'Segoe UI', sans-serif;
        }

        .main-content {
            max-width: 950px;
            margin: auto;
            padding: 35px 25px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            margin: 15px 0 7px;
            font-size: 24px;
            font-weight: 800;
        }

        .page-heading p {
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

        .form-text {
            color: #94a3b8;
            font-size: 11px;
        }

        .certificate-code {
            padding: 13px 15px;
            border-radius: 9px;
            background: #f1f5f9;
            color: #1d4ed8;
            font-family: Consolas, monospace;
            font-size: 13px;
            font-weight: 700;
        }

        .security-note {
            padding: 15px;
            border-radius: 10px;
            background: #eff6ff;
            color: #1e40af;
            font-size: 12px;
            line-height: 1.7;
        }

        .required {
            color: #dc2626;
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

        <h1 class="mt-3">Edit Sertifikat</h1>

        <p>
            Perbarui informasi sertifikat yang telah diterbitkan.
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
        action="<?= site_url('admin/certificates/' . $certificate['id']) ?>"
        method="POST"
    >

        <?= csrf_field() ?>

        <section class="form-card mb-4">

            <h2 class="section-title">Informasi Sertifikat</h2>

            <p class="section-description">
                Perubahan hanya diperbolehkan untuk sertifikat
                yang belum tercatat di blockchain.
            </p>

            <div class="mb-4">
                <label class="form-label">Kode Sertifikat</label>

                <div class="certificate-code">
                    <?= esc($certificate['certificate_code']) ?>
                </div>

                <div class="form-text">
                    Kode sertifikat dibuat otomatis dan tidak dapat diubah.
                </div>
            </div>

            <div class="mb-4">
                <label for="recipient_name" class="form-label">
                    Nama Lengkap Penerima <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="recipient_name"
                    name="recipient_name"
                    class="form-control"
                    value="<?= esc(old('recipient_name', $certificate['recipient_name'])) ?>"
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
                    value="<?= esc(old('certificate_title', $certificate['certificate_title'])) ?>"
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
                    value="<?= esc(old('issue_date', $certificate['issue_date'])) ?>"
                    required
                >
            </div>

        </section>

        <section class="form-card mb-4">

            <h2 class="section-title">Informasi Dokumen</h2>

            <p class="section-description">
                Dokumen asli dan hash SHA-256 tidak dapat diubah
                melalui halaman ini.
            </p>

            <div class="mb-3">
                <label class="form-label">Nama File</label>

                <div class="form-control d-flex align-items-center"
                     style="background:#f8fafc;">
                    📄 <?= esc($certificate['file_path']) ?>
                </div>
            </div>

            <div>
                <label class="form-label">Hash SHA-256</label>

                <textarea
                    class="form-control"
                    rows="3"
                    readonly
                    style="font-family:Consolas, monospace;"
                ><?= esc($certificate['file_hash']) ?></textarea>
            </div>

        </section>

        <div class="security-note mb-4">
            <strong>🔐 Informasi Keamanan</strong><br>
            Identitas file dan hash SHA-256 dipertahankan agar
            perubahan metadata tidak mengubah sidik digital
            dokumen yang sudah disimpan.
        </div>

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
                Simpan Perubahan →
            </button>

        </div>

    </form>

    <footer class="text-center text-secondary mt-5"
            style="font-size: 11px;">
        © 2026 CertiChain · Digital Certificate Verification System
    </footer>

</main>

</body>
</html>
