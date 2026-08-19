<?php

namespace App\Models;

use CodeIgniter\Model;

class QuotationModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'quotations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['request_id', 'total_amount', 'pdf_path', 'status'];

    protected $useTimestamps = false;

    protected $validationRules = [
        'request_id'   => 'required|is_natural_no_zero',
        'total_amount' => 'required|decimal',
        'status'       => 'permit_empty|in_list[enviada,aceptada,rechazada]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;
}
