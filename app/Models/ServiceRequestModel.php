<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceRequestModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'service_requests';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['client_id', 'service_id', 'dimensions', 'specific_details', 'status'];

    protected $useTimestamps = false;

    public const STATUSES = ['pendiente', 'en_revision', 'cotizada', 'rechazada', 'completada'];

    protected $validationRules = [
        'client_id'  => 'required|is_natural_no_zero',
        'service_id' => 'required|is_natural_no_zero',
        'status'     => 'permit_empty|in_list[pendiente,en_revision,cotizada,rechazada,completada]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Solicitudes con los datos del cliente y servicio ya unidos,
     * para el listado del panel admin.
     */
    public function withClientAndService()
    {
        return $this->select('service_requests.*, clients.name as client_name, clients.phone as client_phone, clients.email as client_email, services.name as service_name')
            ->join('clients', 'clients.id = service_requests.client_id')
            ->join('services', 'services.id = service_requests.service_id');
    }
}
