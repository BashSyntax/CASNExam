<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDailyQuizTables extends Migration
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
            'quiz_date' => [
                'type' => 'DATE',
            ],
            'question_ids' => [
                'type' => 'TEXT',
            ],
            'answers_json' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'total_questions' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 10,
            ],
            'correct_count' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'total_score' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'max_score' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 50,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'in_progress',
            ],
            'started_at' => [
                'type' => 'DATETIME',
            ],
            'completed_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['user_id', 'quiz_date']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('daily_quizzes', true);

        $userFields = [];
        if (! $this->db->fieldExists('daily_streak', 'users')) {
            $userFields['daily_streak'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ];
        }
        if (! $this->db->fieldExists('longest_streak', 'users')) {
            $userFields['longest_streak'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ];
        }
        if (! $this->db->fieldExists('last_daily_quiz_date', 'users')) {
            $userFields['last_daily_quiz_date'] = [
                'type' => 'DATE',
                'null' => true,
            ];
        }

        if ($userFields !== []) {
            $this->forge->addColumn('users', $userFields);
        }
    }

    public function down()
    {
        $this->forge->dropTable('daily_quizzes', true);
        foreach (['last_daily_quiz_date', 'longest_streak', 'daily_streak'] as $col) {
            if ($this->db->fieldExists($col, 'users')) {
                $this->forge->dropColumn('users', $col);
            }
        }
    }
}

