<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Memeriksa autentikasi sebelum pengguna mengakses halaman.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        $isLoggedIn = $session->get('isLoggedIn');
        $userId = $session->get('user_id');

        if (! $isLoggedIn || ! $userId) {
            return redirect()
                ->to('/login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
        }
    }

    /**
     * Tidak memerlukan pemrosesan setelah halaman ditampilkan.
     */
    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Tidak ada proses tambahan.
    }
}
