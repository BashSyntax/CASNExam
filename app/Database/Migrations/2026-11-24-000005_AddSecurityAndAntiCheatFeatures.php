<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSecurityAndAntiCheatFeatures extends Migration
{
    public function up()
    {
        // 1. Add single-session, brute-force lock, and account expiry columns to users
        if (! $this->db->fieldExists('active_session_token', 'users')) {
            $this->forge->addColumn('users', [
                'active_session_token' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 64,
                    'null'       => true,
                    'after'      => 'enforce_hardware_lock',
                ],
                'failed_login_attempts' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                    'after'      => 'active_session_token',
                ],
                'locked_until' => [
                    'type'  => 'DATETIME',
                    'null'  => true,
                    'after' => 'failed_login_attempts',
                ],
                'expires_at' => [
                    'type'  => 'DATETIME',
                    'null'  => true,
                    'after' => 'is_active',
                ],
            ]);
        }

        // 2. Add question_order & tab_switch_count to exam_attempts
        if (! $this->db->fieldExists('question_order', 'exam_attempts')) {
            $this->forge->addColumn('exam_attempts', [
                'question_order' => [
                    'type'  => 'TEXT',
                    'null'  => true,
                    'after' => 'participant_name',
                ],
                'tab_switch_count' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                    'after'      => 'is_passed',
                ],
            ]);
        }

        // 3. Create hardware_change_requests table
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
            'old_hardware_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 64,
                'null'       => true,
            ],
            'requested_hardware_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 64,
            ],
            'requested_hardware_label' => [
                'type'       => 'VARCHAR',
                'constraint' => 180,
                'null'       => true,
            ],
            'reason' => [
                'type' => 'TEXT',
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'pending',
            ],
            'reviewed_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'review_note' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'reviewed_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'ip_address' => [
                'type'       => 'VARCHAR',
                'constraint' => 45,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('reviewed_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('hardware_change_requests', true);
    }

    public function down()
    {
        $this->forge->dropTable('hardware_change_requests', true);

        if ($this->db->fieldExists('question_order', 'exam_attempts')) {
            $this->forge->dropColumn('exam_attempts', ['question_order', 'tab_switch_count']);
        }

        if ($this->db->fieldExists('active_session_token', 'users')) {
            $this->forge->dropColumn('users', [
                'active_session_token',
                'failed_login_attempts',
                'locked_until',
                'expires_at',
            ]);
        }
    }
}

