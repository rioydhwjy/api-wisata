<?php

namespace App\Controllers\Api;

use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\RESTful\ResourceController;

class Ratings extends ResourceController
{
    protected $modelName = 'App\Models\RatingModel';
    protected $format    = 'json';

    private function getInput(): ?array
    {
        try {
            $input = $this->request->getJSON();
        } catch (HTTPException $e) {
            return null;
        }

        return $input instanceof \stdClass ? get_object_vars($input) ?: null : null;
    }

    public function index()
    {
        $this->model->where('data_origin', 'operator');
        $page = min(1000000, max(1, (int) $this->request->getGet('page')));
        $perPage = min(100, max(1, (int) ($this->request->getGet('per_page') ?? 20)));
        $data = $this->model->orderBy('rating_id', 'ASC')->paginate($perPage, 'default', $page);

        return $this->respond([
            'status'  => 200,
            'message' => 'Daftar rating wisata',
            'total'   => $this->model->pager->getTotal(),
            'page'    => $page,
            'per_page'=> $perPage,
            'data'    => $data,
        ]);
    }

    public function show($id = null)
    {
        $data = $this->model->find($id);
        if (! $data || ($data['data_origin'] ?? null) !== 'operator') {
            return $this->failNotFound("Rating dengan id {$id} tidak ditemukan.");
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Detail rating wisata',
            'data'    => $data,
        ]);
    }

    public function create()
    {
        $input = $this->getInput();
        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        $input['data_origin'] = 'operator';

        if (! $this->model->insert($input)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respondCreated([
            'status'  => 201,
            'message' => 'Rating berhasil ditambahkan.',
            'data'    => $this->model->find($this->model->getInsertID()),
        ]);
    }

    public function update($id = null)
    {
        $existing = $this->model->find($id);
        if (! $existing) {
            return $this->failNotFound("Rating dengan id {$id} tidak ditemukan.");
        }

        $input = $this->getInput();
        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        unset($input['rating_id'], $input['data_origin']);
        if ($this->request->getMethod(true) === 'PATCH') {
            $input = array_replace($existing, $input);
        }
        $input['rating_id'] = $id;

        if (! $this->model->update($id, $input)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Rating berhasil diperbarui.',
            'data'    => $this->model->find($id),
        ]);
    }

    public function delete($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Rating dengan id {$id} tidak ditemukan.");
        }

        if (! $this->model->delete($id)) {
            return $this->fail('Rating tidak dapat dihapus.', 409);
        }

        return $this->respondDeleted([
            'status'  => 200,
            'message' => "Rating dengan id {$id} berhasil dihapus.",
        ]);
    }
}