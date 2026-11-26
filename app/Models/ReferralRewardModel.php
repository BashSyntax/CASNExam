<?php

namespace App\Models;

use App\Libraries\ActivityLogger;
use CodeIgniter\Model;

class ReferralRewardModel extends Model
{
    protected $table         = 'referral_rewards';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'referrer_id', 'referred_user_id', 'order_id', 'bonus_days', 'status', 'created_at',
    ];

    /**
     * Get active referral rule:
     * - default enabled
     * - referrer reward: every 3 qualified referrals = +1 active day (on approved order)
     * - referee reward (new registrant using referral code): +2 active days immediately on registration
     *
     * @return array{enabled:bool, required_count:int, bonus_days:int, referee_bonus_days:int, trigger:string}
     */
    public static function getRuleConfig(): array
    {
        $settingModel     = new SettingModel();
        $enabled          = $settingModel->getValue('referral_enabled', '1') === '1';
        $requiredCount    = max(1, (int) $settingModel->getValue('referral_required_count', '3'));
        $bonusDays        = max(1, (int) $settingModel->getValue('referral_bonus_days', '1'));
        $refereeBonusDays = max(0, (int) $settingModel->getValue('referral_referee_bonus_days', '2'));
        $trigger          = $settingModel->getValue('referral_trigger', 'on_approved_order');
        if (! in_array($trigger, ['on_approved_order', 'on_register'], true)) {
            $trigger = 'on_approved_order';
        }

        return [
            'enabled'            => $enabled,
            'required_count'     => $requiredCount,
            'bonus_days'         => $bonusDays,
            'referee_bonus_days' => $refereeBonusDays,
            'trigger'            => $trigger,
        ];
    }

    public static function getGlobalSummary(): array
    {
        try {
            $m = new self();
            $totalQualified = (int) $m->countAllResults();
            $row = $m->selectSum('bonus_days', 'total_days')->where('status', 'credited')->first();
            $creditedCount = (int) (new self())->where('status', 'credited')->countAllResults();
            return [
                'total_qualified' => $totalQualified,
                'credited_count'  => $creditedCount,
                'total_days'      => (int) ($row['total_days'] ?? 0),
            ];
        } catch (\Throwable $e) {
            return ['total_qualified' => 0, 'credited_count' => 0, 'total_days' => 0];
        }
    }

    public static function ensureUserReferralCode(UserModel $userModel, array $user): string
    {
        if (! empty($user['referral_code'])) {
            return (string) $user['referral_code'];
        }

        $prefix = strtoupper(preg_replace('/[^A-Z0-9]/i', '', substr((string) ($user['username'] ?? 'ASN'), 0, 5)) ?: 'ASN');
        for ($i = 0; $i < 10; $i++) {
            $code = 'CASN-' . $prefix . strtoupper(substr(bin2hex(random_bytes(2)), 0, 3));
            if (! $userModel->where('referral_code', $code)->first()) {
                $userModel->update((int) $user['id'], ['referral_code' => $code]);
                return $code;
            }
        }

        $fallback = 'CASN-' . (int) $user['id'] . strtoupper(substr(md5((string) microtime(true)), 0, 4));
        $userModel->update((int) $user['id'], ['referral_code' => $fallback]);
        return $fallback;
    }

    /**
     * Trigger referral counting immediately on registration if Admin set trigger = 'on_register'.
     */
    public static function grantRewardOnRegister(array $newUser): ?array
    {
        $rule = self::getRuleConfig();
        if (! $rule['enabled'] || $rule['trigger'] !== 'on_register') {
            return null;
        }
        return self::processQualifiedReferral($newUser, null);
    }

    /**
     * Record a qualified referral on buyer's first approved paid order,
     * and grant +bonus_days to referrer every N qualified referrals (default: 3 orang = +1 hari).
     */
    public static function grantRewardForApprovedOrder(array $buyerUser, int $orderId): ?array
    {
        $rule = self::getRuleConfig();
        if (! $rule['enabled']) {
            return null;
        }
        return self::processQualifiedReferral($buyerUser, $orderId);
    }

    private static function processQualifiedReferral(array $buyerUser, ?int $orderId): ?array
    {
        $referrerId = (int) ($buyerUser['referred_by'] ?? 0);
        $buyerId    = (int) ($buyerUser['id'] ?? 0);

        if ($referrerId <= 0 || $buyerId <= 0 || $referrerId === $buyerId) {
            return null;
        }

        $rewardModel = new self();
        $already     = $rewardModel->where('referred_user_id', $buyerId)->first();
        if ($already) {
            return null;
        }

        $userModel = new UserModel();
        $referrer  = $userModel->find($referrerId);
        if (! $referrer) {
            return null;
        }

        $rule          = self::getRuleConfig();
        if (! $rule['enabled']) {
            return null;
        }
        $requiredCount = $rule['required_count'];
        $bonusDays     = $rule['bonus_days'];

        $prevQualified  = (int) $rewardModel->where('referrer_id', $referrerId)->countAllResults();
        $newTotal       = $prevQualified + 1;
        $hitMilestone   = ($newTotal % $requiredCount) === 0;
        $creditedDays   = $hitMilestone ? $bonusDays : 0;

        if ($hitMilestone) {
            // Extend referrer's active period by bonusDays (only if not unlimited)
            if (! empty($referrer['expires_at'])) {
                SubscriptionOrderModel::applyExtensionToUser($userModel, $referrer, $bonusDays, 0);
            }

            $userModel->update($referrerId, [
                'referral_bonus_days_earned' => ((int) ($referrer['referral_bonus_days_earned'] ?? 0)) + $bonusDays,
            ]);
        }

        $rewardModel->insert([
            'referrer_id'      => $referrerId,
            'referred_user_id' => $buyerId,
            'order_id'         => $orderId,
            'bonus_days'       => $creditedDays,
            'status'           => $hitMilestone ? 'credited' : 'counted',
            'created_at'       => date('Y-m-d H:i:s'),
        ]);

        if ($hitMilestone) {
            ActivityLogger::record(
                'referral_reward',
                'referral',
                sprintf(
                    'Bonus referral +%d hari CAIR ke @%s (mencapai %d referral valid; teman terbaru @%s)',
                    $bonusDays,
                    $referrer['username'],
                    $newTotal,
                    $buyerUser['username']
                ),
                [
                    'referrer_id'      => $referrerId,
                    'referred_user_id' => $buyerId,
                    'order_id'         => $orderId,
                    'bonus_days'       => $bonusDays,
                    'total_qualified'  => $newTotal,
                    'required_count'   => $requiredCount,
                ],
                'user',
                $referrerId,
                $referrerId
            );
        } else {
            $progressMod = $newTotal % $requiredCount;
            ActivityLogger::record(
                'referral_reward',
                'referral',
                sprintf(
                    'Referral valid tercatat untuk @%s dari @%s (progres %d/%d orang menuju bonus +%d hari)',
                    $referrer['username'],
                    $buyerUser['username'],
                    $progressMod,
                    $requiredCount,
                    $bonusDays
                ),
                [
                    'referrer_id'      => $referrerId,
                    'referred_user_id' => $buyerId,
                    'order_id'         => $orderId,
                    'bonus_days'       => 0,
                    'total_qualified'  => $newTotal,
                    'required_count'   => $requiredCount,
                ],
                'user',
                $referrerId,
                $referrerId
            );
        }

        return [
            'credited'        => $hitMilestone,
            'referrer'        => $referrer,
            'bonus_days'      => $creditedDays,
            'rule_bonus_days' => $bonusDays,
            'total_qualified' => $newTotal,
            'required_count'  => $requiredCount,
        ];
    }

    public function getRewardsByReferrer(int $referrerId): array
    {
        return $this->select('referral_rewards.*, u.full_name, u.username, u.created_at AS joined_at')
            ->join('users AS u', 'u.id = referral_rewards.referred_user_id')
            ->where('referral_rewards.referrer_id', $referrerId)
            ->orderBy('referral_rewards.id', 'DESC')
            ->findAll(50);
    }
}
