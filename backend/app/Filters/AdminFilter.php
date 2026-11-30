<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    /**
     * Memastikan pengguna sudah login dan memiliki role admin.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        $isLoggedIn = $session->get('isLoggedIn');
        $userId = $session->get('user_id');
        $userRole = $session->get('user_role');

        // Pengguna yang belum login diarahkan ke halaman login.
        if (! $isLoggedIn || ! $userId) {
            return redirect()
                ->to('/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Pengguna biasa tidak boleh mengakses halaman admin.
        if ($userRole !== 'admin') {
            return redirect()
                ->to('/dashboard')
                ->with('error', 'Kamu tidak memiliki akses administrator.');
        }
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Tidak ada proses tambahan.
    }
}
