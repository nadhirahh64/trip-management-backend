<?php

namespace App\Controllers;

use App\Models\TripModel;
use App\Models\ActivityLogModel;

class Trip extends BaseController
{
    protected $tripModel;
    protected $logModel;

    public function __construct()
    {
        $this->tripModel = new TripModel();
        $this->logModel  = new ActivityLogModel();
    }

    // GET /api/trips?keyword=x&status=open
    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        $status  = $this->request->getGet('status');

        $trips = $this->tripModel->searchTrips($keyword, $status);
        return $this->response->setJSON($trips);
    }

    // GET /api/trips/{id}
    public function show($id)
    {
        $trip = $this->tripModel->find($id);
        if (!$trip) {
            return $this->response->setJSON(['message' => 'Trip not found'])->setStatusCode(404);
        }
        return $this->response->setJSON($trip);
    }

    // POST /api/trips
    public function create()
    {
        $data = $this->request->getJSON(true);

        if (!$this->tripModel->validate($data)) {
            return $this->response->setJSON(['errors' => $this->tripModel->errors()])->setStatusCode(400);
        }

        $data['created_by'] = session()->get('user_id');
        $id = $this->tripModel->insert($data);

        $this->logModel->log('Package created: ' . $data['package_name'], session()->get('user_id'), $id);

        return $this->response->setJSON(['message' => 'Trip created', 'id' => $id]);
    }

    // PUT /api/trips/{id}
    public function update($id)
    {
        $data = $this->request->getJSON(true);

        if (!$this->tripModel->find($id)) {
            return $this->response->setJSON(['message' => 'Trip not found'])->setStatusCode(404);
        }

        $this->tripModel->update($id, $data);
        $this->logModel->log('Package updated', session()->get('user_id'), $id);

        return $this->response->setJSON(['message' => 'Trip updated']);
    }

    // DELETE /api/trips/{id}
    public function delete($id)
    {
        if (!$this->tripModel->find($id)) {
            return $this->response->setJSON(['message' => 'Trip not found'])->setStatusCode(404);
        }

        $this->tripModel->delete($id);
        $this->logModel->log('Package deleted', session()->get('user_id'), $id);

        return $this->response->setJSON(['message' => 'Trip deleted']);
    }
}