<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ApiKeyFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $apiKey = (string) env('API_KEY', '');
        $providedKey = $request->getHeaderLine('X-API-Key');

        if ($apiKey === '') {
            return service('response')->setStatusCode(503)->setJSON([
                'status'  => 503,
                'message' => 'API belum dikonfigurasi untuk menerima request.',
            ]);
        }

        if ($providedKey === '' || ! hash_equals($apiKey, $providedKey)) {
            return service('response')->setStatusCode(401)->setJSON([
                'status'  => 401,
                'message' => 'API key tidak valid.',
            ]);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return $response;
    }
}