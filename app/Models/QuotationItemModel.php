<?php

namespace App\Models;

use CodeIgniter\Model;

class QuotationItemModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'quotation_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['quotation_id', 'material_id', 'description', 'quantity', 'unit_cost', 'subtotal'];

    protected $useTimestamps = false;

    protected $validationRules = [
        'quotation_id' => 'required|is_natural_no_zero',
        'description'  => 'required|max_length[255]',
        'quantity'     => 'required|decimal',
        'unit_cost'    => 'required|decimal',
        'subtotal'     => 'required|decimal',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;
}
