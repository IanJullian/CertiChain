<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CertiChain</title>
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
            <span class="eyebrow">Secure Digital Verification</span>

            <h1>Verifikasi keaslian. Bangun kepercayaan.</h1>

            <p>
                Kelola sertifikat digital dengan aman melalui
                sistem pencatatan dan verifikasi berbasis blockchain.
            </p>

            <div class="visual-features">
                <div class="visual-feature">
                    <span class="feature-icon">🔐</span>
                    Sistem autentikasi yang aman
                </div>
                <div class="visual-feature">
                    <span class="feature-icon">⛓</span>
                    Pencatatan hash berbasis blockchain
                </div>
                <div class="visual-feature">
                    <span class="feature-icon">✓</span>
                    Integritas dokumen terjaga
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
                <h2>Selamat Datang!</h2>
                <p>Masuk ke akun CertiChain untuk melanjutkan.</p>
            </div>

            <?php if ($success = session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= esc($success) ?>
                </div>
            <?php endif; ?>

            <?php if (! empty($error)): ?>
                <div class="alert alert-danger">
                    <?= esc($error) ?>
                </div>
            <?php endif; ?>

            <form action="/login" method="POST">

                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="nama@email.com"
                        value="<?= esc($email ?? '') ?>"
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
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                    <?php if (isset($validation) && $validation->hasError('password')): ?>
                        <span class="field-error">
                            <?= esc($validation->getError('password')) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn-primary">
                    Masuk ke CertiChain →
                </button>

            </form>

            <div class="security-note">
                🔐 Akses akun dilindungi dengan autentikasi dan
                pengelolaan session.
            </div>

            <div class="auth-switch">
                Belum memiliki akun?
                <a href="/register">Daftar sekarang</a>
            </div>

        </div>
    </main>

</div>

</body>
</html>
