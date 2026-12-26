<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/** Everything a new copy of the project needs: php spark db:seed DatabaseSeeder */
class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('StatusSeeder');
        $this->call('DemoFleetSeeder');
    }
}
