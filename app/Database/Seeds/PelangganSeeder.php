<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'       => 'Budi Santoso',
                'email'      => 'budi@mail.com',
                'phone'      => '081234567890',
                'password'   => password_hash('123456', PASSWORD_DEFAULT),
                'status'     => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Siti Aminah',
                'email'      => 'siti@mail.com',
                'phone'      => '082345678901',
                'password'   => password_hash('123456', PASSWORD_DEFAULT),
                'status'     => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Budi Darmawan',
                'email'      => 'budi.darmawan@mail.com',
                'phone'      => '082345678902',
                'password'   => password_hash('123456', PASSWORD_DEFAULT),
                'status'     => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Agus Santoso',
                'email'      => 'agus.santoso@mail.com',
                'phone'      => '082345678903',
                'password'   => password_hash('123456', PASSWORD_DEFAULT),
                'status'     => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Nurul Hidayah',
                'email'      => 'nurul.hidayah@mail.com',
                'phone'      => '082345678904',
                'password'   => password_hash('123456', PASSWORD_DEFAULT),
                'status'     => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('pelanggan')->insertBatch($data);
    }
}
