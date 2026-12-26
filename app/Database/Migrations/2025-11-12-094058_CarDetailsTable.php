<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CarDetailsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'=> [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'plate_no' => [
                'type' => 'VARCHAR',
                'constraint' => '50'
            ],
            'car_type' => [
                'type' => 'VARCHAR',
                'constraint' => '50'
            ],
            'model_year' => [
                'type' => 'VARCHAR',
                'constraint' => '50'
            ],
              'status_id' => [
                'type' => 'VARCHAR',
                'constraint' => '50'
            ],
            'created_by' => [
                'type' => 'VARCHAR',
                'constraint' => '50'
            ],
            'created_at timestamp default current_timestamp'
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('car_details');
    }

    public function down()
    {
        $this->forge->dropTable('car_details');
    }
}
