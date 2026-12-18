<?php

namespace App\Models;

use CodeIgniter\Model;

class RatingModel extends Model
{
    protected $table            = 'ratings';
    protected $primaryKey       = 'rating_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['user_id', 'place_id', 'place_rating', 'data_origin'];
    protected $useTimestamps    = false;

    protected $validationRules = [
        'rating_id'    => 'permit_empty|is_natural_no_zero',
        'user_id'      => 'required|integer|is_not_unique[users.user_id]',
        'place_id'     => 'required|integer|is_not_unique[places.place_id]',
        'place_rating' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
    ];

    protected $validationMessages = [
        'user_id' => [
            'required'      => 'User ID wajib diisi.',
            'is_not_unique' => 'User ID tidak ditemukan di tabel users.',
        ],
        'place_id' => [
            'required'      => 'Place ID wajib diisi.',
            'is_not_unique' => 'Place ID tidak ditemukan di tabel places.',
        ],
        'place_rating' => [
            'required'              => 'Rating wajib diisi.',
            'greater_than_equal_to' => 'Rating minimal 1.',
            'less_than_equal_to'    => 'Rating maksimal 5.',
        ],
    ];
}