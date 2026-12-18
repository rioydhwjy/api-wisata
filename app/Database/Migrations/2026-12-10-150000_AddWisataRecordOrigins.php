<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWisataRecordOrigins extends Migration
{
    public function up(): void
    {
        foreach (['users', 'ratings'] as $table) {
            $this->forge->addColumn($table, [
                'data_origin' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'legacy',
                    'null'       => false,
                ],
            ]);
        }
    }

    public function down(): void
    {
        $this->forge->dropColumn('ratings', 'data_origin');
        $this->forge->dropColumn('users', 'data_origin');
    }
}