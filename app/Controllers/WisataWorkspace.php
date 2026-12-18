<?php

namespace App\Controllers;

use App\Models\PlaceModel;
use App\Models\RatingModel;
use App\Models\UserModel;

class WisataWorkspace extends BaseController
{
    public function create(string $resource)
    {
        $model = $this->modelFor($resource);
        if ($model === null) {
            return $this->backWithError('Jenis data tidak dikenali.');
        }

        $data = $this->inputFor($resource);

        try {
            if ($resource === 'places' && $this->alreadyImported($data)) {
                return $this->backWithNotice('Tempat dari sumber ini sudah ada di katalog.');
            }

            if (! $model->insert($data)) {
                return $this->backWithError(implode(' ', $model->errors()) ?: 'Data tidak dapat disimpan.');
            }
        } catch (\Throwable) {
            return $this->backWithError('Database belum tersedia; data belum disimpan.');
        }

        return $this->backWithNotice('Data berhasil ditambahkan.');
    }

    public function update(string $resource, int $id)
    {
        $model = $this->modelFor($resource);
        if ($model === null) {
            return $this->backWithError('Jenis data tidak dikenali.');
        }
        try {
            if (! $model->find($id)) {
                return $this->backWithError('Data tidak ditemukan.');
            }

            if (! $model->update($id, $this->inputFor($resource))) {
                return $this->backWithError(implode(' ', $model->errors()) ?: 'Perubahan tidak tersimpan.');
            }
        } catch (\Throwable) {
            return $this->backWithError('Database belum tersedia; perubahan belum disimpan.');
        }

        return $this->backWithNotice('Data berhasil diperbarui.');
    }

    public function delete(string $resource, int $id)
    {
        $model = $this->modelFor($resource);
        if ($model === null) {
            return $this->backWithError('Jenis data tidak dikenali.');
        }

        try {
            if ($resource === 'places' && (new RatingModel())->where('place_id', $id)->countAllResults() > 0) {
                return $this->backWithError('Tempat masih digunakan oleh rating. Hapus rating terkait terlebih dahulu.');
            }
            if ($resource === 'users' && (new RatingModel())->where('user_id', $id)->countAllResults() > 0) {
                return $this->backWithError('Pengunjung masih memiliki rating. Hapus rating terkait terlebih dahulu.');
            }
            if (! $model->delete($id)) {
                return $this->backWithError('Data tidak dapat dihapus.');
            }
        } catch (\Throwable) {
            return $this->backWithError('Database belum tersedia; data belum dihapus.');
        }

        return $this->backWithNotice('Data berhasil dihapus.');
    }

    private function modelFor(string $resource): PlaceModel|UserModel|RatingModel|null
    {
        return match ($resource) {
            'places' => new PlaceModel(),
            'users' => new UserModel(),
            'ratings' => new RatingModel(),
            default => null,
        };
    }

    private function inputFor(string $resource): array
    {
        if ($resource === 'places') {
            $price = $this->request->getPost('price');
            $latitude = $this->request->getPost('latitude');
            $longitude = $this->request->getPost('longitude');

            return [
                'place_name' => trim((string) $this->request->getPost('place_name')),
                'category' => trim((string) $this->request->getPost('category')),
                'city' => trim((string) $this->request->getPost('city')),
                'price' => is_string($price) && trim($price) !== '' ? $price : null,
                'osm_type' => trim((string) $this->request->getPost('osm_type')) ?: null,
                'osm_id' => trim((string) $this->request->getPost('osm_id')) ?: null,
                'latitude' => is_string($latitude) && trim($latitude) !== '' ? $latitude : null,
                'longitude' => is_string($longitude) && trim($longitude) !== '' ? $longitude : null,
                'source_url' => trim((string) $this->request->getPost('source_url')),
            ];
        }

        if ($resource === 'users') {
            return [
                'location' => trim((string) $this->request->getPost('location')),
                'age' => (int) $this->request->getPost('age'),
                'data_origin' => 'operator',
            ];
        }

        return [
            'user_id' => (int) $this->request->getPost('user_id'),
            'place_id' => (int) $this->request->getPost('place_id'),
            'place_rating' => (int) $this->request->getPost('place_rating'),
            'data_origin' => 'operator',
        ];
    }

    private function alreadyImported(array $data): bool
    {
        if (empty($data['osm_type']) || empty($data['osm_id'])) {
            return false;
        }

        return (new PlaceModel())
            ->where('osm_type', $data['osm_type'])
            ->where('osm_id', $data['osm_id'])
            ->countAllResults() > 0;
    }

    private function backWithNotice(string $message)
    {
        session()->setFlashdata('workspaceNotice', $message);
        return redirect()->to(site_url('?' . http_build_query(['tab' => $this->currentTab()])));
    }

    private function backWithError(string $message)
    {
        session()->setFlashdata('workspaceError', $message);
        return redirect()->to(site_url('?' . http_build_query(['tab' => $this->currentTab()])));
    }

    private function currentTab(): string
    {
        $tab = $this->request->getPost('workspace_tab');

        return in_array($tab, ['places', 'users', 'ratings'], true) ? $tab : 'places';
    }
}