<?php

namespace App\Controllers;

use App\Models\LaptopModel;

class Admin extends BaseController
{
    protected $laptopModel;

    public function __construct()
    {
        $this->laptopModel = new LaptopModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Admin - Kelola Laptop',
            'laptops' => $this->laptopModel->findAll()
        ];

        return view('admin/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Laptop Baru'
        ];

        return view('admin/create', $data);
    }

    public function store()
    {
        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'nama' => 'required|min_length[3]',
            'kategori' => 'required',
            'harga' => 'required|numeric',
            'gambar' => 'uploaded[gambar]|max_size[gambar,2048]|is_image[gambar]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Handle upload gambar
        $gambar = $this->request->getFile('gambar');
        $gambarName = '';

        if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
            $gambarName = $gambar->getRandomName();
            $gambar->move('uploads/laptops', $gambarName);
        }

        $data = [
            'nama' => $this->request->getPost('nama'),
            'brand' => $this->request->getPost('brand'),
            'kategori' => $this->request->getPost('kategori'),
            'harga' => $this->request->getPost('harga'),
            'spesifikasi' => $this->request->getPost('spesifikasi'),
            'gambar' => $gambarName ? '/uploads/laptops/' . $gambarName : ''
        ];

        $this->laptopModel->insert($data);

        return redirect()->to('/admin')->with('success', 'Laptop berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $laptop = $this->laptopModel->find($id);

        if (!$laptop) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Laptop',
            'laptop' => $laptop
        ];

        return view('admin/edit', $data);
    }

    public function update($id)
    {
        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'nama' => 'required|min_length[3]',
            'kategori' => 'required',
            'harga' => 'required|numeric',
            'gambar' => 'max_size[gambar,2048]|is_image[gambar]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'nama' => $this->request->getPost('nama'),
            'brand' => $this->request->getPost('brand'),
            'kategori' => $this->request->getPost('kategori'),
            'harga' => $this->request->getPost('harga'),
            'spesifikasi' => $this->request->getPost('spesifikasi')
        ];

        // Handle upload gambar baru (opsional)
        $gambar = $this->request->getFile('gambar');
        
        if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
            // Hapus gambar lama jika ada
            $oldLaptop = $this->laptopModel->find($id);
            if (!empty($oldLaptop['gambar'])) {
                $oldPath = FCPATH . $oldLaptop['gambar'];
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // Upload gambar baru
            $gambarName = $gambar->getRandomName();
            $gambar->move('uploads/laptops', $gambarName);
            $data['gambar'] = '/uploads/laptops/' . $gambarName;
        }

        $this->laptopModel->update($id, $data);

        return redirect()->to('/admin')->with('success', 'Laptop berhasil diupdate!');
    }

    public function delete($id)
    {
        // Hapus gambar jika ada
        $laptop = $this->laptopModel->find($id);
        if (!empty($laptop['gambar'])) {
            $imagePath = FCPATH . $laptop['gambar'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $this->laptopModel->delete($id);
        return redirect()->to('/admin')->with('success', 'Laptop berhasil dihapus!');
    }
}
