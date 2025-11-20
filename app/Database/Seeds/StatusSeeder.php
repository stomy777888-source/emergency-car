<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class StatusSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'CarStatusAr' => 'داخل الخدمة',
                'CarStatusEn'    => 'in-service',
            ],
            [
                'CarStatusAr' => 'خارج الخدمة',
                'CarStatusEn'    => 'out of service',
            ],
        ];

        // Simple insert
        $this->db->table('Car_Status')->insertBatch($data);
    }
}
