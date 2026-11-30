<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    /**
     * Registrasi pengguna baru.
     */
    public function register()
    {
        helper('form');

        if ($this->request->getMethod(true) !== 'POST') {
            return view('auth/register', [
                'validation' => null,
                'formData' => [
                    'nama'  => '',
                    'email' => '',
                ],
            ]);
        }

        $rules = [
            'nama' => [
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required'   => 'Nama lengkap wajib diisi.',
                    'min_length' => 'Nama minimal 3 karakter.',
                    'max_length' => 'Nama maksimal 100 karakter.',
                ],
            ],
            'email' => [
                'rules'  => 'required|valid_email|max_length[150]|is_unique[users.email]',
                'errors' => [
                    'required'    => 'Email wajib diisi.',
                    'valid_email' => 'Format email tidak valid.',
                    'is_unique'   => 'Email sudah terdaftar.',
                ],
            ],
            'password' => [
                'rules'  => 'required|min_length[8]|max_length[255]',
                'errors' => [
                    'required'   => 'Password wajib diisi.',
                    'min_length' => 'Password minimal 8 karakter.',
                ],
            ],
            'password_confirm' => [
                'rules'  => 'required|matches[password]',
                'errors' => [
                    'required' => 'Konfirmasi password wajib diisi.',
                    'matches'  => 'Konfirmasi password tidak cocok.',
                ],
            ],
        ];

        $formData = [
            'nama'  => trim((string) $this->request->getPost('nama')),
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
        ];

        if (! $this->validate($rules)) {
            return view('auth/register', [
                'validation' => $this->validator,
                'formData'  => $formData,
            ]);
        }

        $userModel = new UserModel();

        $userModel->insert([
            'nama'     => $formData['nama'],
            'email'    => $formData['email'],
            'password' => password_hash(
                (string) $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
        ]);

        return redirect()
            ->to('/login')
            ->with('success', 'Registrasi berhasil. Silakan login.');
    }

    /**
     * Login pengguna.
     */
    public function login()
    {
        helper('form');

        if ($this->request->getMethod() !== 'POST') {
            return view('auth/login', [
                'validation' => null,
                'error'      => null,
                'email'      => '',
            ]);
        }

        $rules = [
            'email' => 'required|valid_email|max_length[150]',
            'password' => 'required',
        ];

        $email = strtolower(
            trim((string) $this->request->getPost('email'))
        );

        if (! $this->validate($rules)) {
            return view('auth/login', [
                'validation' => $this->validator,
                'error'      => null,
                'email'      => $email,
            ]);
        }

        $userModel = new UserModel();

        $user = $userModel
            ->where('email', $email)
            ->first();

        $password = (string) $this->request->getPost('password');

        if (
            ! $user ||
            ! password_verify($password, $user['password'])
        ) {
            return view('auth/login', [
                'validation' => null,
                'error'      => 'Email atau password yang kamu masukkan salah.',
                'email'      => $email,
            ]);
        }

        // Regenerasi session untuk mencegah session fixation.
        session()->regenerate(true);

        session()->set([
            'user_id'    => $user['id'],
            'user_name'  => $user['nama'],
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
            'isLoggedIn' => true,
        ]);

        if ($user['role'] === 'admin') {
            return redirect()->to('/admin/dashboard');
        }

        return redirect()->to('/dashboard');
    }

    /**
     * Logout pengguna.
     */
    public function logout()
    {
        session()->destroy();

        return redirect()
            ->to('/login')
            ->with('success', 'Kamu berhasil logout.');
    }
}
