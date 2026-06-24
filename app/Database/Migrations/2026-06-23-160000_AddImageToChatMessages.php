<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddImageToChatMessages extends Migration
{
    public function up()
    {
        $fields = [
            'image' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'after'      => 'message',
            ],
        ];
        $this->forge->addColumn('chat_messages', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('chat_messages', 'image');
    }
}
