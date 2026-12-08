<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpenseModuleSetting extends Model
{
    protected $fillable = [
        'category_key',
        'setting_key',
        'setting_value',
        'updated_by',
    ];

    public static function getValue(string $categoryKey, string $settingKey, mixed $default = null): mixed
    {
        $row = self::where('category_key', $categoryKey)->where('setting_key', $settingKey)->first();
        if (!$row || $row->setting_value === null) {
            return $default;
        }
        return $row->setting_value;
    }

    public static function getList(string $categoryKey, string $settingKey, array $default = []): array
    {
        $raw = self::getValue($categoryKey, $settingKey);
        if (!$raw) {
            return $default;
        }
        $decoded = json_decode((string) $raw, true);
        if (is_array($decoded) && !empty($decoded)) {
            return array_values(array_filter(array_map('trim', $decoded)));
        }
        $split = array_filter(array_map('trim', explode(',', (string) $raw)));
        return !empty($split) ? array_values($split) : $default;
    }

    public static function getBudgetLimit(string $categoryKey, float $default = 200000.0): float
    {
        $val = self::getValue($categoryKey, 'monthly_budget_limit');
        return is_numeric($val) && (float) $val > 0 ? (float) $val : $default;
    }

    public static function setValue(string $categoryKey, string $settingKey, mixed $value, ?int $userId = null): self
    {
        $storeVal = is_array($value) ? json_encode(array_values($value)) : (string) $value;
        return self::updateOrCreate(
            ['category_key' => $categoryKey, 'setting_key' => $settingKey],
            ['setting_value' => $storeVal, 'updated_by' => $userId]
        );
    }
}
