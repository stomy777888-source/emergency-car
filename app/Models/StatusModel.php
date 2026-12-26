<?php

namespace App\Models;

use CodeIgniter\Model;

class StatusModel extends Model
{
    // The ids that StatusSeeder gives to the two statuses.
    public const IN_SERVICE     = 1;
    public const OUT_OF_SERVICE = 2;

    protected $table         = 'car_status';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['CarStatusAr', 'CarStatusEn'];
}
