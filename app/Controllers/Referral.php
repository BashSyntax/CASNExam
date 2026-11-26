<?php

namespace App\Controllers;

use App\Models\ReferralRewardModel;
use App\Models\UserModel;

class Referral extends BaseController
{
    public function index(): string
    {
        $userId      = (int) session()->get('user_id');
        $userModel   = new UserModel();
        $rewardModel = new ReferralRewardModel();

        $user    = $userModel->find($userId);
        $refCode = $user ? ReferralRewardModel::ensureUserReferralCode($userModel, $user) : '';

        $invitedUsers = $userModel->select('id, full_name, username, created_at, expires_at')
            ->where('referred_by', $userId)
            ->orderBy('id', 'DESC')
            ->findAll(50);

        $rewards        = $rewardModel->getRewardsByReferrer($userId);
        $rule           = ReferralRewardModel::getRuleConfig();
        $requiredCount  = $rule['required_count'];
        $bonusDays      = $rule['bonus_days'];
        $totalQualified = count($rewards);
        $currentCycle   = $totalQualified % $requiredCount;
        $remainingNeed  = $requiredCount - $currentCycle;
        $refLink        = site_url('register?ref=' . urlencode($refCode));

        return view('referral/index', [
            'title'            => 'Program Referral — Ajak Teman Dapat Bonus Masa Aktif — CASNEXAM',
            'activeNav'        => 'referral',
            'user'             => $user,
            'refCode'          => $refCode,
            'refLink'          => $refLink,
            'referralEnabled'  => $rule['enabled'],
            'referralTrigger'  => $rule['trigger'],
            'requiredCount'    => $requiredCount,
            'bonusDays'        => $bonusDays,
            'refereeBonusDays' => (int) ($rule['referee_bonus_days'] ?? 2),
            'totalQualified'   => $totalQualified,
            'currentCycle'     => $currentCycle,
            'remainingNeed'    => $remainingNeed,
            'invitedUsers'     => $invitedUsers,
            'rewards'          => $rewards,
        ]);
    }
}
