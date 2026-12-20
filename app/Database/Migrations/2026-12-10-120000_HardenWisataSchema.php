<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class HardenWisataSchema extends Migration
{
    public function up()
    {
        if ($this->db->DBDriver !== 'SQLite3') {
            $this->forge->modifyColumn('users', [
                'age' => [
                    'name' => 'age',
                    'type' => 'INT',
                    'null' => false,
                ],
            ]);

            $this->forge->modifyColumn('ratings', [
                'user_id' => [
                    'name' => 'user_id',
                    'type' => 'INT',
                    'null' => false,
                ],
                'place_id' => [
                    'name' => 'place_id',
                    'type' => 'INT',
                    'null' => false,
                ],
                'place_rating' => [
                    'name' => 'place_rating',
                    'type' => 'INT',
                    'null' => false,
                ],
            ]);
        }

        $this->db->query('CREATE UNIQUE INDEX uq_places_place_name ON places (place_name)');
    }

    public function down()
    {
        if ($this->db->DBDriver === 'MySQLi') {
            $this->db->query('DROP INDEX uq_places_place_name ON places');
        } else {
            $this->db->query('DROP INDEX IF EXISTS uq_places_place_name');
        }

        if ($this->db->DBDriver !== 'SQLite3') {
            $this->forge->modifyColumn('users', [
                'age' => [
                    'name' => 'age',
                    'type' => 'INT',
                    'null' => true,
                ],
            ]);

            $this->forge->modifyColumn('ratings', [
                'user_id' => [
                    'name' => 'user_id',
                    'type' => 'INT',
                    'null' => true,
                ],
                'place_id' => [
                    'name' => 'place_id',
                    'type' => 'INT',
                    'null' => true,
                ],
                'place_rating' => [
                    'name' => 'place_rating',
                    'type' => 'INT',
                    'null' => true,
                ],
            ]);
        }
    }
}