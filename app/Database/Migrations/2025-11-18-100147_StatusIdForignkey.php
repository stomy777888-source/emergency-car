<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class StatusIdForignkey extends Migration
{
    public function up()
    {
        $status_id_fields = [
            'status_id' => [
                'name' => 'status_id',
                'type' => 'INT',
				'UNSIGNED' => true, 
                'constraint' => 10,
                'null' => FALSE
            ],
        ];   
        $this->forge->modifyColumn('car_details', $status_id_fields);

        $this->forge->addForeignKey('status_id', 'car_status', 'id');
        $this->forge->processIndexes('car_details');
    }

    public function down()
    {
        $this->forge->dropForeignKey('car_details', 'car_details_status_id_foreign');
    }
}
