<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * car_notes becomes the history of a vehicle. An entry that records a status
 * change keeps the new status in status_id. It stays null for an ordinary note.
 */
class AddStatusToCarNotes extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('car_notes', [
            'status_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true, 'after' => 'car_detail_id'],
        ]);

        $this->forge->addForeignKey('status_id', 'car_status', 'id');
        $this->forge->processIndexes('car_notes');
    }

    public function down(): void
    {
        $this->forge->dropForeignKey('car_notes', 'car_notes_status_id_foreign');
        $this->forge->dropColumn('car_notes', 'status_id');
    }
}
