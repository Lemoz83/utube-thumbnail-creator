<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGenerationLogs extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'thumbnail_path' => ['type' => 'VARCHAR', 'constraint' => 255],
            'portrait_path' => ['type' => 'VARCHAR', 'constraint' => 255],
            'prompt' => ['type' => 'TEXT'],
            'result_path' => ['type' => 'VARCHAR', 'constraint' => 255],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('generation_logs', true);
    }

    public function down()
    {
        $this->forge->dropTable('generation_logs', true);
    }
}
