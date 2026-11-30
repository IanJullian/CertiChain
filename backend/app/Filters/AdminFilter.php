<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    /**
     * Memastikan hanya administrator yang dapat mengakses halaman admin.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        $isLoggedIn = $session->get('isLoggedIn');
        $userId = $session->get('user_id');

        // Memeriksa autentikasi.
        if ($isLoggedIn !== true || empty($userId)) {
            return redirect()
                ->to('/login')
                ->with(
                    'error',
                    'Silakan login terlebih dahulu.'
                );
        }

        // Memeriksa role terbaru langsung dari database.
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (! $user) {
            $session->destroy();

            return redirect()
                ->to('/login')
                ->with(
                    'error',
                    'Sesi akun tidak valid. Silakan login kembali.'
                );
        }

        // Sinkronisasi informasi akun dengan session.
        $session->set([
            'user_name' => $user['nama'],
            'user_email' => $user['email'],
            'user_role' => $user['role'],
        ]);

        // Menolak pengguna yang bukan administrator.
        if ($user['role'] !== 'admin') {
            return redirect()
                ->to('/dashboard')
                ->with(
                    'error',
                    'Kamu tidak memiliki akses administrator.'
                );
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
