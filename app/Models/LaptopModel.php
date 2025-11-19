<?php

namespace App\Models;

use CodeIgniter\Model;

class LaptopModel extends Model
{
    protected $table = 'laptops';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama',
        'kategori',
        'harga',
        'spesifikasi',
        'gambar',
        'brand'
    ];

    public function search($keyword)
    {
        return $this->like('nama', $keyword)
            ->orLike('brand', $keyword)
            ->orLike('kategori', $keyword)
            ->orLike('spesifikasi', $keyword);
    }
    public function filter($params)
    {
        if (!empty($params['brand'])) {
            $this->where('brand', $params['brand']);
        }

        if (!empty($params['price_min'])) {
            $this->where('harga >=', $params['price_min']);
        }

        if (!empty($params['price_max'])) {
            $this->where('harga <=', $params['price_max']);
        }

        if (!empty($params['ram'])) {
            $this->like('spesifikasi', $params['ram']);
        }

        if (!empty($params['processor'])) {
            $this->like('spesifikasi', $params['processor']);
        }

        return $this;
    }
    public function getRelated($id, $kategori, $limit = 4)
    {
        return $this->where('LOWER(kategori)', strtolower($kategori))
            ->where('id !=', $id)
            ->limit($limit)
            ->findAll();
    }



    protected $useTimestamps = true; // created_at & updated_at
}
