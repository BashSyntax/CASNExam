<?php

namespace App\Controllers;

use App\Models\SettingModel;
use CodeIgniter\HTTP\ResponseInterface;

class Pages extends BaseController
{
    public function terms(): string
    {
        $settingModel = new SettingModel();

        return view('pages/legal', [
            'title'       => 'Syarat & Ketentuan Layanan — CASNEXAM',
            'metaDesc'    => 'Syarat dan ketentuan penggunaan platform simulasi CAT CPNS/PPPK dan bank soal CASNEXAM.',
            'activeNav'   => 'legal',
            'pageKey'     => 'terms',
            'pageTitle'   => 'Syarat & Ketentuan Layanan',
            'updatedDate' => date('d F Y'),
            'adminWa'     => $settingModel->getAdminWhatsapp(),
            'waUrl'       => $settingModel->buildWhatsappUrl('Halo Admin CASNEXAM, saya ingin bertanya mengenai Syarat & Ketentuan layanan.'),
        ]);
    }

    public function privacy(): string
    {
        $settingModel = new SettingModel();

        return view('pages/legal', [
            'title'       => 'Kebijakan Privasi — CASNEXAM',
            'metaDesc'    => 'Kebijakan privasi dan perlindungan data pribadi pengguna platform latihan CAT CPNS/PPPK CASNEXAM.',
            'activeNav'   => 'legal',
            'pageKey'     => 'privacy',
            'pageTitle'   => 'Kebijakan Privasi & Perlindungan Data',
            'updatedDate' => date('d F Y'),
            'adminWa'     => $settingModel->getAdminWhatsapp(),
            'waUrl'       => $settingModel->buildWhatsappUrl('Halo Admin CASNEXAM, saya ingin bertanya mengenai Kebijakan Privasi data akun saya.'),
        ]);
    }

    public function refund(): string
    {
        $settingModel = new SettingModel();

        return view('pages/legal', [
            'title'       => 'Kebijakan Pembayaran & Pengembalian Dana — CASNEXAM',
            'metaDesc'    => 'Kebijakan transaksi langganan, verifikasi pembayaran, dan pengembalian dana (refund) di CASNEXAM.',
            'activeNav'   => 'legal',
            'pageKey'     => 'refund',
            'pageTitle'   => 'Kebijakan Pembayaran & Pengembalian Dana (Refund)',
            'updatedDate' => date('d F Y'),
            'adminWa'     => $settingModel->getAdminWhatsapp(),
            'waUrl'       => $settingModel->buildWhatsappUrl('Halo Admin CASNEXAM, saya ingin berkonsultasi mengenai kendala pembayaran / pengembalian dana.'),
        ]);
    }

    public function faq(): string
    {
        $settingModel = new SettingModel();

        return view('pages/faq', [
            'title'           => 'Bantuan & Pertanyaan Umum (FAQ) — CASNEXAM',
            'metaDesc'        => 'Jawaban atas pertanyaan umum seputar pendaftaran, simulasi CAT BKN, perpanjangan masa aktif, voucher, dan referral di CASNEXAM.',
            'activeNav'       => 'faq',
            'adminWa'         => $settingModel->getAdminWhatsapp(),
            'waUrl'           => $settingModel->buildWhatsappUrl('Halo Admin CASNEXAM, saya butuh bantuan mengenai penggunaan aplikasi.'),
            'renewalPackages' => SettingModel::getRenewalPackages(),
            'trialDays'       => $settingModel->getSelfRegisterTrialDays(),
        ]);
    }

    public function sitemap(): ResponseInterface
    {
        $today = date('Y-m-d');
        $urls  = [
            ['loc' => site_url('/'), 'priority' => '1.0', 'freq' => 'daily'],
            ['loc' => site_url('demo-tryout'), 'priority' => '0.9', 'freq' => 'weekly'],
            ['loc' => site_url('faq'), 'priority' => '0.7', 'freq' => 'monthly'],
            ['loc' => site_url('syarat-ketentuan'), 'priority' => '0.5', 'freq' => 'monthly'],
            ['loc' => site_url('kebijakan-privasi'), 'priority' => '0.5', 'freq' => 'monthly'],
            ['loc' => site_url('kebijakan-refund'), 'priority' => '0.5', 'freq' => 'monthly'],
            ['loc' => site_url('login'), 'priority' => '0.6', 'freq' => 'monthly'],
            ['loc' => site_url('register'), 'priority' => '0.7', 'freq' => 'monthly'],
        ];

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
            $xml .= "    <lastmod>{$today}</lastmod>\n";
            $xml .= "    <changefreq>{$u['freq']}</changefreq>\n";
            $xml .= "    <priority>{$u['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= "</urlset>\n";

        return $this->response
            ->setHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->setBody($xml);
    }
}

