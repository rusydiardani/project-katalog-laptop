<?php

namespace App\Filters;

use App\Models\AdminModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Config\Services;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $auth = $request->getHeaderLine('Authorization');

        if (!$auth || !str_starts_with($auth, 'Bearer ')) {
            return Services::response()
                ->setJSON([
                    'status' => 'error',
                    'message' => 'Missing or invalid authorization header.'
                ])
                ->setStatusCode(401);
        }

        $token = trim(str_replace('Bearer', '', $auth));

        $adminModel = new AdminModel();
        $admin = $adminModel->where('token', $token)->first();

        if (!$admin) {
            return Services::response()
                ->setJSON([
                    'status' => 'error',
                    'message' => 'Invalid or expired token.'
                ])
                ->setStatusCode(401);
        }

        // Simpan data admin ke request (optional)
        $request->admin = $admin;

        return;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
