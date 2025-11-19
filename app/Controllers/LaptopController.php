<?php

namespace App\Controllers;

use App\Models\LaptopModel;

class LaptopController extends BaseApiController
{
    protected $laptop;

    public function __construct()
    {
        $this->laptop = new LaptopModel();
    }

    // GET /api/laptops?kategori=gaming
   public function index()
{
    $model = new LaptopModel();

    $params = [
        'search'     => $this->request->getGet('search'),
        'kategori'   => $this->request->getGet('kategori'),
        'brand'      => $this->request->getGet('brand'),
        'price_min'  => $this->request->getGet('price_min'),
        'price_max'  => $this->request->getGet('price_max'),
        'ram'        => $this->request->getGet('ram'),
        'processor'  => $this->request->getGet('processor'),
    ];

    // SEARCH
    if (!empty($params['search'])) {
        $data = $model->search($params['search'])->findAll();
        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $data
        ]);
    }

    // FILTER (brand, harga, ram, processor, kategori)
    if (
        !empty($params['brand']) ||
        !empty($params['price_min']) ||
        !empty($params['price_max']) ||
        !empty($params['ram']) ||
        !empty($params['processor']) ||
        !empty($params['kategori'])
    ) {
        if (!empty($params['kategori'])) {
            $model->where('kategori', $params['kategori']);
        }

        $data = $model->filter($params)->findAll();

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $data
        ]);
    }

    // DEFAULT
    $data = $model->findAll();

    return $this->response->setJSON([
        'status' => 'success',
        'data'   => $data
    ]);
}


    // GET /api/laptops/{id}
    public function show($id = null)
    {
        $data = $this->laptop->find($id);

        if (!$data) {
            return $this->error("Laptop tidak ditemukan.", 404);
        }

        return $this->success($data);
    }

    // POST /api/admin/laptops
    public function create()
    {
        $input = $this->request->getJSON(true);

        if (!$input) {
            return $this->error("Request must be JSON.", 400);
        }

        if (empty($input['nama']) || empty($input['kategori'])) {
            return $this->error("Nama dan kategori wajib diisi.");
        }

        $this->laptop->insert($input);

        return $this->success($input, 201);
    }

    // PUT /api/admin/laptops/{id}
    public function update($id = null)
    {
        $data = $this->laptop->find($id);

        if (!$data) {
            return $this->error("Laptop tidak ditemukan.", 404);
        }

        $input = $this->request->getJSON(true);

        $this->laptop->update($id, $input);

        return $this->success([
            'id' => $id,
            'updated' => $input
        ]);
    }

    // DELETE /api/admin/laptops/{id}
    public function delete($id = null)
    {
        $data = $this->laptop->find($id);

        if (!$data) {
            return $this->error("Laptop tidak ditemukan.", 404);
        }

        $this->laptop->delete($id);

        return $this->success("Laptop berhasil dihapus.");
    }

public function related($id)
{
    $model = new LaptopModel();

    // Ambil detail laptop dulu
    $laptop = $model->find($id);

    if (!$laptop) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Laptop tidak ditemukan.'
        ])->setStatusCode(404);
    }

    // Ambil kategori laptop yang dimaksud
    $kategori = $laptop['kategori'];

    // Ambil related produk
    $related = $model->getRelated($id, $kategori);

    return $this->response->setJSON([
        'status' => 'success',
        'data' => $related
    ]);
}

}
