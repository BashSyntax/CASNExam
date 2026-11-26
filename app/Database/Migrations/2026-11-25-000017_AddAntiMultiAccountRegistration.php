<?php

namespace App\Database\Migrations;

use App\Models\UserModel;
use CodeIgniter\Database\Migration;

class AddAntiMultiAccountRegistration extends Migration
{
    public function up()
    {
        // 1. Add registered_ip column to users table if not present
        if (! $this->db->fieldExists('registered_ip', 'users')) {
            $this->forge->addColumn('users', [
                'registered_ip' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 45,
                    'null'       => true,
                    'after'      => 'last_login_ip',
                ],
            ]);
        }

        // 2. Normalize existing phone_number values to standard digits (62xxx) & deduplicate safely
        $rows = $this->db->table('users')
            ->select('id, phone_number')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $seen = [];
        foreach ($rows as $r) {
            $raw  = $r['phone_number'] ?? null;
            $norm = UserModel::normalizePhone($raw);
            if ($norm === null) {
                if ($raw !== null) {
                    $this->db->table('users')->where('id', (int) $r['id'])->update(['phone_number' => null]);
                }
                continue;
            }

            if (isset($seen[$norm])) {
                // Keep earliest user's phone, clear duplicate so UNIQUE index can be created cleanly
                $this->db->table('users')->where('id', (int) $r['id'])->update(['phone_number' => null]);
            } else {
                $seen[$norm] = (int) $r['id'];
                if ($norm !== $raw) {
                    $this->db->table('users')->where('id', (int) $r['id'])->update(['phone_number' => $norm]);
                }
            }
        }

        // 3. Add UNIQUE index on users.phone_number + index on (registered_ip, created_at)
        $driver = strtolower((string) $this->db->DBDriver);
        if (str_contains($driver, 'mysql')) {
            $ukPhone = $this->db->query("SHOW INDEX FROM `users` WHERE Key_name = 'uk_users_phone_number'")->getResultArray();
            if ($ukPhone === []) {
                $this->db->query('ALTER TABLE `users` ADD UNIQUE KEY `uk_users_phone_number` (`phone_number`)');
            }

            $idxIp = $this->db->query("SHOW INDEX FROM `users` WHERE Key_name = 'idx_users_registered_ip'")->getResultArray();
            if ($idxIp === []) {
                $this->db->query('ALTER TABLE `users` ADD KEY `idx_users_registered_ip` (`registered_ip`, `created_at`)');
            }
        } else {
            $this->db->query('CREATE UNIQUE INDEX IF NOT EXISTS uk_users_phone_number ON users (phone_number)');
            $this->db->query('CREATE INDEX IF NOT EXISTS idx_users_registered_ip ON users (registered_ip, created_at)');
        }

        // 4. Seed default IP rate-limit settings if not present
        $now      = date('Y-m-d H:i:s');
        $defaults = [
            'register_ip_max_accounts' => [
                'value' => '1',
                'desc'  => 'Maksimal jumlah akun yang dapat didaftarkan mandiri dari 1 alamat IP dalam rentang jam tertentu (0 = tidak dibatasi)',
            ],
            'register_ip_limit_hours' => [
                'value' => '24',
                'desc'  => 'Rentang waktu (dalam jam) pembatasan pendaftaran mandiri per alamat IP (0 = nonaktif)',
            ],
        ];

        foreach ($defaults as $key => $meta) {
            $exists = $this->db->table('app_settings')->where('setting_key', $key)->countAllResults();
            if ($exists === 0) {
                $this->db->table('app_settings')->insert([
                    'setting_key'   => $key,
                    'setting_value' => $meta['value'],
                    'description'   => $meta['desc'],
                    'updated_at'    => $now,
                ]);
            }
        }
    }

    public function down()
    {
        $driver = strtolower((string) $this->db->DBDriver);
        if (str_contains($driver, 'mysql')) {
            $ukPhone = $this->db->query("SHOW INDEX FROM `users` WHERE Key_name = 'uk_users_phone_number'")->getResultArray();
            if ($ukPhone !== []) {
                $this->db->query('ALTER TABLE `users` DROP INDEX `uk_users_phone_number`');
            }
            $idxIp = $this->db->query("SHOW INDEX FROM `users` WHERE Key_name = 'idx_users_registered_ip'")->getResultArray();
            if ($idxIp !== []) {
                $this->db->query('ALTER TABLE `users` DROP INDEX `idx_users_registered_ip`');
            }
        } else {
            $this->db->query('DROP INDEX IF EXISTS uk_users_phone_number');
            $this->db->query('DROP INDEX IF EXISTS idx_users_registered_ip');
        }

        if ($this->db->fieldExists('registered_ip', 'users')) {
            $this->forge->dropColumn('users', 'registered_ip');
        }
    }
}

