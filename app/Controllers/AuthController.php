<?php

namespace App\Controllers;

use App\Models\AdminModel;

class AuthController extends BaseApiController
{
    public function login()
    {
        $input = $this->request->getJSON(true);

        if (!$input || empty($input['username']) || empty($input['password'])) {
            return $this->error("Username dan password wajib diisi.", 400);
        }

        $adminModel = new AdminModel();
        $admin = $adminModel->where('username', $input['username'])->first();

        if (!$admin) {
            return $this->error("Username atau password salah.", 401);
        }

        if (!password_verify($input['password'], $admin['password_hash'])) {
            return $this->error("Username atau password salah.", 401);
        }

        // generate token random (32b hex)
        $token = bin2hex(random_bytes(32));

        // simpan ke DB
        $adminModel->update($admin['id'], ['token' => $token]);

        return $this->success([
            'message' => 'Login berhasil.',
            'token' => $token,
            'admin' => [
                'id' => $admin['id'],
                'username' => $admin['username'],
                'fullname' => $admin['fullname'] ?? ''
            ]
        ]);
    }
}
