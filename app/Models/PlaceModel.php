<?php

namespace App\Models;

use CodeIgniter\Model;

class PlaceModel extends Model
{
    protected $table            = 'places';
    protected $primaryKey       = 'place_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'place_name',
        'category',
        'city',
        'price',
        'osm_type',
        'osm_id',
        'latitude',
        'longitude',
        'source_url',
    ];

    // Tabel places di SQL tidak memiliki kolom created_at & updated_at
    protected $useTimestamps = false;

    // Validasi otomatis saat insert() dan update()
    protected $validationRules = [
        'place_id'   => 'permit_empty|is_natural_no_zero',
        'place_name' => 'required|min_length[3]|max_length[150]|is_unique[places.place_name,place_id,{place_id}]',
        'category'   => 'required|max_length[50]',
        'city'       => 'required|max_length[50]',
        'price'      => 'permit_empty|numeric|greater_than_equal_to[0]',
        'osm_type'   => 'permit_empty|in_list[node,way,relation]',
        'osm_id'     => 'permit_empty|max_length[24]',
        'latitude'   => 'permit_empty|numeric|greater_than_equal_to[-90]|less_than_equal_to[90]',
        'longitude'  => 'permit_empty|numeric|greater_than_equal_to[-180]|less_than_equal_to[180]',
        'source_url' => 'required|valid_url|max_length[255]',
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
            'numeric'               => 'Harga tiket harus berupa angka.',
            'greater_than_equal_to' => 'Harga tiket tidak boleh negatif (minimal 0).',
        ],
    ];
}