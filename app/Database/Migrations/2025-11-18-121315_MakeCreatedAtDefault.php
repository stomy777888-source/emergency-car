<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class MakeCreatedAtDefault extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('car_notes', [
            'created_at' => [
                'name'    => 'created_at',
                'type'    => 'TIMESTAMP',
                'null'    => true,
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('car_notes', [
            'created_at' => ['name' => 'created_at', 'type' => 'DATETIME', 'null' => false],
        ]);
    }
}
