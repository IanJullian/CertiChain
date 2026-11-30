<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ChangeUsersRoleDefaultToUser extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('users', [
            'role' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'user',
                'null'       => false,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('users', [
            'role' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'admin',
                'null'       => false,
            ],
        ]);
    }
}
