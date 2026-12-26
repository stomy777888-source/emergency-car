<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * The history of each vehicle (table car_notes).
 *
 * An entry has a note, a status change, or both. status_id is the new status,
 * and null when the entry is only a note.
 */
class VehicleLogModel extends Model
{
    protected $table         = 'car_notes';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['car_detail_id', 'status_id', 'note_text'];

    protected $useTimestamps = true;
    protected $updatedField  = '';

    public function add(int $vehicleId, string $note, ?int $newStatusId = null): void
    {
        if ($note === '' && $newStatusId === null) {
            return;
        }

        $this->insert([
            'car_detail_id' => $vehicleId,
            'status_id'     => $newStatusId,
            'note_text'     => $note,
        ]);
    }

    /** One vehicle's history, newest first. */
    public function forVehicle(int $vehicleId): array
    {
        return $this->select('car_notes.*, car_status.CarStatusAr')
            ->join('car_status', 'car_status.id = car_notes.status_id', 'left')
            ->where('car_notes.car_detail_id', $vehicleId)
            ->orderBy('car_notes.created_at', 'DESC')
            ->orderBy('car_notes.id', 'DESC')
            ->findAll();
    }

    /** @return array<int,string> vehicle id => when its status last changed */
    public function lastStatusChanges(): array
    {
        $rows = $this->select('car_detail_id')
            ->selectMax('created_at', 'changed_at')
            ->where('status_id IS NOT NULL')
            ->groupBy('car_detail_id')
            ->findAll();

        return array_column($rows, 'changed_at', 'car_detail_id');
    }
}
