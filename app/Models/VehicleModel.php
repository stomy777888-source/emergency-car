<?php

namespace App\Models;

use CodeIgniter\Model;

class VehicleModel extends Model
{
    protected $table         = 'car_details';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['plate_no', 'car_type', 'model_year', 'status_id'];

    // The app writes created_at itself, so it follows the app time zone and not the database server's.
    protected $useTimestamps = true;
    protected $updatedField  = '';

    /** One vehicle with the name of its status, or null if it does not exist. */
    public function findWithStatus(int $id): ?array
    {
        return $this->select('car_details.*, car_status.CarStatusAr')
            ->join('car_status', 'car_status.id = car_details.status_id', 'left')
            ->find($id);
    }

    /** Every vehicle, with only what the readiness board needs. */
    public function fleet(): array
    {
        return $this->select('id, plate_no, car_type, status_id')
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    /**
     * Rows for the vehicles table, newest first.
     *
     * @param string $term     part of the plate number or the vehicle name, '' for all
     * @param int    $statusId 0 for all
     */
    public function search(string $term, int $statusId): array
    {
        $this->select('car_details.*, car_status.CarStatusAr')
            ->join('car_status', 'car_status.id = car_details.status_id', 'left');

        if ($statusId > 0) {
            $this->where('car_details.status_id', $statusId);
        }

        if ($term !== '') {
            // Treat % and _ as ordinary characters (CodeIgniter adds ESCAPE '!').
            $term = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term);

            $this->groupStart()
                ->like('car_details.plate_no', $term, 'both', true)
                ->orLike('car_details.car_type', $term, 'both', true)
                ->groupEnd();
        }

        return $this->orderBy('car_details.id', 'DESC')->findAll();
    }
}
