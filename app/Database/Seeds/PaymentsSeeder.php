<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PaymentsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'payment_method' => 'Transfer Bank',
                'payment_status' => 'Paid',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'payment_method' => 'COD',
                'payment_status' => 'Pending',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('payments')->insertBatch($data);
    }
}
