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
        $builder = $this->reservationModel->builder();

        $builder->select('
            reservation.id,
            reservation.reservation_date,
            room.room_name,
            rs.status AS approval_status
        ');

        $builder->join('room', 'room.id = reservation.room_id');
        $builder->join('reservation_status rs', 'rs.reservation_id = reservation.id', 'left');
        $builder->where('reservation.pelanggan_id', session()->get('user_id'));
        $builder->orderBy('reservation.reservation_date', 'DESC');

        $data['reservations'] = $builder->get()->getResultArray();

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