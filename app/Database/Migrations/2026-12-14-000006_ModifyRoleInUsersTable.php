<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ModifyRoleInUsersTable extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('users', [
            'role' => [
                'type'       => 'ENUM',
                'constraint' => ['admin', 'karyawan', 'customer'],
                'default'    => 'customer',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('users', [
            'role' => [
                'type'       => 'ENUM',
                'constraint' => ['admin', 'customer'],
                'default'    => 'customer',
            ],
        ]);
    }
}