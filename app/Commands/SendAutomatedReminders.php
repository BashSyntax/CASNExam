<?php

namespace App\Commands;

use App\Libraries\NotificationService;
use App\Models\UserModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class SendAutomatedReminders extends BaseCommand
{
    protected $group       = 'CASNEXAM';
    protected $name        = 'casn:send-reminders';
    protected $description = 'Kirim notifikasi otomatis WhatsApp/Email untuk akun yang masa aktifnya tinggal < 24 jam.';

    public function run(array $params)
    {
        $userModel = new UserModel();
        $notif     = new NotificationService();

        $now     = date('Y-m-d H:i:s');
        $in24h   = date('Y-m-d H:i:s', time() + 86400);

        $expiringUsers = $userModel
            ->where('is_active', 1)
            ->where('expires_at >', $now)
            ->where('expires_at <=', $in24h)
            ->findAll();

        $sent = 0;
        foreach ($expiringUsers as $u) {
            if ($notif->notifyExpiryReminder($u)) {
                $sent++;
                CLI::write('Terkirim pengingat ke @' . $u['username'] . ' (berakhir ' . $u['expires_at'] . ')', 'green');
            }
        }

        CLI::write(sprintf('Selesai: %d/%d notifikasi pengingat H-1 berhasil dikirim.', $sent, count($expiringUsers)), 'cyan');
    }
}

