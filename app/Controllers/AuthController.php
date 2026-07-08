<?php

namespace App\Controllers;

use App\Models\ManagerModel;
use App\Models\PelangganModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function loginManager()
    {
        return view('auth/login_manager');
    }

    public function loginPelanggan()
    {
        return view('auth/login_pelanggan');
    }

    public function authenticate()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // cek manager dulu
        $manager = (new ManagerModel())->where('email', $email)->first();
        if ($manager && password_verify($password, $manager['password'])) {
            session()->set([
                'user_id' => $manager['id'],
                'role'    => 'manager',
                'logged_in' => true,
            ]);
            return redirect()->to('/manager/reservation');
        }

        // cek pelanggan
        $pelanggan = (new PelangganModel())->where('email', $email)->first();
        if ($pelanggan && password_verify($password, $pelanggan['password'])) {
            session()->set([
                'user_id' => $pelanggan['id'],
                'role'    => 'pelanggan',
                'logged_in' => true,
            ]);
            return redirect()->to('/pelanggan/reservation');
        }

        return redirect()->back()->with('error', 'Login gagal');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}