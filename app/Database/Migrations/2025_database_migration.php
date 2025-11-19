<?php namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInitialTables extends Migration
{
    public function up()
    {
        // laptops
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'nama' => ['type'=>'VARCHAR','constraint'=>255],
            'kategori' => ['type'=>'VARCHAR','constraint'=>50],
            'harga' => ['type'=>'BIGINT','unsigned'=>true,'default'=>0],
            'spesifikasi' => ['type'=>'TEXT','null'=>true],
            'gambar' => ['type'=>'VARCHAR','constraint'=>512,'null'=>true],
            'created_at' => ['type'=>'TIMESTAMP','null'=>true,'default'=>null],
            'updated_at' => ['type'=>'TIMESTAMP','null'=>true,'default'=>null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('kategori');
        $this->forge->createTable('laptops', true);

        // admins
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'username' => ['type'=>'VARCHAR','constraint'=>100],
            'password_hash' => ['type'=>'VARCHAR','constraint'=>255],
            'fullname' => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'created_at' => ['type'=>'TIMESTAMP','null'=>true,'default'=>null],
            'updated_at' => ['type'=>'TIMESTAMP','null'=>true,'default'=>null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('admins', true);

        // api_keys
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'key' => ['type'=>'CHAR','constraint'=>64],
            'description' => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'is_active' => ['type'=>'TINYINT','constraint'=>1,'default'=>1],
            'created_at' => ['type'=>'TIMESTAMP','null'=>true,'default'=>null],
            'expires_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('is_active');
        $this->forge->addUniqueKey('key');
        $this->forge->createTable('api_keys', true);
    }

    public function down()
    {
        $this->forge->dropTable('api_keys', true);
        $this->forge->dropTable('admins', true);
        $this->forge->dropTable('laptops', true);
    }
}
