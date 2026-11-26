<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddHardwareBindingToUsers extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('hardware_code', 'users')) {
            $this->forge->addColumn('users', [
                'hardware_code' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 64,
                    'null'       => true,
                    'after'      => 'target_formasi',
                ],
                'hardware_label' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 180,
                    'null'       => true,
                    'after'      => 'hardware_code',
                ],
                'hardware_bound_at' => [
                    'type'  => 'DATETIME',
                    'null'  => true,
                    'after' => 'hardware_label',
                ],
                'enforce_hardware_lock' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                    'after'      => 'hardware_bound_at',
                ],
            ]);
        }

        // Default: admin accounts are not hardware-locked initially so Admin can manage devices freely
        $this->db->table('users')
            ->where('role', 'admin')
            ->update(['enforce_hardware_lock' => 0]);

        // Add global hardware binding policy setting (strict vs auto_first_login)
        if ($this->db->tableExists('app_settings')) {
            $exists = $this->db->table('app_settings')
                ->where('setting_key', 'hardware_bind_mode')
                ->get()
                ->getRowArray();

            if (! $exists) {
                $this->db->table('app_settings')->insert([
                    'setting_key'   => 'hardware_bind_mode',
                    'setting_value' => 'strict',
                    'description'   => 'strict = Kode Hardware wajib didaftarkan di DB sebelum login; auto_first_login = Otomatis mengunci ke hardware pada login pertama',
                    'updated_by'    => null,
                    'updated_at'    => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('hardware_code', 'users')) {
            $this->forge->dropColumn('users', [
                'hardware_code',
                'hardware_label',
                'hardware_bound_at',
                'enforce_hardware_lock',
            ]);
        }

        if ($this->db->tableExists('app_settings')) {
            $this->db->table('app_settings')->where('setting_key', 'hardware_bind_mode')->delete();
        }
    }
}

