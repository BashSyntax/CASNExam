<?php

namespace App\Controllers;

use App\Models\VoucherModel;
use App\Models\VoucherPayoutModel;
use CodeIgniter\HTTP\RedirectResponse;

class PartnerVoucher extends BaseController
{
    /**
     * Exclusive page for users assigned at least one promo/affiliate voucher by Admin.
     * Regular users without any assigned voucher cannot access this page.
     */
    public function index(): string|RedirectResponse
    {
        $userId       = (int) session()->get('user_id');
        $voucherModel = new VoucherModel();
        $myVouchers   = $voucherModel->getPartnerVouchersWithStats($userId);

        if ($myVouchers === []) {
            return redirect()->to('/akun')->with(
                'info',
                'Halaman Voucher Mitra hanya tersedia bagi akun yang kode vouchernya telah ditetapkan oleh Administrator.'
            );
        }

        $selectedCode = strtoupper(trim((string) $this->request->getGet('code')));
        $filteredList = $myVouchers;
        if ($selectedCode !== '') {
            $matched = array_values(array_filter(
                $myVouchers,
                static fn ($v) => strtoupper((string) $v['code']) === $selectedCode
            ));
            if ($matched !== []) {
                $filteredList = $matched;
            } else {
                $selectedCode = '';
            }
        }

        $selectedVoucherId = null;
        if ($selectedCode !== '' && isset($filteredList[0]['id'])) {
            $selectedVoucherId = (int) $filteredList[0]['id'];
        }

        $report        = $voucherModel->buildUsageReportForVouchers($filteredList);
        $payoutModel   = new VoucherPayoutModel();
        $payouts       = $payoutModel->getByOwnerUserId($userId, $selectedVoucherId);
        $totalPaid     = $payoutModel->getTotalPaidForOwner($userId, $selectedVoucherId);
        $unpaidBalance = max(0, ((int) $report['summary']['commission_amount']) - $totalPaid);

        return view('partner_voucher/index', [
            'title'         => 'Voucher Mitra & Laporan Komisi — CASNEXAM',
            'activeNav'     => 'partner_voucher',
            'myVouchers'    => $myVouchers,
            'selectedCode'  => $selectedCode,
            'orders'        => $report['orders'],
            'summary'       => $report['summary'],
            'payouts'       => $payouts,
            'totalPaid'     => $totalPaid,
            'unpaidBalance' => $unpaidBalance,
        ]);
    }
}

