<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProdukSeeder extends Seeder
{
// app/Database/Seeds/ProdukSeeder.php
public function run() {
    $data = [
        ['nama' => 'Laptop', 'harga' => 10000000, 'stok' => 10],
        ['nama' => 'Mouse',  'harga' => 150000,   'stok' => 50],
    ];
    $this->db->table('produk')->insertBatch($data);
}

}
