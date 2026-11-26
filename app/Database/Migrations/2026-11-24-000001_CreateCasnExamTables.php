<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCasnExamTables extends Migration
{
    public function up()
    {
        // 1. categories
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'code' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'unique'     => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
            ],
            'short_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 40,
            ],
            'exam_group' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'SKD',
            ],
            'scoring_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'fixed',
            ],
            'passing_grade' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'max_score' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 100,
            ],
            'official_question_count' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 30,
            ],
            'badge_color' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'primary',
            ],
            'icon' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'bi-book',
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'regulation_ref' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'sort_order' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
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
        $this->forge->createTable('categories', true);

        // 2. topics
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'category_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'slug' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'unique'     => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'description' => [
                'type' => 'TEXT',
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
        $this->forge->addKey('category_id');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('topics', true);

        // 3. exam_packages
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'slug' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
                'unique'     => true,
            ],
            'title' => [
                'type'       => 'VARCHAR',
                'constraint' => 180,
            ],
            'subtitle' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'exam_group' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'SKD',
            ],
            'mode' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'tryout',
            ],
            'duration_minutes' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 30,
            ],
            'passing_info' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'badge_color' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'primary',
            ],
            'is_featured' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'description' => [
                'type' => 'TEXT',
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
        $this->forge->createTable('exam_packages', true);

        // 4. questions
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'category_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'topic_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'question_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 40,
                'unique'     => true,
            ],
            'question_text' => [
                'type' => 'TEXT',
            ],
            'question_svg' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'option_a' => [
                'type' => 'TEXT',
            ],
            'option_b' => [
                'type' => 'TEXT',
            ],
            'option_c' => [
                'type' => 'TEXT',
            ],
            'option_d' => [
                'type' => 'TEXT',
            ],
            'option_e' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'score_a' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'score_b' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'score_c' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'score_d' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'score_e' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'correct_option' => [
                'type'       => 'CHAR',
                'constraint' => 1,
                'default'    => 'A',
            ],
            'explanation' => [
                'type' => 'TEXT',
            ],
            'difficulty' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'sedang',
            ],
            'source_reference' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'year_tag' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'default'    => '2025',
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
        $this->forge->addKey('category_id');
        $this->forge->addKey('topic_id');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('topic_id', 'topics', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('questions', true);

        // 5. package_questions
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'package_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'question_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'sort_order' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['package_id', 'question_id']);
        $this->forge->addForeignKey('package_id', 'exam_packages', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('question_id', 'questions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('package_questions', true);

        // 6. exam_attempts
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'attempt_token' => [
                'type'       => 'VARCHAR',
                'constraint' => 64,
                'unique'     => true,
            ],
            'package_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'participant_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
                'default'    => 'Peserta CASN',
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'in_progress',
            ],
            'started_at' => [
                'type' => 'DATETIME',
            ],
            'expires_at' => [
                'type' => 'DATETIME',
            ],
            'finished_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'duration_seconds' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'total_questions' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'answered_count' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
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
            'max_possible_score' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'twk_score' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'tiu_score' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'tkp_score' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'other_score' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'is_passed' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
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
        $this->forge->addKey('package_id');
        $this->forge->addForeignKey('package_id', 'exam_packages', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('exam_attempts', true);

        // 7. attempt_answers
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'attempt_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'question_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'selected_option' => [
                'type'       => 'CHAR',
                'constraint' => 1,
                'null'       => true,
            ],
            'score_earned' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'is_flagged' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'answered_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['attempt_id', 'question_id']);
        $this->forge->addForeignKey('attempt_id', 'exam_attempts', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('question_id', 'questions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('attempt_answers', true);

        // 8. references_catalog
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'title' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
            ],
            'ref_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'issuer' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'year' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
            ],
            'summary' => [
                'type' => 'TEXT',
            ],
            'key_points' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'url' => [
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
        $this->forge->createTable('references_catalog', true);
    }

    public function down()
    {
        $this->forge->dropTable('attempt_answers', true);
        $this->forge->dropTable('exam_attempts', true);
        $this->forge->dropTable('package_questions', true);
        $this->forge->dropTable('questions', true);
        $this->forge->dropTable('exam_packages', true);
        $this->forge->dropTable('topics', true);
        $this->forge->dropTable('categories', true);
        $this->forge->dropTable('references_catalog', true);
    }
}

