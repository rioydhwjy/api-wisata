<?php

namespace App\Controllers\Api;

use App\Models\RatingModel;
use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\RESTful\ResourceController;

class Users extends ResourceController
{
    protected $modelName = 'App\Models\UserModel';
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
        $qParam = $this->request->getGet('q');
        $q = is_string($qParam) ? mb_substr(trim($qParam), 0, 100) : '';
        if ($q !== '') {
            $this->model->like('location', $q, 'both', null, true);
        }

        $page = min(1000000, max(1, (int) $this->request->getGet('page')));
        $perPage = min(100, max(1, (int) ($this->request->getGet('per_page') ?? 20)));
        $data = $this->model->orderBy('user_id', 'ASC')->paginate($perPage, 'default', $page);

        return $this->respond([
            'status'  => 200,
            'message' => 'Daftar user',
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
            return $this->failNotFound("User dengan id {$id} tidak ditemukan.");
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Detail user',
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
            'message' => 'User berhasil ditambahkan.',
            'data'    => $this->model->find($this->model->getInsertID()),
        ]);
    }

    public function update($id = null)
    {
        $existing = $this->model->find($id);
        if (! $existing) {
            return $this->failNotFound("User dengan id {$id} tidak ditemukan.");
        }

        $input = $this->getInput();
        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        unset($input['user_id'], $input['data_origin']);
        if ($this->request->getMethod(true) === 'PATCH') {
            $input = array_replace($existing, $input);
        }
        $input['user_id'] = $id;

        if (! $this->model->update($id, $input)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'User berhasil diperbarui.',
            'data'    => $this->model->find($id),
        ]);
    }

    public function delete($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("User dengan id {$id} tidak ditemukan.");
        }

        if ((new RatingModel())->where('user_id', $id)->countAllResults() > 0) {
            return $this->fail('User tidak dapat dihapus karena masih memiliki rating.', 409);
        }

        if (! $this->model->delete($id)) {
            return $this->fail('User tidak dapat dihapus karena masih memiliki rating.', 409);
        }

        return $this->respondDeleted([
            'status'  => 200,
            'message' => "User dengan id {$id} berhasil dihapus.",
        ]);
    }
}