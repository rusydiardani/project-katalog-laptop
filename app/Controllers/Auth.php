<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        // Jika sudah login, redirect ke admin
        if (session()->get('admin_logged_in')) {
            return redirect()->to('/admin');
        }

        $data = [
            'title' => 'Login Admin'
        ];

        return view('auth/login', $data);
    }

    public function authenticate()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Validasi input
        if (empty($username) || empty($password)) {
            return redirect()->back()->with('error', 'Username dan password harus diisi!');
        }

        // Cek kredensial (hardcoded untuk keamanan sederhana)
        if ($username === 'admin' && $password === 'admin123') {
            // Set session
            session()->set([
                'admin_logged_in' => true,
                'admin_username' => $username
            ]);

            return redirect()->to('/admin')->with('success', 'Login berhasil! Selamat datang, Admin.');
        } else {
            return redirect()->back()->with('error', 'Username atau password salah!');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Logout berhasil!');
    }
}
