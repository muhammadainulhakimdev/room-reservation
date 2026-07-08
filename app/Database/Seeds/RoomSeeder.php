<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'room_code'  => 'A1',
                'room_name'  => 'Ruang Meeting A1',
                'capacity'   => 10,
                'status'     => 'available',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'room_code'  => 'A2',
                'room_name'  => 'Ruang Meeting A2',
                'capacity'   => 15,
                'status'     => 'available',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'room_code'  => 'A3',
                'room_name'  => 'Ruang Meeting A3',
                'capacity'   => 20,
                'status'     => 'available',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'room_code'  => 'B1',
                'room_name'  => 'Ruang Meeting B1',
                'capacity'   => 25,
                'status'     => 'available',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'room_code'  => 'B2',
                'room_name'  => 'Ruang Meeting B2',
                'capacity'   => 30,
                'status'     => 'available',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('room')->insertBatch($data);
    }
}