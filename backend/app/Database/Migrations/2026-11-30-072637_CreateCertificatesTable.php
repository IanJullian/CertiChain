<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCertificatesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'certificate_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'recipient_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'certificate_title' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
            ],
            'issue_date' => [
                'type' => 'DATE',
            ],
            'file_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'file_hash' => [
                'type'       => 'CHAR',
                'constraint' => 64,
            ],
            'transaction_hash' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'blockchain_status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'pending',
            ],
            'certificate_status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'active',
            ],
            'issued_by' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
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

        // Primary key.
        $this->forge->addKey('id', true);

        // Unique certificate code.
        $this->forge->addUniqueKey('certificate_code');

        // Index untuk pencarian hash dan penerbit.
        $this->forge->addKey('file_hash');
        $this->forge->addKey('issued_by');

        // Relasi ke tabel users.
        $this->forge->addForeignKey(
            'issued_by',
            'users',
            'id',
            'CASCADE',
            'RESTRICT'
        );

        $this->forge->createTable('certificates', true);
    }

    public function down()
    {
        $this->forge->dropTable('certificates', true);
    }
}