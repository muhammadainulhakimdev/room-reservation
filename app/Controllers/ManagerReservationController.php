<?php

namespace App\Controllers;

use App\Models\ReservationModel;
use App\Models\ReservationStatusModel;

class ManagerReservationController extends BaseController
{
    protected $reservationModel;
    protected $statusModel;

    public function __construct()
    {
        // CEK ROLE
        if (session()->get('role') !== 'manager') {
            redirect()->to('/login')->send();
            exit;
        }

        $this->reservationModel = new ReservationModel();
        $this->statusModel      = new ReservationStatusModel();
    }

    // =====================
    // LIST RESERVASI
    // =====================
    public function index()
    {
        $data['reservations'] = $this->reservationModel
            ->select('
                reservation.id,
                reservation.reservation_date,
                room.room_name,
                pelanggan.name AS pelanggan_name,
                rs.status AS approval_status
            ')
            ->join('room', 'room.id = reservation.room_id')
            ->join('pelanggan', 'pelanggan.id = reservation.pelanggan_id')
            ->join('reservation_status rs', 'rs.reservation_id = reservation.id', 'left')
            ->findAll();

        return view('manager/reservation/index', $data);
    }

    // =====================
    // APPROVE / REJECT
    // =====================
    public function updateStatus($reservationId)
    {
        $status = $this->request->getPost('status');

        $reservation = $this->reservationModel->find($reservationId);
        if (!$reservation) {
            return redirect()->back()->with('error', 'Reservasi tidak ditemukan');
        }

        $existing = $this->statusModel
            ->where('reservation_id', $reservationId)
            ->first();

        if ($existing) {
            $this->statusModel->update($existing['id'], [
                'status' => $status,
            ]);
        } else {
            $this->statusModel->insert([
                'reservation_id' => $reservationId,
                'status'         => $status,
            ]);
        }

        return redirect()->to('/manager/reservation');
    }

    // =====================
    // FORM EDIT
    // =====================
    public function edit($id)
    {
        $reservation = $this->reservationModel
            ->select('
                reservation.id,
                reservation.reservation_date,
                room.room_name,
                pelanggan.name AS pelanggan_name,
                rs.status AS approval_status
            ')
            ->join('room', 'room.id = reservation.room_id')
            ->join('pelanggan', 'pelanggan.id = reservation.pelanggan_id')
            ->join('reservation_status rs', 'rs.reservation_id = reservation.id', 'left')
            ->where('reservation.id', $id)
            ->first();

        if (!$reservation) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        return view('manager/reservation/edit', [
            'reservation' => $reservation
        ]);
    }

    // =====================
    // UPDATE DATA EDIT
    // =====================
    public function update($id)
    {
        $this->reservationModel->update($id, [
            'reservation_date' => $this->request->getPost('reservation_date'),
        ]);

        $status = $this->request->getPost('approval_status');

        $existing = $this->statusModel
            ->where('reservation_id', $id)
            ->first();

        if ($existing) {
            $this->statusModel->update($existing['id'], [
                'status' => $status,
            ]);
        } else {
            $this->statusModel->insert([
                'reservation_id' => $id,
                'status'         => $status,
            ]);
        }

        return redirect()->to('/manager/reservation')
                        ->with('success', 'Data berhasil diupdate');
    }

    // =====================
    // DELETE DATA
    // =====================
    public function delete($id)
    {
        $this->statusModel
            ->where('reservation_id', $id)
            ->delete();

        $this->reservationModel->delete($id);

        return redirect()->to('/manager/reservation')
                        ->with('success', 'Data berhasil dihapus');
    }
}