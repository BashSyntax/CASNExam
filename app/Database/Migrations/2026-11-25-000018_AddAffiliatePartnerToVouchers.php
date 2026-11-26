<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAffiliatePartnerToVouchers extends Migration
{
    public function up()
    {
        $fields = [];
        if (! $this->db->fieldExists('owner_user_id', 'vouchers')) {
            $fields['owner_user_id'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'is_active',
            ];
        }
        if (! $this->db->fieldExists('commission_percent', 'vouchers')) {
            $fields['commission_percent'] = [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'default'    => 0.00,
                'null'       => false,
                'after'      => 'owner_user_id',
            ];
        }

        if ($fields !== []) {
            $this->forge->addColumn('vouchers', $fields);
        }

        $driver = strtolower((string) $this->db->DBDriver);
        if (str_contains($driver, 'mysql')) {
            $idx = $this->db->query("SHOW INDEX FROM `vouchers` WHERE Key_name = 'idx_vouchers_owner_user_id'")->getResultArray();
            if ($idx === []) {
                $this->db->query('ALTER TABLE `vouchers` ADD KEY `idx_vouchers_owner_user_id` (`owner_user_id`)');
            }
        } else {
            $this->db->query('CREATE INDEX IF NOT EXISTS idx_vouchers_owner_user_id ON vouchers (owner_user_id)');
        }
    }

    public function down()
    {
        $driver = strtolower((string) $this->db->DBDriver);
        if (str_contains($driver, 'mysql')) {
            $idx = $this->db->query("SHOW INDEX FROM `vouchers` WHERE Key_name = 'idx_vouchers_owner_user_id'")->getResultArray();
            if ($idx !== []) {
                $this->db->query('ALTER TABLE `vouchers` DROP INDEX `idx_vouchers_owner_user_id`');
            }
        } else {
            $this->db->query('DROP INDEX IF EXISTS idx_vouchers_owner_user_id');
        }

        if ($this->db->fieldExists('commission_percent', 'vouchers')) {
            $this->forge->dropColumn('vouchers', 'commission_percent');
        }
        if ($this->db->fieldExists('owner_user_id', 'vouchers')) {
            $this->forge->dropColumn('vouchers', 'owner_user_id');
        }
    }
}

