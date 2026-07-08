<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\RoomModel;

class RoomController extends BaseController
{
    protected $roomModel;

    public function __construct()
    {
        $this->roomModel = new RoomModel();
    }

    // GET room
    public function index()
    {
        $data['rooms'] = $this->roomModel->findAll();
        return view('room/index', $data);
    }

    // GET create
    public function create()
    {
        return view('room/create');
    }

    // POST store
    public function store()
    {
        $this->roomModel->insert([
            'room_code' => $this->request->getPost('room_code'),
            'room_name' => $this->request->getPost('room_name'),
            'capacity'  => $this->request->getPost('capacity'),
            'status'    => $this->request->getPost('status'),
        ]);

        return redirect()->to('/room');
    }

    // GET edit{id}
    public function edit($id)
    {
        $data['room'] = $this->roomModel->find($id);
        return view('room/edit', $data);
    }

    // POST update{id}
    public function update($id)
    {
        $this->roomModel->update($id, [
            'room_code' => $this->request->getPost('room_code'),
            'room_name' => $this->request->getPost('room_name'),
            'capacity'  => $this->request->getPost('capacity'),
            'status'    => $this->request->getPost('status'),
        ]);

        return redirect()->to('/room');
    }

    // GET delete{id}
    public function delete($id)
    {
        $this->roomModel->delete($id);
        return redirect()->to('/room');
    }
}