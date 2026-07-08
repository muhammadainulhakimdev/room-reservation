<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ManagerSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'       => 'Manager 1',
                'email'      => 'manager1@company.com',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Manager 2',
                'email'      => 'manager2@company.com',
                'password'   => password_hash('admin234', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Manager 3',
                'email'      => 'manager3@company.com',
                'password'   => password_hash('admin345', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('manager')->insertBatch($data);
    }
}