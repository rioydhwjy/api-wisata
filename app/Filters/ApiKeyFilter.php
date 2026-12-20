<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ApiKeyFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $apiKey = $this->normalizeSecret($this->environmentValue('API_KEY'));
        $providedKey = $this->normalizeSecret($request->getHeaderLine('X-API-Key'));

        $response = service('response')->setHeader('Cache-Control', 'no-store');

        if ($apiKey === '') {
            return $response->setStatusCode(503)->setJSON([
                'status'  => 503,
                'message' => 'API belum dikonfigurasi untuk menerima request.',
            ]);
        }

        if ($providedKey === '' || ! hash_equals($apiKey, $providedKey)) {
            return $response->setStatusCode(401)->setJSON([
                'status'  => 401,
                'message' => 'API key tidak valid.',
            ]);
        }

        return null;
    }

    private function environmentValue(string $key): string
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

        return is_string($value) ? $value : '';
    }

    private function normalizeSecret(string $value): string
    {
        $value = trim($value);

        if (strlen($value) >= 2) {
            $first = $value[0];
            $last  = $value[strlen($value) - 1];

            if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                $value = trim(substr($value, 1, -1));
            }
        }

        return $value;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return $response;
    }
}