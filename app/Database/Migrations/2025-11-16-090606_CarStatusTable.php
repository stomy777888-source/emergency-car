<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CarStatusTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'CarStatusAr' => [
                'type' => 'VARCHAR',
                'constraint' => '50'
            ],
            'CarStatusEn' => [
                'type' => 'VARCHAR',
                'constraint' => '50'
            ]
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('Car_Status');
    }

    public function down()
    {
        $this->forge->dropTable('Car_Status');
    }
}
