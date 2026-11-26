<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateSubscriptionPackagesPricing extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('subscription_packages')) {
            return;
        }

        $now   = date('Y-m-d H:i:s');
        $table = $this->db->table('subscription_packages');

        $packages = [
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
            ],
            [
                'package_key' => '30d',
                'label'       => '30 Hari',
                'days'        => 30,
                'price'       => 15000,
                'badge'       => 'Favorit',
                'color'       => 'warning',
                'description' => 'Akses penuh 1 bulan penuh untuk persiapan maksimal seleksi CPNS/PPPK.',
                'sort_order'  => 4,
                'is_active'   => 1,
            ],
            [
                'package_key' => 'unlimited',
                'label'       => 'Unlimited (Tanpa Batas)',
                'days'        => 0,
                'price'       => 50000,
                'badge'       => 'Terbaik',
                'color'       => 'success',
                'description' => 'Sekali bayar, akses selamanya tanpa masa kedaluwarsa akun.',
                'sort_order'  => 5,
                'is_active'   => 1,
            ],
        ];

        foreach ($packages as $pkg) {
            $existing = $table->where('package_key', $pkg['package_key'])->get()->getRowArray();
            if ($existing) {
                $this->db->table('subscription_packages')
                    ->where('id', (int) $existing['id'])
                    ->update(array_merge($pkg, ['updated_at' => $now]));
            } else {
                $this->db->table('subscription_packages')
                    ->insert(array_merge($pkg, ['created_at' => $now, 'updated_at' => $now]));
            }
        }
    }

    public function down()
    {
        if (! $this->db->tableExists('subscription_packages')) {
            return;
        }
        $this->db->table('subscription_packages')->where('package_key', '30d')->delete();
        $this->db->table('subscription_packages')->where('package_key', 'unlimited')->update([
            'price'      => 30000,
            'sort_order' => 4,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}

