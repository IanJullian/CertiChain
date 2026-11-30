<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBlockchainTrackingFieldsToCertificatesTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('certificates', [
            'revocation_transaction_hash' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'blockchain_error' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn(
            'certificates',
            'revocation_transaction_hash'
        );

        $this->forge->dropColumn(
            'certificates',
            'blockchain_error'
        );
    }
}
