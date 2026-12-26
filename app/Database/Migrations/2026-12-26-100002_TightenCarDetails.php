<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TightenCarDetails extends Migration
{
    public function up(): void
    {
        // Nobody signs in yet, so created_by has no value to hold.
        $this->forge->modifyColumn('car_details', [
            'created_by' => ['name' => 'created_by', 'type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
        ]);

        // The form refuses a plate that is already saved. The index also covers
        // two people saving the same plate at the same moment.
        $this->forge->addUniqueKey('plate_no', 'car_details_plate_no');
        $this->forge->processIndexes('car_details');
    }

    public function down(): void
    {
        $this->forge->dropKey('car_details', 'car_details_plate_no', false);
        $this->db->table('car_details')->set('created_by', '')->where('created_by', null)->update();
        $this->forge->modifyColumn('car_details', [
            'created_by' => ['name' => 'created_by', 'type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
        ]);
    }
}
