<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MakeHardwareCodeUnique extends Migration
{
    public function up()
    {
        // 1. Normalize blank strings to NULL so UNIQUE index permits multiple unbound accounts
        $this->db->table('users')
            ->where('hardware_code', '')
            ->set('hardware_code', null)
            ->update();

        // 2. Deduplicate any pre-existing duplicate hardware_code values (keep earliest user)
        $rows = $this->db->table('users')
            ->select('id, hardware_code')
            ->where('hardware_code IS NOT NULL', null, false)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $seen = [];
        foreach ($rows as $r) {
            $norm = strtoupper(trim((string) $r['hardware_code']));
            if ($norm === '') {
                $this->db->table('users')->where('id', (int) $r['id'])->update(['hardware_code' => null]);
                continue;
            }
            if (isset($seen[$norm])) {
                $this->db->table('users')->where('id', (int) $r['id'])->update([
                    'hardware_code'     => null,
                    'hardware_label'    => null,
                    'hardware_bound_at' => null,
                ]);
            } else {
                $seen[$norm] = (int) $r['id'];
                if ($norm !== $r['hardware_code']) {
                    $this->db->table('users')->where('id', (int) $r['id'])->update(['hardware_code' => $norm]);
                }
            }
        }

        // 3. Add UNIQUE index on users.hardware_code (MySQL & SQLite compatible)
        $driver = strtolower((string) $this->db->DBDriver);
        if (str_contains($driver, 'mysql')) {
            $idx = $this->db->query("SHOW INDEX FROM `users` WHERE Key_name = 'uk_users_hardware_code'")->getResultArray();
            if ($idx === []) {
                $this->db->query('ALTER TABLE `users` ADD UNIQUE KEY `uk_users_hardware_code` (`hardware_code`)');
            }
        } else {
            $this->db->query('CREATE UNIQUE INDEX IF NOT EXISTS uk_users_hardware_code ON users (hardware_code)');
        }
    }

    public function down()
    {
        $driver = strtolower((string) $this->db->DBDriver);
        if (str_contains($driver, 'mysql')) {
            $idx = $this->db->query("SHOW INDEX FROM `users` WHERE Key_name = 'uk_users_hardware_code'")->getResultArray();
            if ($idx !== []) {
                $this->db->query('ALTER TABLE `users` DROP INDEX `uk_users_hardware_code`');
            }
        } else {
            $this->db->query('DROP INDEX IF EXISTS uk_users_hardware_code');
        }
    }
}

