<?php

namespace App\Controllers\Api;

use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\RESTful\ResourceController;

class Places extends ResourceController
{
    protected $modelName = 'App\Models\PlaceModel';
    protected $format    = 'json';

    // Membaca body JSON, mengembalikan null jika kosong / format JSON salah
    private function getInput(): ?array
    {
        try {
            $input = $this->request->getJSON(true);
        } catch (HTTPException $e) {
            return null;
        }
        return empty($input) ? null : $input;
    }

    // GET /api/places (opsional: ?q=kata_kunci)
    public function index()
    {
        $q = $this->request->getGet('q');
        if ($q) {
            $this->model->groupStart()
                ->like('place_name', $q, 'both', null, true) // ILIKE (case-insensitive)
                ->orLike('category', $q, 'both', null, true)
                ->orLike('city', $q, 'both', null, true)
                ->groupEnd();
        }

        $data = $this->model->orderBy('place_id', 'ASC')->findAll();

        return $this->respond([
            'status'  => 200,
            'message' => 'Daftar tempat wisata',
            'total'   => count($data),
            'data'    => $data,
        ]);
    }

    // GET /api/places/{id}
    public function show($id = null)
    {
        $data = $this->model->find($id);
        if (! $data) {
            return $this->failNotFound("Tempat wisata dengan id {$id} tidak ditemukan.");
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Detail tempat wisata',
            'data'    => $data,
        ]);
    }

    // POST /api/places
    public function create()
    {
        $input = $this->getInput();
        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        if (! $this->model->insert($input)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respondCreated([
            'status'  => 201,
            'message' => 'Tempat wisata berhasil ditambahkan.',
            'data'    => $this->model->find($this->model->getInsertID()),
        ]);
    }

    // PUT/PATCH /api/places/{id}
    public function update($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Tempat wisata dengan id {$id} tidak ditemukan.");
        }

        $input = $this->getInput();
        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        $input['place_id'] = $id; // dibutuhkan oleh rule is_unique[...,place_id,{place_id}]

        if (! $this->model->update($id, $input)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Tempat wisata berhasil diperbarui.',
            'data'    => $this->model->find($id),
        ]);
    }

    // DELETE /api/places/{id}
    public function delete($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Tempat wisata dengan id {$id} tidak ditemukan.");
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'status'  => 200,
            'message' => "Tempat wisata dengan id {$id} berhasil dihapus.",
        ]);
    }
}