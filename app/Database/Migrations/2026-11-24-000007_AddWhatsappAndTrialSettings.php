<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWhatsappAndTrialSettings extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('app_settings')) {
            return;
        }

        $now      = date('Y-m-d H:i:s');
        $defaults = [
            'admin_whatsapp' => [
                'value' => '085155226633',
                'desc'  => 'Nomor WhatsApp Admin untuk konfirmasi perpanjangan masa aktif akun peserta',
            ],
            'self_register_trial_days' => [
                'value' => '1',
                'desc'  => 'Durasi masa aktif otomatis (dalam hari) bagi peserta yang mendaftar sendiri di /register',
            ],
        ];

        $table = $this->db->table('app_settings');
        foreach ($defaults as $key => $cfg) {
            if (! $table->where('setting_key', $key)->get()->getRowArray()) {
                $table->insert([
                    'setting_key'   => $key,
                    'setting_value' => $cfg['value'],
                    'description'   => $cfg['desc'],
                    'updated_by'    => null,
                    'updated_at'    => $now,
                ]);
            }
        }
    }

    public function down()
    {
        if ($this->db->tableExists('app_settings')) {
            $this->db->table('app_settings')
                ->whereIn('setting_key', ['admin_whatsapp', 'self_register_trial_days'])
                ->delete();
        }
    }
}

