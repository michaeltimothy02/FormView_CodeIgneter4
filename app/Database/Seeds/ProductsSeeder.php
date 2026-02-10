<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'category_id' => 1,
                'product_name' => 'Laptop',
                'price' => 12000000,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'category_id' => 2,
                'product_name' => 'Jaket',
                'price' => 350000,
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('products')->insertBatch($data);
    }
}
