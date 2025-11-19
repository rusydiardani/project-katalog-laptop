<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\LaptopModel;

class LaptopApi extends ResourceController
{
    protected $modelName = 'App\Models\LaptopModel';
    protected $format = 'json';

    public function index()
    {
        $model = new LaptopModel();
        $request = service('request');
        $keyword = $request->getGet('search');
        $kategori = $request->getGet('kategori');
        $brand = $request->getGet('brand');

        if ($keyword) {
            $model->search($keyword);
        }

        if ($kategori) {
            $model->where('kategori', $kategori);
        }

        if ($brand) {
            $model->where('brand', $brand);
        }

        $laptops = $model->findAll();

        return $this->respond([
            'status' => 'success',
            'data' => $laptops
        ]);
    }

    public function show($id = null)
    {
        $laptop = $this->model->find($id);

        if (!$laptop) {
            return $this->failNotFound('Laptop tidak ditemukan');
        }

        return $this->respond([
            'status' => 'success',
            'data' => $laptop
        ]);
    }

    public function create()
    {
        // Get JSON input
        $request = service('request');
        $json = $request->getJSON(true); // true = return as array
        
        if (!$json) {
            return $this->fail('Invalid JSON format');
        }

        $rules = [
            'nama' => 'required|min_length[3]',
            'kategori' => 'required',
            'harga' => 'required|numeric'
        ];

        if (!$this->validate($rules, $json)) {
            return $this->fail($this->validator->getErrors());
        }

        $data = [
            'nama' => $json['nama'] ?? '',
            'brand' => $json['brand'] ?? '',
            'kategori' => $json['kategori'] ?? '',
            'harga' => $json['harga'] ?? 0,
            'spesifikasi' => $json['spesifikasi'] ?? '',
            'gambar' => $json['gambar'] ?? ''
        ];

        $this->model->insert($data);

        return $this->respondCreated([
            'status' => 'success',
            'message' => 'Laptop berhasil ditambahkan',
            'data' => $data
        ]);
    }

    public function update($id = null)
    {
        $laptop = $this->model->find($id);

        if (!$laptop) {
            return $this->failNotFound('Laptop tidak ditemukan');
        }

        // Get JSON input
        $request = service('request');
        $json = $request->getJSON(true); // true = return as array
        
        if (!$json) {
            return $this->fail('Invalid JSON format');
        }

        // Only update fields that are provided
        $data = [];
        if (isset($json['nama'])) $data['nama'] = $json['nama'];
        if (isset($json['brand'])) $data['brand'] = $json['brand'];
        if (isset($json['kategori'])) $data['kategori'] = $json['kategori'];
        if (isset($json['harga'])) $data['harga'] = $json['harga'];
        if (isset($json['spesifikasi'])) $data['spesifikasi'] = $json['spesifikasi'];
        if (isset($json['gambar'])) $data['gambar'] = $json['gambar'];

        $this->model->update($id, $data);

        return $this->respond([
            'status' => 'success',
            'message' => 'Laptop berhasil diupdate'
        ]);
    }

    public function delete($id = null)
    {
        $laptop = $this->model->find($id);

        if (!$laptop) {
            return $this->failNotFound('Laptop tidak ditemukan');
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'status' => 'success',
            'message' => 'Laptop berhasil dihapus'
        ]);
    }
}
