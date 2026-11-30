<?php

$certificate = $certificate ?? [];

$certificateId = (int) ($certificate['id'] ?? 0);
$certificateCode = $certificate['certificate_code'] ?? '-';
$blockchainStatus = $certificate['blockchain_status'] ?? 'pending';

$isActive = ($certificate['certificate_status'] ?? '') === 'active';
$isConfirmed = $blockchainStatus === 'confirmed';

$canEdit = $isActive && in_array(
    $blockchainStatus,
    ['pending', 'failed'],
    true
);

$canSync = $canEdit;

$canRevoke = $isActive && $isConfirmed;

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Sertifikat | CertiChain</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f5f7fb;
            color: #172554;
            font-family: 'Segoe UI', sans-serif;
        }

        .main-content {
            max-width: 1050px;
            margin: auto;
            padding: 35px 24px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            margin: 15px 0 7px;
            font-size: 25px;
            font-weight: 800;
        }

        .page-heading p {
            color: #64748b;
            font-size: 13px;
        }

        .detail-card {
            padding: 27px;
            border: 1px solid #e9edf5;
            border-radius: 14px;
            background: white;
        }

        .detail-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding-bottom: 22px;
            border-bottom: 1px solid #e2e8f0;
        }

        .detail-heading h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
        }

        .detail-heading p {
            margin: 7px 0 0;
            color: #64748b;
            font-size: 12px;
        }

        .section-heading {
            margin: 25px 0 15px;
            font-size: 14px;
            font-weight: 800;
        }

        .detail-item {
            padding: 15px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            display: block;
            margin-bottom: 7px;
            color: #64748b;
            font-size: 11px;
        }

        .detail-value {
            color: #1e293b;
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .hash-value {
            display: block;
            padding: 13px;
            border-radius: 9px;
            background: #f1f5f9;
            color: #334155;
            font-family: Consolas, monospace;
            font-size: 11px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .status-badge {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .active {
            background: #dcfce7;
            color: #166534;
        }

        .revoked {
            background: #fee2e2;
            color: #991b1b;
        }

        .confirmed {
            background: #dbeafe;
            color: #1e40af;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .failed {
            background: #fee2e2;
            color: #b91c1c;
        }

        .hash-copy {
            padding: 6px 11px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: white;
            color: #334155;
            font-size: 11px;
            cursor: pointer;
        }

        .hash-copy:hover {
            background: #eff6ff;
            border-color: #2563eb;
        }

        .security-note {
            padding: 15px;
            border-radius: 10px;
            background: #eff6ff;
            color: #1e40af;
            font-size: 12px;
            line-height: 1.7;
        }

        .blockchain-error {
            padding: 14px;
            border: 1px solid #fecaca;
            border-radius: 9px;
            background: #fef2f2;
            color: #991b1b;
            font-size: 12px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .action-area {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 9px;
            margin-top: 25px;
        }

        .action-area form {
            margin: 0;
        }

        .action-area .btn {
            white-space: nowrap;
        }

        @media(max-width: 576px) {
            .main-content {
                padding: 25px 16px;
            }

            .detail-card {
                padding: 18px;
            }

            .detail-heading {
                flex-direction: column;
            }

            .action-area {
                flex-direction: column;
            }

            .action-area a,
            .action-area button {
                width: 100%;
            }

            .action-area form {
                width: 100%;
            }
        }
    </style>

    <link rel="stylesheet" href="/assets/css/app.css">
</head>

<body>

<main class="main-content">

    <div class="page-heading">
        <a
            href="<?= esc(site_url('admin/certificates'), 'attr') ?>"
            class="btn btn-sm btn-outline-secondary mb-2"
        >
            ← Kembali ke Daftar Sertifikat
        </a>

        <h1>Detail Sertifikat</h1>

        <p>
            Informasi lengkap dan status integritas sertifikat digital.
        </p>
    </div>

    <section class="detail-card">

        <!-- HEADER SERTIFIKAT -->
        <div class="detail-heading">
            <div>
                <h2>
                    <?= esc($certificate['certificate_title'] ?? '-') ?>
                </h2>

                <p>
                    Kode: <?= esc($certificateCode) ?>
                </p>
            </div>

            <span class="status-badge <?= $isActive ? 'active' : 'revoked' ?>">
                <?= $isActive ? 'Aktif' : 'Dicabut' ?>
            </span>
        </div>

        <!-- INFORMASI SERTIFIKAT -->
        <h3 class="section-heading">
            Informasi Sertifikat
        </h3>

        <div class="row">

            <div class="col-md-6">

                <div class="detail-item">
                    <span class="detail-label">Kode Sertifikat</span>

                    <div class="detail-value">
                        <?= esc($certificateCode) ?>
                    </div>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Nama Penerima</span>

                    <div class="detail-value">
                        <?= esc($certificate['recipient_name'] ?? '-') ?>
                    </div>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Judul Sertifikat</span>

                    <div class="detail-value">
                        <?= esc($certificate['certificate_title'] ?? '-') ?>
                    </div>
                </div>

            </div>

            <div class="col-md-6">

                <div class="detail-item">
                    <span class="detail-label">Tanggal Penerbitan</span>

                    <div class="detail-value">
                        <?= esc($certificate['issue_date'] ?? '-') ?>
                    </div>
                </div>

                <div class="detail-item">
                    <span class="detail-label">ID Penerbit</span>

                    <div class="detail-value">
                        <?= esc($certificate['issued_by'] ?? '-') ?>
                    </div>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Status Sertifikat</span>

                    <div class="detail-value">
                        <?= $isActive ? 'Aktif' : 'Dicabut' ?>
                    </div>
                </div>

            </div>

        </div>

        <!-- INFORMASI DOKUMEN -->
        <h3 class="section-heading">
            Informasi Dokumen
        </h3>

        <div class="detail-item">
            <span class="detail-label">Nama File Tersimpan</span>

            <div class="detail-value">
                <?= esc($certificate['file_path'] ?? '-') ?>
            </div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Hash SHA-256</span>

            <div class="d-flex flex-wrap align-items-start gap-2">

                <code class="hash-value flex-grow-1" id="fileHash"><?= esc($certificate['file_hash'] ?? '-') ?></code>

                <?php if (! empty($certificate['file_hash'])): ?>
                    <button
                        type="button"
                        class="hash-copy"
                        onclick="copyHash()"
                    >
                        Salin Hash
                    </button>
                <?php endif; ?>

            </div>
        </div>

        <!-- INFORMASI BLOCKCHAIN -->
        <h3 class="section-heading">
            Informasi Blockchain
        </h3>

        <div class="detail-item">
            <span class="detail-label">Status Blockchain</span>

            <?php if ($isConfirmed): ?>

                <span class="status-badge confirmed">
                    Tercatat
                </span>

            <?php elseif ($blockchainStatus === 'failed'): ?>

                <span class="status-badge failed">
                    Gagal
                </span>

            <?php else: ?>

                <span class="status-badge pending">
                    Menunggu Integrasi
                </span>

            <?php endif; ?>
        </div>

        <div class="detail-item">
            <span class="detail-label">
                Transaction Hash Penerbitan
            </span>

            <?php if (! empty($certificate['transaction_hash'])): ?>

                <code class="hash-value">
                    <?= esc($certificate['transaction_hash']) ?>
                </code>

            <?php else: ?>

                <div class="detail-value">
                    Belum tersedia
                </div>

            <?php endif; ?>
        </div>

        <div class="detail-item">
            <span class="detail-label">
                Transaction Hash Pencabutan
            </span>

            <?php if (! empty($certificate['revocation_transaction_hash'])): ?>

                <code class="hash-value">
                    <?= esc($certificate['revocation_transaction_hash']) ?>
                </code>

            <?php else: ?>

                <div class="detail-value">
                    Belum ada transaksi pencabutan
                </div>

            <?php endif; ?>
        </div>

        <?php if (! empty($certificate['blockchain_error'])): ?>

            <div class="blockchain-error mt-3">
                <strong>Informasi kegagalan blockchain</strong><br>
                <?= esc($certificate['blockchain_error']) ?>
            </div>

        <?php endif; ?>

        <div class="security-note mt-4">
            <strong>Informasi Integritas Dokumen</strong><br>

            Hash SHA-256 dihasilkan dari file PDF yang disimpan oleh
            sistem. Setelah sertifikat tercatat di blockchain,
            hash tersebut dapat dibandingkan dengan hash dokumen
            yang tersimpan pada smart contract untuk memeriksa
            integritas sertifikat.
        </div>

        <!-- AKSI SERTIFIKAT -->
        <div class="action-area">

            <a
                href="<?= esc(site_url('admin/certificates/' . $certificateId . '/download'), 'attr') ?>"
                class="btn btn-outline-primary btn-sm px-3"
            >
                Download PDF
            </a>

            <?php if ($canEdit): ?>

                <a
                    href="<?= esc(site_url('admin/certificates/' . $certificateId . '/edit'), 'attr') ?>"
                    class="btn btn-outline-secondary btn-sm px-3"
                >
                    Edit Informasi
                </a>

            <?php endif; ?>

            <?php if ($canSync): ?>

                <form
                    action="<?= esc(site_url('admin/certificates/' . $certificateId . '/sync'), 'attr') ?>"
                    method="post"
                    onsubmit="return confirm('Sinkronkan sertifikat ini dengan blockchain?');"
                >
                    <?= csrf_field() ?>

                    <button
                        type="submit"
                        class="btn btn-success btn-sm px-3"
                    >
                        Sinkronkan Blockchain
                    </button>
                </form>

            <?php endif; ?>

            <?php if ($canRevoke): ?>

                <form
                    action="<?= esc(site_url('admin/certificates/' . $certificateId . '/revoke'), 'attr') ?>"
                    method="post"
                    onsubmit="return confirm('PERINGATAN: Pencabutan sertifikat akan dicatat secara permanen di blockchain dan tidak dapat dibatalkan. Apakah kamu yakin ingin melanjutkan?');"
                >
                    <?= csrf_field() ?>

                    <button
                        type="submit"
                        class="btn btn-danger btn-sm px-3"
                    >
                        Cabut Sertifikat
                    </button>
                </form>

            <?php endif; ?>

        </div>

    </section>

    <footer class="text-center text-secondary mt-4" style="font-size: 11px;">
        © 2026 CertiChain · Digital Certificate Verification System
    </footer>

</main>

<script>
    async function copyHash() {
        const hash = document
            .getElementById('fileHash')
            .textContent
            .trim();

        try {
            await navigator.clipboard.writeText(hash);

            alert('Hash SHA-256 berhasil disalin.');

        } catch (error) {
            alert(
                'Tidak dapat menyalin hash. Silakan salin secara manual.'
            );
        }
    }
</script>

</body>
</html>
