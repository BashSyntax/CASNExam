<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSubscriptionBillingTables extends Migration
{
    public function up()
    {
        // 1. subscription_packages
        if (! $this->db->tableExists('subscription_packages')) {
            $this->forge->addField([
                'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'package_key' => ['type' => 'VARCHAR', 'constraint' => 40],
                'label'       => ['type' => 'VARCHAR', 'constraint' => 80],
                'days'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
                'price'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
                'badge'       => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'Paket'],
                'color'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'primary'],
                'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'sort_order'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
                'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'created_at'  => ['type' => 'DATETIME', 'null' => true],
                'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('package_key');
            $this->forge->createTable('subscription_packages', true);
        }

        // 2. vouchers
        if (! $this->db->tableExists('vouchers')) {
            $this->forge->addField([
                'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'code'           => ['type' => 'VARCHAR', 'constraint' => 40],
                'description'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'discount_type'  => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'percent'], // percent, fixed, bonus_days
                'discount_value' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
                'max_uses'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'used_count'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
                'expires_at'     => ['type' => 'DATETIME', 'null' => true],
                'is_active'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'created_by'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'created_at'     => ['type' => 'DATETIME', 'null' => true],
                'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('code');
            $this->forge->createTable('vouchers', true);
        }

        // 3. subscription_orders
        if (! $this->db->tableExists('subscription_orders')) {
            $this->forge->addField([
                'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'invoice_code'    => ['type' => 'VARCHAR', 'constraint' => 40],
                'user_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'package_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'package_key'     => ['type' => 'VARCHAR', 'constraint' => 40],
                'package_label'   => ['type' => 'VARCHAR', 'constraint' => 80],
                'days'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
                'bonus_days'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
                'base_price'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
                'discount_amount' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
                'final_amount'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
                'voucher_code'    => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
                'payment_method'  => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'transfer'],
                'proof_path'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'proof_note'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'status'          => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'pending'], // pending, waiting_verification, approved, rejected, cancelled
                'reviewed_by'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'review_note'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'paid_at'         => ['type' => 'DATETIME', 'null' => true],
                'reviewed_at'     => ['type' => 'DATETIME', 'null' => true],
                'new_expires_at'  => ['type' => 'DATETIME', 'null' => true],
                'created_at'      => ['type' => 'DATETIME', 'null' => true],
                'updated_at'      => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('invoice_code');
            $this->forge->addKey('user_id');
            $this->forge->addKey('status');
            $this->forge->addKey('created_at');
            $this->forge->createTable('subscription_orders', true);
        }

        $now = date('Y-m-d H:i:s');

        // Seed default renewal packages if empty
        $pkgTable = $this->db->table('subscription_packages');
        if ($pkgTable->countAllResults() === 0) {
            $pkgTable->insertBatch([
                [
                    'package_key' => '1d',
                    'label'       => '1 Hari',
                    'days'        => 1,
                    'price'       => 2000,
                    'badge'       => 'Harian',
                    'color'       => 'secondary',
                    'description' => 'Akses penuh seluruh bank soal, materi & simulasi CAT selama 24 jam.',
                    'sort_order'  => 1,
                    'is_active'   => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'package_key' => '5d',
                    'label'       => '5 Hari',
                    'days'        => 5,
                    'price'       => 5000,
                    'badge'       => 'Hemat',
                    'color'       => 'info',
                    'description' => 'Cocok untuk persiapan intensif mingguan menjelang tes SKD/PPPK.',
                    'sort_order'  => 2,
                    'is_active'   => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'package_key' => '15d',
                    'label'       => '15 Hari',
                    'days'        => 15,
                    'price'       => 10000,
                    'badge'       => 'Populer',
                    'color'       => 'primary',
                    'description' => 'Latihan rutin setengah bulan dengan akses penuh semua paket tryout.',
                    'sort_order'  => 3,
                    'is_active'   => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'package_key' => 'unlimited',
                    'label'       => 'Unlimited (Tanpa Batas)',
                    'days'        => 0,
                    'price'       => 30000,
                    'badge'       => 'Terbaik',
                    'color'       => 'success',
                    'description' => 'Sekali bayar, akses selamanya tanpa masa kedaluwarsa akun.',
                    'sort_order'  => 4,
                    'is_active'   => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
            ]);
        }

        // Seed starter promo voucher if empty
        $vTable = $this->db->table('vouchers');
        if ($vTable->countAllResults() === 0) {
            $vTable->insert([
                'code'           => 'CASN2026',
                'description'    => 'Promo Pembukaan CASNEXAM — Diskon 20% semua paket perpanjangan',
                'discount_type'  => 'percent',
                'discount_value' => 20,
                'max_uses'       => 200,
                'used_count'     => 0,
                'expires_at'     => null,
                'is_active'      => 1,
                'created_by'     => null,
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
        }

        // Seed payment info defaults in app_settings
        if ($this->db->tableExists('app_settings')) {
            $sTable   = $this->db->table('app_settings');
            $defaults = [
                'payment_bank_info' => [
                    'value' => "Transfer Bank / E-Wallet:\n- BCA: 1234567890 a.n. Admin CASNEXAM\n- DANA / GoPay / OVO: 085155226633\nMohon sertakan kode invoice di berita transfer.",
                    'desc'  => 'Informasi rekening bank / e-wallet untuk pembayaran perpanjangan masa aktif',
                ],
                'payment_qris_image' => [
                    'value' => '',
                    'desc'  => 'Path relatif gambar QRIS di public/uploads/qris/ (opsional)',
                ],
            ];
            foreach ($defaults as $key => $cfg) {
                if (! $sTable->where('setting_key', $key)->get()->getRowArray()) {
                    $sTable->insert([
                        'setting_key'   => $key,
                        'setting_value' => $cfg['value'],
                        'description'   => $cfg['desc'],
                        'updated_by'    => null,
                        'updated_at'    => $now,
                    ]);
                }
            }
        }
    }

    public function down()
    {
        $this->forge->dropTable('subscription_orders', true);
        $this->forge->dropTable('vouchers', true);
        $this->forge->dropTable('subscription_packages', true);

        if ($this->db->tableExists('app_settings')) {
            $this->db->table('app_settings')
                ->whereIn('setting_key', ['payment_bank_info', 'payment_qris_image'])
                ->delete();
        }
    }
}

