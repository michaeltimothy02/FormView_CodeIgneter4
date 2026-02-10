<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class OrdersSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'user_id' => 1,
                'product_id' => 1,
                'payment_id' => 1,
                'quantity' => 1,
                'total_price' => 12000000,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id' => 2,
                'product_id' => 2,
                'payment_id' => 2,
                'quantity' => 2,
                'total_price' => 700000,
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('orders')->insertBatch($data);
    }
}
