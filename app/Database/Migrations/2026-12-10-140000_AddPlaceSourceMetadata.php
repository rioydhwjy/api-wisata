<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

class AddPlaceSourceMetadata extends Migration
{
    public function up(): void
    {
        $this->forge->modifyColumn('places', [
            'price' => [
                'name'       => 'price',
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => null,
                'null'       => true,
            ],
        ]);
        $this->forge->addColumn('places', [
            'osm_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 12,
                'null'       => true,
            ],
            'osm_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 24,
                'null'       => true,
            ],
            'latitude' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,7',
                'null'       => true,
            ],
            'longitude' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,7',
                'null'       => true,
            ],
            'source_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
        ]);
    }

    public function down(): void
    {
        if ($this->db->table('places')->where('price', null)->countAllResults() > 0) {
            throw new RuntimeException('Cannot restore required prices while places have unknown prices.');
        }

        $this->forge->dropColumn('places', ['osm_type', 'osm_id', 'latitude', 'longitude', 'source_url']);
        $this->forge->modifyColumn('places', [
            'price' => [
                'name'       => 'price',
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0,
                'null'       => false,
            ],
        ]);
    }
}