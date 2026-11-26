<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateQuestionBookmarksTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'question_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'note' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'question_id']);
        $this->forge->addKey('question_id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('question_id', 'questions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('question_bookmarks', true);

        if (! $this->db->fieldExists('leaderboard_anonymous', 'users')) {
            $this->forge->addColumn('users', [
                'leaderboard_anonymous' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                    'after'      => 'target_formasi',
                ],
            ]);
        }
    }

    public function down()
    {
        $this->forge->dropTable('question_bookmarks', true);
        if ($this->db->fieldExists('leaderboard_anonymous', 'users')) {
            $this->forge->dropColumn('users', 'leaderboard_anonymous');
        }
    }
}

