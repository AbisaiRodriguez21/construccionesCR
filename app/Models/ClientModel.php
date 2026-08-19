<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'clients';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'phone', 'email', 'address'];

    protected $useTimestamps = false;

    protected $validationRules = [
        'name'  => 'required|max_length[100]',
        'phone' => 'required|max_length[20]|is_unique[clients.phone,id,{id}]',
        'email' => 'permit_empty|valid_email|max_length[100]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Busca un cliente por telefono o lo crea si no existe.
     * El telefono es la clave natural para no duplicar clientes.
     */
    public function findOrCreate(array $data): int
    {
        $existing = $this->where('phone', $data['phone'])->first();

        if ($existing) {
            $this->update($existing['id'], [
                'name'    => $data['name'],
                'email'   => $data['email'] ?? $existing['email'],
                'address' => $data['address'] ?? $existing['address'],
            ]);

            return (int) $existing['id'];
        }

        return (int) $this->insert($data);
    }
}
