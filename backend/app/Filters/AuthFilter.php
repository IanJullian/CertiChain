<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Memastikan pengguna telah login dan akunnya masih terdaftar.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        $isLoggedIn = $session->get('isLoggedIn');
        $userId = $session->get('user_id');

        if ($isLoggedIn !== true || empty($userId)) {
            return redirect()
                ->to('/login')
                ->with(
                    'error',
                    'Silakan login terlebih dahulu untuk mengakses halaman tersebut.'
                );
        }

        // Memeriksa kembali keberadaan akun di database.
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

        // Memperbarui informasi session berdasarkan data database.
        $session->set([
            'user_name' => $user['nama'],
            'user_email' => $user['email'],
            'user_role' => $user['role'],
        ]);
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Tidak ada proses tambahan.
    }
}
