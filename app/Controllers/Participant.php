<?php

namespace App\Controllers;

use App\Models\ParticipantModel;
use App\Models\TripModel;
use App\Models\ActivityLogModel;

class Participant extends BaseController
{
    protected $participantModel;
    protected $tripModel;
    protected $logModel;

    public function __construct()
    {
        $this->participantModel = new ParticipantModel();
        $this->tripModel        = new TripModel();
        $this->logModel         = new ActivityLogModel();
    }

    // GET /api/trips/{tripId}/participants
    public function byTrip($tripId)
    {
        $participants = $this->participantModel->getByTrip($tripId);
        return $this->response->setJSON($participants);
    }

    // POST /api/participants
    public function create()
    {
        $data = $this->request->getJSON(true);

        if (!$this->participantModel->validate($data)) {
            return $this->response->setJSON(['errors' => $this->participantModel->errors()])->setStatusCode(400);
        }

        // Bonus: check trip capacity
        if ($this->tripModel->isFull($data['trip_id'])) {
            return $this->response->setJSON(['message' => 'Trip is full, cannot register more participants'])->setStatusCode(400);
        }

        // Bonus: prevent duplicate registration
        if ($this->participantModel->isDuplicate($data['trip_id'], $data['ic_number'])) {
            return $this->response->setJSON(['message' => 'This IC is already registered for this trip'])->setStatusCode(409);
        }

        $id = $this->participantModel->insert($data);
        $this->logModel->log('Participant registered: ' . $data['full_name'], session()->get('user_id'), $data['trip_id'], $id);

        return $this->response->setJSON(['message' => 'Participant registered', 'id' => $id]);
    }

    // PUT /api/participants/{id}
    public function update($id)
    {
        $data = $this->request->getJSON(true);

        if (!$this->participantModel->find($id)) {
            return $this->response->setJSON(['message' => 'Participant not found'])->setStatusCode(404);
        }

        $this->participantModel->update($id, $data);
        $this->logModel->log('Participant updated', session()->get('user_id'), null, $id);

        return $this->response->setJSON(['message' => 'Participant updated']);
    }

    // DELETE /api/participants/{id}
    public function delete($id)
    {
        if (!$this->participantModel->find($id)) {
            return $this->response->setJSON(['message' => 'Participant not found'])->setStatusCode(404);
        }

        $this->participantModel->delete($id);
        return $this->response->setJSON(['message' => 'Participant deleted']);
    }
}