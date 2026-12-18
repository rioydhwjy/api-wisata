<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'user_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['location', 'age', 'data_origin'];
    protected $useTimestamps    = false;

    protected $validationRules = [
        'user_id'  => 'permit_empty|is_natural_no_zero',
        'location' => 'required|min_length[3]|max_length[100]',
        'age'      => 'required|integer|greater_than_equal_to[1]',
    ];

    protected $validationMessages = [
        'location' => [
            'required'   => 'Lokasi wajib diisi.',
            'min_length' => 'Lokasi minimal 3 karakter.',
        ],
        'age' => [
            'required'              => 'Umur wajib diisi.',
            'integer'               => 'Umur harus berupa bilangan bulat.',
            'greater_than_equal_to' => 'Umur minimal 1 tahun.',
        ],
    ];
}