<?php

namespace App\Models;

use CodeIgniter\Model;

class SubscriptionPackageModel extends Model
{
    protected $table         = 'subscription_packages';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'package_key',
        'label',
        'days',
        'price',
        'badge',
        'color',
        'description',
        'sort_order',
        'is_active',
    ];

    public function getActivePackages(): array
    {
        try {
            $rows = $this->where('is_active', 1)
                ->orderBy('sort_order', 'ASC')
                ->orderBy('price', 'ASC')
                ->findAll();
            return array_map([self::class, 'formatPackage'], $rows);
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getAllOrdered(): array
    {
        try {
            $rows = $this->orderBy('sort_order', 'ASC')
                ->orderBy('id', 'ASC')
                ->findAll();
            return array_map([self::class, 'formatPackage'], $rows);
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function findByKey(string $key, bool $activeOnly = false): ?array
    {
        try {
            $builder = $this->where('package_key', $key);
            if ($activeOnly) {
                $builder->where('is_active', 1);
            }
            $row = $builder->first();
            return $row ? self::formatPackage($row) : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function formatPackage(array $row): array
    {
        $price = (int) ($row['price'] ?? 0);
        return [
            'id'          => isset($row['id']) ? (int) $row['id'] : null,
            'key'         => (string) ($row['package_key'] ?? $row['key'] ?? ''),
            'package_key' => (string) ($row['package_key'] ?? $row['key'] ?? ''),
            'days'        => (int) ($row['days'] ?? 0),
            'label'       => (string) ($row['label'] ?? ''),
            'price'       => $price,
            'price_label' => self::formatRupiah($price),
            'badge'       => (string) ($row['badge'] ?? 'Paket'),
            'color'       => (string) ($row['color'] ?? 'primary'),
            'description' => (string) ($row['description'] ?? ''),
            'sort_order'  => (int) ($row['sort_order'] ?? 0),
            'is_active'   => (int) ($row['is_active'] ?? 1),
        ];
    }

    public static function formatRupiah(int $amount): string
    {
        return 'Rp ' . number_format(max(0, $amount), 0, ',', '.');
    }
}

