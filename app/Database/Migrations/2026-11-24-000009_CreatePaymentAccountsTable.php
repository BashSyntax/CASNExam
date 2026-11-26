<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentAccountsTable extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('payment_accounts')) {
            $this->forge->addField([
                'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'account_type'   => ['type' => 'VARCHAR', 'constraint' => 60],
                'account_number' => ['type' => 'VARCHAR', 'constraint' => 60],
                'account_holder' => ['type' => 'VARCHAR', 'constraint' => 120],
                'note'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'sort_order'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
                'is_active'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'created_at'     => ['type' => 'DATETIME', 'null' => true],
                'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('is_active');
            $this->forge->createTable('payment_accounts', true);
        }

        $table = $this->db->table('payment_accounts');
        if ($table->countAllResults() === 0) {
            $now = date('Y-m-d H:i:s');
            $table->insertBatch([
                [
                    'account_type'   => 'Bank BCA',
                    'account_number' => '1234567890',
                    'account_holder' => 'Admin CASNEXAM',
                    'note'           => 'Transfer Bank / BI-FAST',
                    'sort_order'     => 1,
                    'is_active'      => 1,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ],
                [
                    'account_type'   => 'DANA / GoPay / OVO',
                    'account_number' => '085155226633',
                    'account_holder' => 'Admin CASNEXAM',
                    'note'           => 'E-Wallet Bebas Admin',
                    'sort_order'     => 2,
                    'is_active'      => 1,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ],
            ]);
        }
    }

    public function down()
    {
        $this->forge->dropTable('payment_accounts', true);
    }
}

