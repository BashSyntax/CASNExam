<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class ExportMysqlDump extends BaseCommand
{
    protected $group       = 'CASNEXAM';
    protected $name        = 'casn:export-mysql';
    protected $description = 'Export full dynamic MySQL/MariaDB SQL schema & data (all migrated tables) to database/casnexam_mysql.sql';

    public function run(array $params)
    {
        $db  = \Config\Database::connect();
        $dir = ROOTPATH . 'database';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $outFile = $dir . DIRECTORY_SEPARATOR . 'casnexam_mysql.sql';
        $driver  = strtolower((string) $db->DBDriver);
        $isMysql = str_contains($driver, 'mysql');
        $tables  = $db->listTables();
        sort($tables);

        $sql   = [];
        $sql[] = '-- ====================================================================';
        $sql[] = '-- CASNEXAM — Full Database SQL Dump (All Tables & Current Schema)';
        $sql[] = '-- Generated at: ' . date('Y-m-d H:i:s');
        $sql[] = '-- Driver      : ' . $db->DBDriver;
        $sql[] = '-- ====================================================================';
        if ($isMysql) {
            $sql[] = 'CREATE DATABASE IF NOT EXISTS `casnexam` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;';
            $sql[] = 'USE `casnexam`;';
            $sql[] = 'SET NAMES utf8mb4;';
            $sql[] = 'SET FOREIGN_KEY_CHECKS = 0;';
        } else {
            $sql[] = 'PRAGMA foreign_keys = OFF;';
        }
        $sql[] = '';

        $quoteVal = static function ($val) use ($isMysql): string {
            if ($val === null) {
                return 'NULL';
            }
            if (is_int($val) || is_float($val)) {
                return (string) $val;
            }
            $str = (string) $val;
            if ($isMysql) {
                $escaped = str_replace(
                    ["\\", "\0", "\n", "\r", "'", '"', "\x1a"],
                    ["\\\\", "\\0", "\\n", "\\r", "\\'", '\\"', "\\Z"],
                    $str
                );
                return "'" . $escaped . "'";
            }
            return "'" . str_replace("'", "''", $str) . "'";
        };

        // Exclude ephemeral operational logs if --seed-only is passed
        $seedOnly   = in_array('--seed-only', $params, true);
        $skipDataIn = $seedOnly ? ['activity_logs', 'exam_attempts', 'attempt_answers', 'password_reset_tokens'] : [];

        foreach ($tables as $table) {
            if (str_starts_with($table, 'sqlite_')) {
                continue;
            }

            $sql[] = "DROP TABLE IF EXISTS `{$table}`;";
            if ($isMysql) {
                $createRow = $db->query("SHOW CREATE TABLE `{$table}`")->getRowArray();
                $ddl       = $createRow['Create Table'] ?? '';
                if ($ddl !== '') {
                    $sql[] = $ddl . ';';
                }
            } else {
                $ddlRow = $db->query("SELECT sql FROM sqlite_master WHERE type='table' AND name=" . $db->escape($table))->getRowArray();
                if (! empty($ddlRow['sql'])) {
                    $sql[] = $ddlRow['sql'] . ';';
                }
            }
            $sql[] = '';

            if (in_array($table, $skipDataIn, true)) {
                continue;
            }

            $rows = $db->table($table)->get()->getResultArray();
            if ($rows === []) {
                continue;
            }

            $sql[]  = "-- Data for table `{$table}` (" . count($rows) . ' rows)';
            $cols   = array_keys($rows[0]);
            $colSql = implode(', ', array_map(static fn ($c) => "`{$c}`", $cols));

            foreach ($rows as $row) {
                $vals = [];
                foreach ($cols as $c) {
                    $vals[] = $quoteVal($row[$c]);
                }
                $sql[] = "INSERT INTO `{$table}` ({$colSql}) VALUES (" . implode(', ', $vals) . ');';
            }
            $sql[] = '';
        }

        $sql[] = $isMysql ? 'SET FOREIGN_KEY_CHECKS = 1;' : 'PRAGMA foreign_keys = ON;';
        $sql[] = '';

        file_put_contents($outFile, implode("\n", $sql));
        CLI::write('Full SQL dump (' . count($tables) . ' tabel) berhasil dibuat di: ' . $outFile, 'green');
    }
}
