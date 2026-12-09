<?php

namespace App\Models;

use CodeIgniter\Model;

class PlaceModel extends Model
{
    protected $table            = 'places';
    protected $primaryKey       = 'place_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['place_name', 'category', 'city', 'price'];

    // Tabel places di SQL tidak memiliki kolom created_at & updated_at
    protected $useTimestamps = false;

    // Validasi otomatis saat insert() dan update()
    protected $validationRules = [
        'place_id'   => 'permit_empty|is_natural_no_zero',
        'place_name' => 'required|min_length[3]|max_length[150]|is_unique[places.place_name,place_id,{place_id}]',
        'category'   => 'required|max_length[50]',
        'city'       => 'required|max_length[50]',
        'price'      => 'required|numeric|greater_than_equal_to[0]',
    ];

    protected $validationMessages = [
        'place_name' => [
            'required'   => 'Nama tempat wisata wajib diisi.',
            'min_length' => 'Nama tempat wisata minimal 3 karakter.',
            'is_unique'  => 'Nama tempat wisata sudah terdaftar.',
        ],
        'category' => [
            'required' => 'Kategori wajib diisi.',
        ],
        'city' => [
            'required' => 'Kota wajib diisi.',
        ],
        'price' => [
            'required'              => 'Harga tiket wajib diisi.',
            'numeric'               => 'Harga tiket harus berupa angka.',
            'greater_than_equal_to' => 'Harga tiket tidak boleh negatif (minimal 0).',
        ],
    ];
}