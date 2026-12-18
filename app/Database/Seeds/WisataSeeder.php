<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use RuntimeException;
use Throwable;

class WisataSeeder extends Seeder
{
    public function run()
    {
        $places = [
            ['place_name' => 'Monumen Nasional', 'category' => 'Budaya', 'city' => 'Jakarta', 'price' => 20000],
            ['place_name' => 'Kota Tua', 'category' => 'Budaya', 'city' => 'Jakarta', 'price' => 0],
            ['place_name' => 'Taman Impian Jaya Ancol', 'category' => 'Taman Hiburan', 'city' => 'Jakarta', 'price' => 25000],
        ];
        $users = [
            ['location' => 'Semarang, Jawa Tengah', 'age' => 20],
            ['location' => 'Bekasi, Jawa Barat', 'age' => 21],
        ];

        $this->db->transBegin();

        try {
            $placeIds = [];
            foreach ($places as $place) {
                $placeIds[$place['place_name']] = $this->findOrCreate('places', $place, 'place_name', 'place_id');
            }

            $userIds = [];
            foreach ($users as $user) {
                $userIds[] = $this->findOrCreate('users', $user, ['location', 'age'], 'user_id');
            }

            $ratings = [
                ['user_id' => $userIds[0], 'place_id' => $placeIds['Monumen Nasional'], 'place_rating' => 5],
                ['user_id' => $userIds[1], 'place_id' => $placeIds['Taman Impian Jaya Ancol'], 'place_rating' => 4],
            ];

            foreach ($ratings as $rating) {
                $this->findOrCreate('ratings', $rating, ['user_id', 'place_id'], 'rating_id');
            }

            if (! $this->db->transStatus()) {
                throw new RuntimeException('Seeder wisata gagal disimpan.');
            }

            $this->db->transCommit();
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }

    private function findOrCreate(string $table, array $data, string|array $keys, string $primaryKey): int
    {
        $builder = $this->db->table($table)->select($primaryKey);
        foreach ((array) $keys as $key) {
            $builder->where($key, $data[$key]);
        }

        $existing = $builder->get()->getRowArray();
        if ($existing !== null) {
            return (int) $existing[$primaryKey];
        }

        if (! $this->db->table($table)->insert($data)) {
            throw new RuntimeException("Seeder gagal menambahkan data ke tabel {$table}.");
        }

        $builder = $this->db->table($table)->select($primaryKey);
        foreach ((array) $keys as $key) {
            $builder->where($key, $data[$key]);
        }

        $created = $builder->get()->getRowArray();
        if ($created === null) {
            throw new RuntimeException("Data seeder pada tabel {$table} tidak ditemukan setelah insert.");
        }

        return (int) $created[$primaryKey];
    }
}