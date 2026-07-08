<?php

namespace App\Controllers;

use App\Models\ManagerModel;

class ManagerController extends BaseController
{
    protected $managerModel;

    public function __construct()
    {
        $this->managerModel = new ManagerModel();
    }

    public function index()
    {
        $data['manager'] = $this->managerModel->findAll();
        return view('manager/reservation/edit', $data);
    }
}