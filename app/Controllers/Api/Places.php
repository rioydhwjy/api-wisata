<?php

namespace App\Controllers\Api;

use App\Models\RatingModel;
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
            $input = $this->request->getJSON();
        } catch (HTTPException $e) {
            return null;
        }

        return $input instanceof \stdClass ? get_object_vars($input) ?: null : null;
    }

    // GET /api/places (opsional: ?q=kata_kunci)
    public function index()
    {
        $qParam = $this->request->getGet('q');
        $q = is_string($qParam) ? mb_substr(trim($qParam), 0, 100) : '';
        if ($q !== '') {
            $this->model->groupStart()
                ->like('place_name', $q, 'both', null, true) // ILIKE (case-insensitive)
                ->orLike('category', $q, 'both', null, true)
                ->orLike('city', $q, 'both', null, true)
                ->groupEnd();
        }

        $this->model->where('source_url IS NOT NULL');

        $page = min(1000000, max(1, (int) $this->request->getGet('page')));
        $perPage = min(100, max(1, (int) ($this->request->getGet('per_page') ?? 20)));
        $data = $this->model->orderBy('place_id', 'ASC')->paginate($perPage, 'default', $page);

        return $this->respond([
            'status'  => 200,
            'message' => 'Daftar tempat wisata',
            'total'   => $this->model->pager->getTotal(),
            'page'    => $page,
            'per_page'=> $perPage,
            'data'    => $data,
        ]);
    }

    // GET /api/places/{id}
    public function show($id = null)
    {
        $data = $this->model->find($id);
        if (! $data || empty($data['source_url'])) {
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
        $existing = $this->model->find($id);
        if (! $existing) {
            return $this->failNotFound("Tempat wisata dengan id {$id} tidak ditemukan.");
        }

        $input = $this->getInput();
        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        unset($input['place_id']);
        if ($this->request->getMethod(true) === 'PATCH') {
            $input = array_replace($existing, $input);
        }
        $input['place_id'] = $id;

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

        if ((new RatingModel())->where('place_id', $id)->countAllResults() > 0) {
            return $this->fail('Tempat wisata tidak dapat dihapus karena masih digunakan.', 409);
        }

        if (! $this->model->delete($id)) {
            return $this->fail('Tempat wisata tidak dapat dihapus karena masih digunakan.', 409);
        }

        return $this->respondDeleted([
            'status'  => 200,
            'message' => "Tempat wisata dengan id {$id} berhasil dihapus.",
        ]);
    }
}