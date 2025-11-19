<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class BaseApiController extends ResourceController
{
    protected $format = 'json';

    protected function success($data, $code = 200)
    {
        return $this->respond([
            'status' => 'success',
            'data' => $data
        ], $code);
    }

    protected function error($message, $code = 400)
    {
        return $this->respond([
            'status' => 'error',
            'message' => $message
        ], $code);
    }
}
