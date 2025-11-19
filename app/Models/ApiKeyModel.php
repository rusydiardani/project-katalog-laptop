<?php

namespace App\Models;

use CodeIgniter\Model;

class ApiKeyModel extends Model
{
    protected $table = 'api_keys';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'key',
        'description',
        'is_active',
        'expires_at',
    ];

    protected $useTimestamps = true;

    // cek apakah API key valid & aktif
    public function isValidKey($key)
    {
        return $this->where('key', $key)
                    ->where('is_active', 1)
                    ->first();
    }
}
