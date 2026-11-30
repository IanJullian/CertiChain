<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi | CertiChain</title>
    <link rel="stylesheet" href="/assets/css/auth.css">
</head>
<body>

<div class="auth-wrapper">

    <section class="auth-visual">
        <a href="/" class="brand">
            <span class="brand-mark">⛓</span>
            CertiChain
        </a>

        <div class="visual-content">
            <span class="eyebrow">Digital Certificate Security</span>

            <h1>Kepercayaan dalam setiap sertifikat.</h1>

            <p>
                Bergabung dengan CertiChain untuk mengelola dan
                memverifikasi keaslian sertifikat digital menggunakan
                teknologi blockchain.
            </p>

            <div class="visual-features">
                <div class="visual-feature">
                    <span class="feature-icon">🔐</span>
                    Perlindungan data dan keamanan akun
                </div>
                <div class="visual-feature">
                    <span class="feature-icon">⛓</span>
                    Teknologi blockchain yang transparan
                </div>
                <div class="visual-feature">
                    <span class="feature-icon">✓</span>
                    Verifikasi sertifikat lebih terpercaya
                </div>
            </div>
        </div>

        <div class="visual-footer">
            © 2026 CertiChain. Digital Certificate Verification System.
        </div>
    </section>

    <main class="auth-content">
        <div class="auth-card">

            <div class="auth-heading">
                <h2>Buat Akun Baru</h2>
                <p>Lengkapi informasi berikut untuk membuat akun CertiChain.</p>
            </div>

            <?php if (isset($validation) && $validation->getErrors()): ?>
                <div class="alert alert-danger">
                    Terdapat kesalahan pada formulir. Silakan periksa kembali.
                </div>
            <?php endif; ?>

            <form action="/register" method="POST">

                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        class="form-control"
                        placeholder="Masukkan nama lengkap"
                        value="<?= esc($formData['nama'] ?? '') ?>"
                        maxlength="100"
                        autocomplete="name"
                        required
                    >
                    <?php if (isset($validation) && $validation->hasError('nama')): ?>
                        <span class="field-error">
                            <?= esc($validation->getError('nama')) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="nama@email.com"
                        value="<?= esc($formData['email'] ?? '') ?>"
                        maxlength="150"
                        autocomplete="email"
                        required
                    >
                    <?php if (isset($validation) && $validation->hasError('email')): ?>
                        <span class="field-error">
                            <?= esc($validation->getError('email')) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                    <?php if (isset($validation) && $validation->hasError('password')): ?>
                        <span class="field-error">
                            <?= esc($validation->getError('password')) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="password_confirm">Konfirmasi Password</label>
                    <input
                        type="password"
                        id="password_confirm"
                        name="password_confirm"
                        class="form-control"
                        placeholder="Ulangi password"
                        autocomplete="new-password"
                        required
                    >
                    <?php if (isset($validation) && $validation->hasError('password_confirm')): ?>
                        <span class="field-error">
                            <?= esc($validation->getError('password_confirm')) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn-primary">
                    Buat Akun Sekarang →
                </button>

            </form>

            <div class="security-note">
                🔐 Password kamu akan disimpan menggunakan mekanisme
                hashing, bukan dalam bentuk teks biasa.
            </div>

            <div class="auth-switch">
                Sudah memiliki akun?
                <a href="/login">Masuk sekarang</a>
            </div>

        </div>
    </main>

</div>

</body>
</html>
