<?php

namespace App\Models;

use CodeIgniter\Model;

class TripModel extends Model
{
    protected $table            = 'trips';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'package_name', 'package_type', 'destination',
        'departure_date', 'return_date', 'duration_days',
        'price', 'capacity', 'status', 'created_by'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'package_name'    => 'required|min_length[3]',
        'package_type'    => 'required|in_list[umrah,haji,travel]',
        'destination'     => 'required',
        'departure_date'  => 'required|valid_date',
        'return_date'     => 'required|valid_date',
        'price'           => 'required|numeric',
        'capacity'        => 'required|integer|greater_than[0]',
    ];

    // Untuk search/filter
    public function searchTrips($keyword = null, $status = null)
    {
        $builder = $this->builder();

        if ($keyword) {
            $builder->groupStart()
                ->like('package_name', $keyword)
                ->orLike('destination', $keyword)
                ->groupEnd();
        }

        if ($status) {
            $builder->where('status', $status);
        }

        return $builder->get()->getResultArray();
    }

    // Check trip capacity sebelum register participant baru (bonus feature)
    public function isFull($tripId)
    {
        $trip = $this->find($tripId);
        if (!$trip) return true;

        $participantModel = new ParticipantModel();
        $currentCount = $participantModel->where('trip_id', $tripId)->countAllResults();

        return $currentCount >= $trip['capacity'];
    }
}