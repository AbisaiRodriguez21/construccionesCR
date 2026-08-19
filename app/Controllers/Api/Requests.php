<?php

namespace App\Controllers\Api;

use App\Models\ClientModel;
use App\Models\RequestFileModel;
use App\Models\ServiceModel;
use App\Models\ServiceRequestModel;
use Config\Database;

class Requests extends BaseApiController
{
    private const MAX_FILES        = 5;
    private const MAX_FILE_SIZE_KB = 20480; // 20 MB

    // Mime real (detectado por finfo, no el que manda el navegador) => tipo guardado en BD
    private const ALLOWED_MIMES = [
        'image/jpeg'      => 'imagen',
        'image/png'       => 'imagen',
        'image/webp'      => 'imagen',
        'video/mp4'       => 'video',
        'video/quicktime' => 'video',
    ];

    /**
     * POST /api/requests
     * Recibe el wizard completo (datos + archivos) del cotizador publico.
     */
    public function create()
    {
        $rules = [
            'service_id'       => 'required|is_natural_no_zero',
            'name'             => 'required|max_length[100]',
            'phone'            => 'required|max_length[20]',
            'email'            => 'permit_empty|valid_email|max_length[100]',
            'address'          => 'permit_empty',
            'dimensions'       => 'permit_empty|max_length[100]',
            'specific_details' => 'permit_empty',
        ];

        if (! $this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $serviceId = (int) $this->request->getPost('service_id');
        if (! (new ServiceModel())->where('is_active', 1)->find($serviceId)) {
            return $this->failNotFound('El servicio seleccionado no existe.');
        }

        $files = array_filter(
            $this->request->getFileMultiple('files') ?? [],
            static fn ($file) => $file !== null && $file->isValid() && ! $file->hasMoved()
        );

        if (count($files) > self::MAX_FILES) {
            return $this->fail('Puedes subir maximo ' . self::MAX_FILES . ' archivos.', 400);
        }

        // El mime real solo se puede leer mientras el archivo sigue en su ruta
        // temporal, asi que lo detectamos aqui una sola vez y lo reutilizamos
        // despues de mover el archivo (move() invalida la ruta temporal).
        $fileTypes = [];

        foreach ($files as $index => $file) {
            if ($file->getSizeByUnit('kb') > self::MAX_FILE_SIZE_KB) {
                return $this->fail('Cada archivo debe pesar menos de 20 MB.', 400);
            }

            $mime = $file->getMimeType();
            if (! array_key_exists($mime, self::ALLOWED_MIMES)) {
                return $this->fail('Solo se permiten imagenes (jpg, png, webp) o video (mp4, mov).', 400);
            }

            $fileTypes[$index] = self::ALLOWED_MIMES[$mime];
        }

        $clientModel  = new ClientModel();
        $requestModel = new ServiceRequestModel();
        $fileModel    = new RequestFileModel();

        $db = Database::connect();
        $db->transStart();

        $clientId = $clientModel->findOrCreate([
            'name'    => $this->request->getPost('name'),
            'phone'   => $this->request->getPost('phone'),
            'email'   => $this->request->getPost('email') ?: null,
            'address' => $this->request->getPost('address') ?: null,
        ]);

        $requestId = $requestModel->insert([
            'client_id'        => $clientId,
            'service_id'       => $serviceId,
            'dimensions'       => $this->request->getPost('dimensions') ?: null,
            'specific_details' => $this->request->getPost('specific_details') ?: null,
            'status'           => 'pendiente',
        ]);

        if (! $requestId) {
            $db->transRollback();

            return $this->failValidationErrors($requestModel->errors() ?: ['La solicitud no pudo registrarse.']);
        }

        $uploadDir = WRITEPATH . 'uploads/requests/' . $requestId;
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        foreach ($files as $index => $file) {
            $newName = $file->getRandomName();
            $file->move($uploadDir, $newName);

            $fileModel->insert([
                'request_id' => $requestId,
                'file_path'  => 'requests/' . $requestId . '/' . $newName,
                'file_type'  => $fileTypes[$index],
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->failServerError('No se pudo registrar la solicitud, intenta de nuevo.');
        }

        return $this->respondCreated([
            'request_id' => $requestId,
            'message'    => 'Solicitud recibida. Te enviaremos tu cotizacion en menos de 24 horas.',
        ]);
    }
}
