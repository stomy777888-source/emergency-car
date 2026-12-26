<?php

namespace App\Database\Seeds;

use App\Models\StatusModel;
use CodeIgniter\Database\Seeder;

/** The two statuses the app needs. Safe to run again. */
class StatusSeeder extends Seeder
{
    public function run()
    {
        $table = $this->db->table('car_status');

        if ($table->countAllResults() > 0) {
            return;
        }

        $table->insertBatch([
            ['id' => StatusModel::IN_SERVICE, 'CarStatusAr' => 'داخل الخدمة', 'CarStatusEn' => 'in-service'],
            ['id' => StatusModel::OUT_OF_SERVICE, 'CarStatusAr' => 'خارج الخدمة', 'CarStatusEn' => 'out of service'],
        ]);
    }
}
