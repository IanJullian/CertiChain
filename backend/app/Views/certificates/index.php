<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Sertifikat | CertiChain</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f5f7fb;
            color: #172554;
            font-family: 'Segoe UI', sans-serif;
        }

        .main-content {
            width: 100%;
            max-width: 1440px;
            min-height: 100vh;
            margin: 0 auto;
            padding: 32px clamp(20px, 3vw, 40px);
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        .topbar-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .topbar h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
        }

        .topbar p {
            margin: 7px 0 0;
            color: #64748b;
            font-size: 13px;
        }

        .btn-primary {
            background: #2563eb;
            border-color: #2563eb;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            border-color: #1d4ed8;
        }

        .content-card {
            padding: 24px;
            border: 1px solid #e9edf5;
            border-radius: 13px;
            background: white;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .04);
        }

        .search-box {
            max-width: 320px;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .table {
            vertical-align: middle;
        }

        .table thead th {
            padding: 15px 12px;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 12px;
            color: #334155;
            font-size: 12px;
        }

        .certificate-code {
            color: #1d4ed8;
            font-weight: 700;
        }

        .badge-status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .status-revoked {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-confirmed {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-failed {
            background: #fee2e2;
            color: #b91c1c;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        .action-buttons form {
            margin: 0;
        }

        .action-buttons .btn {
            white-space: nowrap;
        }

        .empty-state {
            padding: 55px 15px;
            color: #64748b;
            text-align: center;
        }

        .empty-state .icon {
            margin-bottom: 13px;
            font-size: 42px;
        }

        .empty-state h3 {
            color: #334155;
            font-size: 16px;
            font-weight: 700;
        }

        .empty-state p {
            margin-bottom: 20px;
            font-size: 12px;
        }

        @media (max-width: 850px) {
            .main-content {
                width: 100%;
                margin: 0 auto;
                padding: 24px 16px;
            }
        }

        @media (max-width: 600px) {
            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .topbar .btn {
                flex: 1 1 100%;
            }

            .content-card {
                padding: 15px;
            }

            .topbar-actions {
                width: 100%;
            }

            .search-box {
                max-width: 100%;
            }
        }
    </style>

    <link rel="stylesheet" href="/assets/css/app.css">
</head>

<body>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Kelola Sertifikat</h1>
            <p>Kelola penerbitan dan data sertifikat digital CertiChain.</p>
        </div>

        <div class="topbar-actions">
            <a
                href="<?= esc(site_url('admin/dashboard'), 'attr') ?>"
                class="btn btn-outline-secondary btn-sm px-3 py-2"
            >
                ← Dashboard Admin
            </a>

            <a
                href="<?= esc(site_url('admin/certificates/create'), 'attr') ?>"
                class="btn btn-primary btn-sm px-3 py-2"
            >
                + Terbitkan Sertifikat
            </a>
        </div>
    </header>

    <?php if ($success = session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error = session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc($error) ?>
        </div>
    <?php endif; ?>

    <section class="content-card">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="fs-6 fw-bold mb-1">Daftar Sertifikat</h2>

                <p class="text-secondary mb-0" style="font-size: 12px;">
                    Seluruh sertifikat yang diterbitkan melalui sistem.
                </p>
            </div>

            <div class="search-box">
                <input
                    type="search"
                    id="searchCertificate"
                    class="form-control form-control-sm"
                    placeholder="Cari kode atau nama penerima..."
                    autocomplete="off"
                >
            </div>
        </div>

        <?php if (! empty($certificates)): ?>

            <div class="table-responsive">

                <table class="table table-hover" id="certificateTable">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Sertifikat</th>
                            <th>Penerima</th>
                            <th>Nama Kegiatan</th>
                            <th>Tanggal Terbit</th>
                            <th>Status</th>
                            <th>Blockchain</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($certificates as $index => $certificate): ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <span class="certificate-code">
                                        <?= esc($certificate['certificate_code']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= esc($certificate['recipient_name']) ?>
                                </td>

                                <td>
                                    <?= esc($certificate['certificate_title']) ?>
                                </td>

                                <td>
                                    <?= esc($certificate['issue_date']) ?>
                                </td>

                                <td>
                                    <?php if ($certificate['certificate_status'] === 'active'): ?>

                                        <span class="badge-status status-active">
                                            Aktif
                                        </span>

                                    <?php else: ?>

                                        <span class="badge-status status-revoked">
                                            Dicabut
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if ($certificate['blockchain_status'] === 'confirmed'): ?>

                                        <span class="badge-status status-confirmed">
                                            Tercatat
                                        </span>

                                    <?php elseif ($certificate['blockchain_status'] === 'failed'): ?>

                                        <span
                                            class="badge-status status-failed"
                                            title="<?= esc($certificate['blockchain_error'] ?? '', 'attr') ?>"
                                        >
                                            Gagal
                                        </span>

                                    <?php else: ?>

                                        <span class="badge-status status-pending">
                                            Menunggu
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a
                                            href="<?= esc(site_url('admin/certificates/' . (int) $certificate['id']), 'attr') ?>"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Lihat detail sertifikat"
                                        >
                                            Detail
                                        </a>

                                        <?php if (
                                            $certificate['blockchain_status'] !== 'confirmed'
                                            && $certificate['certificate_status'] !== 'revoked'
                                        ): ?>

                                            <a
                                                href="<?= esc(site_url('admin/certificates/' . (int) $certificate['id'] . '/edit'), 'attr') ?>"
                                                class="btn btn-sm btn-outline-secondary"
                                                title="Edit sertifikat"
                                            >
                                                Edit
                                            </a>

                                        <?php endif; ?>

                                        <?php if (
                                            in_array(
                                                $certificate['blockchain_status'],
                                                ['pending', 'failed'],
                                                true
                                            )
                                            && $certificate['certificate_status'] !== 'revoked'
                                        ): ?>

                                            <form
                                                action="<?= esc(site_url('admin/certificates/' . (int) $certificate['id'] . '/sync'), 'attr') ?>"
                                                method="post"
                                                onsubmit="return confirm('Sinkronkan sertifikat ini dengan blockchain?');"
                                            >
                                                <?= csrf_field() ?>

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-success"
                                                    title="Sinkronisasi sertifikat ke blockchain"
                                                >
                                                    Sinkronkan
                                                </button>
                                            </form>

                                        <?php endif; ?>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="empty-state">
                <div class="icon">📄</div>

                <h3>Belum Ada Sertifikat</h3>

                <p>
                    Belum ada sertifikat yang diterbitkan.
                    Mulai dengan membuat sertifikat digital pertama.
                </p>

                <a
                    href="<?= esc(site_url('admin/certificates/create'), 'attr') ?>"
                    class="btn btn-primary btn-sm px-4"
                >
                    Terbitkan Sertifikat Pertama
                </a>
            </div>

        <?php endif; ?>

    </section>

    <footer class="text-center text-secondary mt-4" style="font-size: 11px;">
        © 2026 CertiChain · Digital Certificate Verification System
    </footer>

</main>

<script>
    const searchInput = document.getElementById('searchCertificate');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const keyword = this.value.toLowerCase();

            const rows = document.querySelectorAll(
                '#certificateTable tbody tr'
            );

            rows.forEach(function (row) {
                const text = row.textContent.toLowerCase();

                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    }
</script>

</body>
</html>
