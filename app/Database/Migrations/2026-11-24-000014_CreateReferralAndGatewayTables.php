<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReferralAndGatewayTables extends Migration
{
    public function up()
    {
        // 1. Add referral & phone columns to users
        $userFields = [];
        if (! $this->db->fieldExists('phone_number', 'users')) {
            $userFields['phone_number'] = [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
            ];
        }
        if (! $this->db->fieldExists('referral_code', 'users')) {
            $userFields['referral_code'] = [
                'type'       => 'VARCHAR',
                'constraint' => 24,
                'null'       => true,
            ];
        }
        if (! $this->db->fieldExists('referred_by', 'users')) {
            $userFields['referred_by'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ];
        }
        if (! $this->db->fieldExists('referral_bonus_days_earned', 'users')) {
            $userFields['referral_bonus_days_earned'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ];
        }
        if ($userFields !== []) {
            $this->forge->addColumn('users', $userFields);
        }

        // 2. referral_rewards table
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'referrer_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'referred_user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'order_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'bonus_days' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 3,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'credited',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('referrer_id');
        $this->forge->addKey('referred_user_id');
        $this->forge->addForeignKey('referrer_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('referred_user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('referral_rewards', true);

        // 3. Payment gateway columns on subscription_orders
        $orderFields = [];
        if (! $this->db->fieldExists('gateway_provider', 'subscription_orders')) {
            $orderFields['gateway_provider'] = [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
            ];
        }
        if (! $this->db->fieldExists('gateway_reference', 'subscription_orders')) {
            $orderFields['gateway_reference'] = [
                'type'       => 'VARCHAR',
                'constraint' => 120,
                'null'       => true,
            ];
        }
        if (! $this->db->fieldExists('gateway_checkout_url', 'subscription_orders')) {
            $orderFields['gateway_checkout_url'] = [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ];
        }
        if ($orderFields !== []) {
            $this->forge->addColumn('subscription_orders', $orderFields);
        }
    }

    public function down()
    {
        $this->forge->dropTable('referral_rewards', true);
        foreach (['gateway_checkout_url', 'gateway_reference', 'gateway_provider'] as $c) {
            if ($this->db->fieldExists($c, 'subscription_orders')) {
                $this->forge->dropColumn('subscription_orders', $c);
            }
        }
        foreach (['referral_bonus_days_earned', 'referred_by', 'referral_code', 'phone_number'] as $c) {
            if ($this->db->fieldExists($c, 'users')) {
                $this->forge->dropColumn('users', $c);
            }
        }
    }
}

