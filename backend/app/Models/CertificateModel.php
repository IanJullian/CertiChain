<?php

namespace App\Models;

use CodeIgniter\Model;

class CertificateModel extends Model
{
    protected $table            = 'certificates';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'certificate_code',
        'recipient_name',
        'certificate_title',
        'issue_date',
        'file_path',
        'file_hash',
        'transaction_hash',
        'revocation_transaction_hash',
        'blockchain_status',
        'blockchain_error',
        'certificate_status',
        'issued_by',
    ];
}
