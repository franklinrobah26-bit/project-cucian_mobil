<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            return redirect()->to(base_url('dashboard'));
        }
        return view('auth/login');
    }

    public function process()
    {
        $userModel = new UserModel();
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return redirect()->to(base_url('login'))->with('error', 'Username dan password wajib diisi.');
        }

        $user = $userModel->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            // Ganti ID session setelah login (mencegah session fixation)
            session()->regenerate();
            session()->set([
                'user_id'   => $user['id'],
                'username'  => $user['username'],
                'role'      => $user['role'],
                'logged_in' => true,
            ]);

            if ($user['role'] === 'kasir') {
                return redirect()->to(base_url('pembayaran'))->with('success', 'Selamat Datang, Kasir!');
            }
            return redirect()->to(base_url('dashboard'))->with('success', 'Selamat Datang ' . $user['username']);
        }

        return redirect()->to(base_url('login'))->with('error', 'Username atau Password salah!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'))->with('success', 'Berhasil logout.');
    }
}
