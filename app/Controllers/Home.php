<?php

namespace App\Controllers;

use App\Models\LaptopModel;

class Home extends BaseController
{
    protected $laptopModel;

    public function __construct()
    {
        $this->laptopModel = new LaptopModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('search');
        $kategori = $this->request->getGet('kategori');
        $brand = $this->request->getGet('brand');

        $query = $this->laptopModel;

        if ($keyword) {
            $query->search($keyword);
        }

        if ($kategori) {
            // Case-insensitive filter untuk kategori
            $query->where('LOWER(kategori)', strtolower($kategori));
        }

        if ($brand) {
            // Case-insensitive filter untuk brand
            $query->where('LOWER(brand)', strtolower($brand));
        }

        $data = [
            'title' => 'Katalog Laptop',
            'laptops' => $query->findAll(),
            'keyword' => $keyword,
            'kategori' => $kategori,
            'brand' => $brand
        ];

        return view('home', $data);
    }

    public function detail($id)
    {
        $laptop = $this->laptopModel->find($id);

        if (!$laptop) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $related = $this->laptopModel->getRelated($id, $laptop['kategori']);

        $data = [
            'title' => $laptop['nama'],
            'laptop' => $laptop,
            'related' => $related
        ];

        return view('detail', $data);
    }
}
