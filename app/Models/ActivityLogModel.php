<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table            = 'activity_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['trip_id', 'participant_id', 'action', 'performed_by'];

    protected $useTimestamps = false; // guna created_at manual dalam DB default

    public function log($action, $performedBy, $tripId = null, $participantId = null)
    {
        return $this->insert([
            'trip_id'        => $tripId,
            'participant_id' => $participantId,
            'action'         => $action,
            'performed_by'   => $performedBy,
        ]);
    }
}