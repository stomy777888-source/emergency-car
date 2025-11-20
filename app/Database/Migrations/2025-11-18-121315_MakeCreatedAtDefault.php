<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MakeCreatedAtDefault extends Migration
{
    public function up()
    {
        $created_at_fields = [
            'created_at timestamp default current_timestamp'
        ];   
        $this->forge->modifyColumn('car_notes', $created_at_fields);
    }

    public function down()
    {
        //
    }
}
