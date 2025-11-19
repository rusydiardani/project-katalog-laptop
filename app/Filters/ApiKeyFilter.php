<?php

namespace App\Filters;

use App\Models\ApiKeyModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Config\Services;

class ApiKeyFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $key = $request->getHeaderLine('X-API-KEY');

        if (!$key) {
            return Services::response()
                ->setJSON([
                    'status' => 'error',
                    'message' => 'API Key missing.'
                ])
                ->setStatusCode(401);
        }

        $apiKeyModel = new ApiKeyModel();
        $valid = $apiKeyModel->isValidKey($key);

        if (!$valid) {
            return Services::response()
                ->setJSON([
                    'status' => 'error',
                    'message' => 'Invalid API Key.'
                ])
                ->setStatusCode(401);
        }

        // valid, lanjut bos
        return;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // ga perlu apa2
    }
}
