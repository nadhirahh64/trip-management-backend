<?php

namespace App\Models;

use CodeIgniter\Model;

class ParticipantModel extends Model
{
    protected $table            = 'participants';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'trip_id', 'full_name', 'ic_number', 'phone', 'email',
        'passport_number', 'passport_expiry', 'passport_file', 'payment_status'
    ];

    protected $useTimestamps = false; // guna registered_at je, bukan created_at/updated_at

    protected $validationRules = [
        'trip_id'    => 'required|integer',
        'full_name'  => 'required|min_length[3]',
        'ic_number'  => 'required|min_length[10]',
        'phone'      => 'permit_empty|numeric',
        'email'      => 'permit_empty|valid_email',
    ];

    // Ambil semua participant untuk satu trip (relationship Trip -> Participant)
    public function getByTrip($tripId)
    {
        return $this->where('trip_id', $tripId)->findAll();
    }

    // Check duplicate registration (bonus feature)
    public function isDuplicate($tripId, $icNumber)
    {
        return $this->where('trip_id', $tripId)
                    ->where('ic_number', $icNumber)
                    ->first() !== null;
    }
}