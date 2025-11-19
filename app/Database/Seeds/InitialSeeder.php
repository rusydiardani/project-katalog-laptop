<?php namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        // laptops
        $data = [
            [
                'nama'=>'ROG Strix G15',
                'kategori'=>'gaming',
                'harga'=>22000000,
                'spesifikasi'=>'Ryzen 7, RTX 3060, 16GB RAM, 512GB SSD',
                'gambar'=>'/images/rog_strix_g15.jpg'
            ],
            [
                'nama'=>'Dell XPS 13',
                'kategori'=>'slim',
                'harga'=>18500000,
                'spesifikasi'=>'Intel i7, Intel Iris Xe, 16GB RAM, 512GB SSD',
                'gambar'=>'/images/dell_xps13.jpg'
            ],
            [
                'nama'=>'Lenovo ThinkPad T14s',
                'kategori'=>'working',
                'harga'=>20000000,
                'spesifikasi'=>'Intel i5, 16GB RAM, 512GB SSD, Fingerprint',
                'gambar'=>'/images/thinkpad_t14s.jpg'
            ],
        ];
        $this->db->table('laptops')->insertBatch($data);

        // admin (generate password_hash via code, contoh diisi manual)
        $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
        $this->db->table('admins')->insert([
            'username'=>'admin',
            'password_hash'=>$passwordHash,
            'fullname'=>'Administrator'
        ]);

        // api key
        $apiKey = bin2hex(random_bytes(32));
        $this->db->table('api_keys')->insert([
            'key' => $apiKey,
            'description' => 'Default dev key',
            'is_active' => 1
        ]);

        // show key to console (optional)
        echo "SEED API KEY: {$apiKey}\n";
    }
}
