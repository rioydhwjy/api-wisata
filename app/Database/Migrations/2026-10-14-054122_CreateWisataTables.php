<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWisataTables extends Migration
{
    public function up()
    {
        // 1. Tabel places
        $this->forge->addField([
            'place_id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'place_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'category' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'city' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'price' => [
                'type'       => 'NUMERIC',
                'constraint' => '12,2',
                'default'    => 0,
            ],
        ]);
        $this->forge->addPrimaryKey('place_id');
        $this->forge->createTable('places', true);

        // 2. Tabel users
        $this->forge->addField([
            'user_id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'location' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'age' => [
                'type' => 'INT',
                'null' => false,
            ],
        ]);
        $this->forge->addPrimaryKey('user_id');
        $this->forge->createTable('users', true);

        // 3. Tabel ratings
        $this->forge->addField([
            'rating_id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'user_id' => [
                'type' => 'INT',
                'null' => false,
            ],
            'place_id' => [
                'type' => 'INT',
                'null' => false,
            ],
            'place_rating' => [
                'type' => 'INT',
                'null' => false,
            ],
        ]);
        $this->forge->addPrimaryKey('rating_id');
        $this->forge->addForeignKey('user_id', 'users', 'user_id');
        $this->forge->addForeignKey('place_id', 'places', 'place_id');
        $this->forge->createTable('ratings', true);
    }

    public function down()
    {
        $this->forge->dropTable('ratings', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('places', true);
    }
}