<?php

namespace App\Controllers;

use App\Models\ReservationModel;
use App\Models\RoomModel;
use App\Models\PelangganModel;
use App\Models\ReservationStatusModel;
use CodeIgniter\RESTful\ResourceController;

class ReservationController extends ResourceController
{
    protected $reservationModel;
    protected $roomModel;
    protected $pelangganModel;
    protected $statusModel;

    public function __construct()
    {
        $this->reservationModel = new \App\Models\ReservationModel();
        $this->roomModel        = new RoomModel();
        $this->pelangganModel   = new PelangganModel();
        $this->statusModel      = new ReservationStatusModel();
    }

    /**
     * GET /reservation
     * List semua reservation
     */
    public function index()
    {
        $data = $this->reservationModel
            ->select('
                reservation.id,
                reservation.reservation_date,
                room.room_name,
                pelanggan.name AS pelanggan_name
            ')
            ->join('room', 'room.id = reservation.room_id')
            ->join('pelanggan', 'pelanggan.id = reservation.pelanggan_id')
            ->findAll();

        return $this->respond($data);
    }

    /**
     * POST /reservation
     * Buat reservation baru
     */
    public function create()
    {
        $rules = [
            'pelanggan_id'     => 'required|integer',
            'room_id'          => 'required|integer',
            'reservation_date' => 'required|valid_date',
        ];

        if (! $this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $data = [
            'pelanggan_id'     => $this->request->getPost('pelanggan_id'),
            'room_id'          => $this->request->getPost('room_id'),
            'reservation_date' => $this->request->getPost('reservation_date'),
            'created_at'       => date('Y-m-d H:i:s'),
        ];

        $this->reservationModel->insert($data);

        return $this->respondCreated([
            'message' => 'Reservation berhasil dibuat'
        ]);
    }
    /**
     * PUT /reservation/{id}
     * Update status (approve / reject) oleh manager
     */
    public function update($id = null)
    {
        $statusId = $this->request->getVar('reservation_status_id');

        if (!$this->statusModel->find($statusId)) {
            return $this->fail('Status tidak valid');
        }

        $this->reservationModel->update($id, [
            'reservation_status_id' => $statusId
        ]);

        return $this->respond([
            'message' => 'Status reservation berhasil diperbarui'
        ]);
    }
}