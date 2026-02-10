<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'category_name' => 'Elektronik',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'category_name' => 'Fashion',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('categories')->insertBatch($data);
    }
}
