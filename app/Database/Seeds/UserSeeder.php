<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $accounts = [
            [
                'full_name'             => 'Administrator CASNEXAM',
                'username'              => 'admin',
                'email'                 => 'admin@casnexam.id',
                'password_hash'         => password_hash('admin123', PASSWORD_DEFAULT),
                'role'                  => 'admin',
                'target_formasi'        => 'Pengelola Bank Soal CASN',
                'hardware_code'         => null,
                'hardware_label'        => null,
                'hardware_bound_at'     => null,
                'enforce_hardware_lock' => 0,
                'last_login_at'         => null,
                'last_login_ip'         => null,
                'login_count'           => 0,
                'is_active'             => 1,
                'created_at'            => $now,
                'updated_at'            => $now,
            ],
            [
                'full_name'             => 'Budi Santoso (Peserta Demo)',
                'username'              => 'peserta',
                'email'                 => 'peserta@casnexam.id',
                'password_hash'         => password_hash('peserta123', PASSWORD_DEFAULT),
                'role'                  => 'peserta',
                'target_formasi'        => 'CPNS Formasi Umum - Analis Kebijakan',
                'hardware_code'         => null,
                'hardware_label'        => null,
                'hardware_bound_at'     => null,
                'enforce_hardware_lock' => 1,
                'last_login_at'         => null,
                'last_login_ip'         => null,
                'login_count'           => 0,
                'is_active'             => 1,
                'created_at'            => $now,
                'updated_at'            => $now,
            ],
        ];

        $table = $this->db->table('users');
        foreach ($accounts as $acc) {
            $exists = $table->where('username', $acc['username'])->orWhere('email', $acc['email'])->get()->getRowArray();
            if (! $exists) {
                $table->insert($acc);
            }
        }
    }
}

