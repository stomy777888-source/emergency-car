<?php

namespace App\Models;

use CodeIgniter\Model;

/** The history of each vehicle (table car_notes). */
class VehicleLogModel extends Model
{
    protected $table         = 'car_notes';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['car_detail_id', 'note_text'];

    protected $useTimestamps = true;
    protected $updatedField  = '';

    /** One vehicle's notes, newest first. */
    public function forVehicle(int $vehicleId): array
    {
        return $this->where('car_detail_id', $vehicleId)
            ->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    public function add(int $vehicleId, string $note): void
    {
        if ($note !== '') {
            $this->insert(['car_detail_id' => $vehicleId, 'note_text' => $note]);
        }
    }
}
