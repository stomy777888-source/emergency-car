<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCarNotesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'car_detail_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => false,
            ],
            'note_text' => [
                'type' => 'TEXT',
                'null' => false,
            ],
            'created_by' => [
                'type'       => 'INT',
                'constraint' => 10,
                'null'       => true,
            ],
            // ✅ بدون default
            'created_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('car_detail_id');
        $this->forge->createTable('car_notes', true);

        $this->forge->addForeignKey('car_detail_id', 'car_details', 'id', 'CASCADE', 'CASCADE');
        $this->forge->processIndexes('car_notes');
    }

    public function down()
    {
        $this->forge->dropTable('car_notes', true);
    }
}