<?php

namespace App\Models;

use CodeIgniter\Model;

class MaterialCatalogModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'material_catalog';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['material_name', 'unit_measure', 'unit_cost'];

    protected $useTimestamps = false;

    protected $validationRules = [
        'material_name' => 'required|max_length[150]',
        'unit_measure'  => 'required|in_list[m2,metro_lineal,pieza,kg,litro,jornada,hora]',
        'unit_cost'     => 'required|decimal',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;
}
