<?php

namespace App\Models;

use CodeIgniter\Model;

class RequestFileModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'request_files';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['request_id', 'file_path', 'file_type'];

    protected $useTimestamps = false;

    protected $validationRules = [
        'request_id' => 'required|is_natural_no_zero',
        'file_path'  => 'required|max_length[255]',
        'file_type'  => 'required|in_list[imagen,video]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;
}
