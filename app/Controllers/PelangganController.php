<?php

namespace App\Controllers;

use App\Models\ReservationModel;
use App\Models\RoomModel;

class PelangganReservationController extends BaseController
{
    protected $reservationModel;
    protected $roomModel;

    public function __construct()
    {
        // CEK ROLE
        if (session()->get('role') !== 'pelanggan') {
            redirect()->to('/login')->send();
            exit;
        }

        $this->reservationModel = new ReservationModel();
        $this->roomModel        = new RoomModel();
    }

    // ======================
    // LIST ROOM (AVAILABLE)
    // ======================
    public function rooms()
    {
        $data['rooms'] = $this->roomModel
            ->where('status', 'available')
            ->findAll();

        return view('pelanggan/rooms/index', $data);
    }

    // ======================
    // RESERVASI SAYA
    // ======================
    public function index()
    {
        $data['reservations'] = $this->reservationModel
            ->select('
                reservation.id,
                reservation.reservation_date,
                room.room_name,
                rs.status AS approval_status
            ')
            ->join('room', 'room.id = reservation.room_id')
            ->join('reservation_status rs', 'rs.reservation_id = reservation.id', 'left')
            ->where('reservation.pelanggan_id', session()->get('user_id'))
            ->orderBy('reservation.reservation_date', 'DESC')
            ->findAll();

        return view('pelanggan/reservation/index', $data);
    }

    // ======================
    // FORM CREATE
    // ======================
    public function create()
    {
        $data['rooms'] = $this->roomModel
            ->where('status', 'available')
            ->findAll();

        return view('pelanggan/reservation/create', $data);
    }

    // ======================
    // SIMPAN RESERVASI
    // ======================
    public function store()
    {
        $this->reservationModel->insert([
            'pelanggan_id'     => (int) session()->get('user_id'),
            'room_id'          => (int) $this->request->getPost('room_id'),
            'reservation_date' => $this->request->getPost('reservation_date'),
        ]);

        return redirect()->to('/pelanggan/reservation')
                        ->with('success', 'Reservasi berhasil dibuat');
    }
}