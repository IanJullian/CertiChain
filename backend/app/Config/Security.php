<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Security extends BaseConfig
{
    /**
     * CSRF Protection Method.
     *
     * Menggunakan session-based CSRF protection
     * karena aplikasi menggunakan session untuk autentikasi.
     */
    public string $csrfProtection = 'session';

    /**
     * Token randomization.
     */
    public bool $tokenRandomize = false;

    /**
     * CSRF Token Name.
     */
    public string $tokenName = 'csrf_test_name';

    /**
     * CSRF Header Name.
     */
    public string $headerName = 'X-CSRF-TOKEN';

    /**
     * Cookie Name.
     * Tidak digunakan ketika metode session aktif.
     */
    public string $cookieName = 'csrf_cookie_name';

    /**
     * CSRF token expiration dalam detik.
     */
    public int $expires = 7200;

    /**
     * Regenerasi token setelah setiap submission.
     */
    public bool $regenerate = true;

    /**
     * Redirect saat CSRF validation gagal di production.
     */
    public bool $redirect = (ENVIRONMENT === 'production');
}
