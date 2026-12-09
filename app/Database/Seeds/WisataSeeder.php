<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class WisataSeeder extends Seeder
{
    public function run()
    {
        $places = [
            ['place_name' => 'Monumen Nasional', 'category' => 'Budaya', 'city' => 'Jakarta', 'price' => 20000.00],
            ['place_name' => 'Kota Tua', 'category' => 'Budaya', 'city' => 'Jakarta', 'price' => 0.00],
            ['place_name' => 'Taman Impian Jaya Ancol', 'category' => 'Taman Hiburan', 'city' => 'Jakarta', 'price' => 25000.00],
        ];
        $this->db->table('places')->insertBatch($places);

        $users = [
            ['location' => 'Semarang, Jawa Tengah', 'age' => 20],
            ['location' => 'Bekasi, Jawa Barat', 'age' => 21],
        ];
        $this->db->table('users')->insertBatch($users);

        $ratings = [
            ['user_id' => 1, 'place_id' => 1, 'place_rating' => 5],
            ['user_id' => 2, 'place_id' => 3, 'place_rating' => 4],
        ];
        $this->db->table('ratings')->insertBatch($ratings);
    }
}