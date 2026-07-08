<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReservationTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],

            'pelanggan_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],

            'room_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],

            'reservation_date' => [
                'type' => 'DATE',
            ],

            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],

            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);

        // Foreign Keys
        $this->forge->addForeignKey(
            'pelanggan_id',
            'pelanggan',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'room_id',
            'room',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('reservation', true, [
            'ENGINE' => 'InnoDB',
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('reservation', true);
    }
}