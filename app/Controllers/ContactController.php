<?php

namespace App\Controllers;

use App\Models\ContactModel;
use CodeIgniter\RESTful\ResourceController;

class ContactController extends ResourceController
{
    public function create()
    {
        $data = $this->request->getJSON(true);

        // Validasi sederhana
        if (empty($data['first_name']) || empty($data['email']) || empty($data['message'])) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Nama depan, email, dan pesan wajib diisi.'
            ], 400);
        }

        $model = new ContactModel();
        $model->insert($data);

        return $this->respond([
            'status' => 'success',
            'message' => 'Pesan berhasil dikirim.'
        ], 201);
    }
}
