<?php

namespace App\Controllers\Api;

use App\Models\ServiceModel;

class Services extends BaseApiController
{
    /**
     * GET /api/services
     * Servicios activos para pintar las tarjetas del Home.
     */
    public function index()
    {
        $services = (new ServiceModel())
            ->where('is_active', 1)
            ->orderBy('name', 'ASC')
            ->findAll();

        return $this->respond($services);
    }
}
