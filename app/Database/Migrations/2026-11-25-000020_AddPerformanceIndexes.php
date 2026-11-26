<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Adds composite and covering indexes on hot query paths to prevent
 * full-table scans and filesorts as users, attempts, orders, and logs scale.
 */
class AddPerformanceIndexes extends Migration
{
    /** @var list<array{table:string, name:string, cols:string, unique?:bool}> */
    private array $indexes = [
        // exam_attempts: user stats, history, per-package attempt counts, leaderboard
        ['table' => 'exam_attempts', 'name' => 'idx_attempts_user_status_id', 'cols' => 'user_id, status, id'],
        ['table' => 'exam_attempts', 'name' => 'idx_attempts_pkg_user', 'cols' => 'package_id, user_id'],
        ['table' => 'exam_attempts', 'name' => 'idx_attempts_leaderboard', 'cols' => 'package_id, status, is_passed, total_score, duration_seconds'],

        // subscription_orders: voucher commission reports, user history, admin filters
        ['table' => 'subscription_orders', 'name' => 'idx_orders_voucher_status_amt', 'cols' => 'voucher_code, status, final_amount'],
        ['table' => 'subscription_orders', 'name' => 'idx_orders_user_status_id', 'cols' => 'user_id, status, id'],
        ['table' => 'subscription_orders', 'name' => 'idx_orders_status_created', 'cols' => 'status, created_at'],

        // activity_logs: dashboard recent logs & login history without filesort
        ['table' => 'activity_logs', 'name' => 'idx_logs_user_id_desc', 'cols' => 'user_id, id'],
        ['table' => 'activity_logs', 'name' => 'idx_logs_user_action_id', 'cols' => 'user_id, action, id'],
        ['table' => 'activity_logs', 'name' => 'idx_logs_module_id', 'cols' => 'module, id'],

        // package_questions: ordered exam fetch without filesort
        ['table' => 'package_questions', 'name' => 'idx_pq_package_sort', 'cols' => 'package_id, sort_order'],

        // users: referral lookup, invited friends, H-1 expiry reminder cron
        ['table' => 'users', 'name' => 'idx_users_referral_code', 'cols' => 'referral_code'],
        ['table' => 'users', 'name' => 'idx_users_referred_by', 'cols' => 'referred_by'],
        ['table' => 'users', 'name' => 'idx_users_active_expires', 'cols' => 'is_active, expires_at'],

        // questions & exam_packages: filtered listing speed
        ['table' => 'questions', 'name' => 'idx_questions_cat_diff', 'cols' => 'category_id, difficulty'],
        ['table' => 'exam_packages', 'name' => 'idx_ep_event_featured', 'cols' => 'is_scheduled_event, is_featured'],
    ];

    public function up()
    {
        $driver  = strtolower((string) $this->db->DBDriver);
        $isMySQL = str_contains($driver, 'mysql');

        foreach ($this->indexes as $idx) {
            if (! $this->db->tableExists($idx['table'])) {
                continue;
            }
            if ($isMySQL) {
                $exists = $this->db->query(
                    'SHOW INDEX FROM `' . $idx['table'] . '` WHERE Key_name = ?',
                    [$idx['name']]
                )->getResultArray();
                if ($exists === []) {
                    $colsSql = implode(', ', array_map(
                        static fn ($c) => '`' . trim($c) . '`',
                        explode(',', $idx['cols'])
                    ));
                    $this->db->query(sprintf(
                        'ALTER TABLE `%s` ADD KEY `%s` (%s)',
                        $idx['table'],
                        $idx['name'],
                        $colsSql
                    ));
                }
            } else {
                $this->db->query(sprintf(
                    'CREATE INDEX IF NOT EXISTS %s ON %s (%s)',
                    $idx['name'],
                    $idx['table'],
                    $idx['cols']
                ));
            }
        }
    }

    public function down()
    {
        $driver  = strtolower((string) $this->db->DBDriver);
        $isMySQL = str_contains($driver, 'mysql');

        foreach (array_reverse($this->indexes) as $idx) {
            if (! $this->db->tableExists($idx['table'])) {
                continue;
            }
            if ($isMySQL) {
                $exists = $this->db->query(
                    'SHOW INDEX FROM `' . $idx['table'] . '` WHERE Key_name = ?',
                    [$idx['name']]
                )->getResultArray();
                if ($exists !== []) {
                    $this->db->query(sprintf('ALTER TABLE `%s` DROP INDEX `%s`', $idx['table'], $idx['name']));
                }
            } else {
                $this->db->query(sprintf('DROP INDEX IF EXISTS %s', $idx['name']));
            }
        }
    }
}

