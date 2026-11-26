<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateVoucherPayoutsTable extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('voucher_payouts')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'voucher_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'owner_user_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'amount' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'default'    => 0,
                ],
                'payment_channel' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 80,
                    'null'       => true,
                ],
                'note' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'paid_at' => [
                    'type' => 'DATETIME',
                    'null' => false,
                ],
                'created_by' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('voucher_id');
            $this->forge->addKey('owner_user_id');
            $this->forge->createTable('voucher_payouts', true);
        }

        // Seed default Maintenance Mode & Global Announcement Banner settings if absent
        $now      = date('Y-m-d H:i:s');
        $defaults = [
            'maintenance_mode' => [
                'value' => '0',
                'desc'  => '1 = Aktifkan mode pemeliharaan (HTTP 503 untuk pengunjung non-Admin); 0 = Normal',
            ],
            'maintenance_message' => [
                'value' => 'CASNEXAM sedang melakukan pemeliharaan sistem dan pembaruan bank soal. Silakan kembali beberapa saat lagi.',
                'desc'  => 'Pesan yang tampil saat Mode Pemeliharaan aktif',
            ],
            'announcement_enabled' => [
                'value' => '0',
                'desc'  => '1 = Tampilkan banner pengumuman global di bagian atas situs; 0 = Sembunyikan',
            ],
            'announcement_text' => [
                'value' => '',
                'desc'  => 'Teks pengumuman global (mis. promo voucher atau jadwal Tryout Akbar)',
            ],
            'announcement_type' => [
                'value' => 'info',
                'desc'  => 'Warna banner pengumuman global: info, success, warning, danger, primary',
            ],
            'announcement_link' => [
                'value' => '',
                'desc'  => 'Tautan opsional pada tombol banner pengumuman global',
            ],
        ];

        foreach ($defaults as $key => $cfg) {
            $exists = $this->db->table('app_settings')->where('setting_key', $key)->countAllResults();
            if ($exists === 0) {
                $this->db->table('app_settings')->insert([
                    'setting_key'   => $key,
                    'setting_value' => $cfg['value'],
                    'description'   => $cfg['desc'],
                    'updated_at'    => $now,
                ]);
            }
        }
    }

    public function down()
    {
        if ($this->db->tableExists('voucher_payouts')) {
            $this->forge->dropTable('voucher_payouts', true);
        }
    }
}

