<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FuelRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'rate_date',
        'premier_rate',
        'diesel_rate',
        'cng_rate',
        'is_holiday',
        'remarks',
        'source',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'rate_date' => 'date',
            'premier_rate' => 'decimal:2',
            'diesel_rate' => 'decimal:2',
            'cng_rate' => 'decimal:2',
            'is_holiday' => 'boolean',
        ];
    }

    public static function getSettings(): array
    {
        $path = storage_path('app/fuel_settings.json');
        $defaults = [
            'weekly_off_days' => ['Saturday', 'Sunday'],
            'exclude_holidays_from_billing' => true,
            'auto_mark_off_days' => true,
            'default_fuel_type' => 'Petrol',
        ];
        if (!file_exists($path)) {
            return $defaults;
        }
        $decoded = json_decode((string) file_get_contents($path), true);
        return is_array($decoded) ? array_merge($defaults, $decoded) : $defaults;
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Retrieve exact date-wise rate record and determine holiday/weekend frozen state.
     * Never falls back silently to the latest rate — respects historical exact-date integrity.
     */
    public static function lookupForDate(string $dateStr): array
    {
        try {
            $date = Carbon::parse($dateStr)->startOfDay();
        } catch (\Throwable $e) {
            return [
                'valid' => false,
                'frozen' => true,
                'reason' => 'Invalid date format.',
                'rate_date' => $dateStr,
                'premier_rate' => null,
                'diesel_rate' => null,
                'is_holiday' => false,
            ];
        }

        $iso = $date->toDateString();
        $settings = self::getSettings();
        $offDays = $settings['weekly_off_days'] ?? ['Saturday', 'Sunday'];
        $excludeHolidays = (bool) ($settings['exclude_holidays_from_billing'] ?? true);
        $autoMarkOff = (bool) ($settings['auto_mark_off_days'] ?? true);
        $isWeekend = $autoMarkOff && in_array($date->format('l'), $offDays, true);
        $record = self::whereDate('rate_date', $iso)->first();

        $hasRate = $record && ($record->premier_rate !== null || $record->diesel_rate !== null || $record->cng_rate !== null);
        $isExplicitWorking = $record && !$record->is_holiday;
        $isHoliday = ($record && $record->is_holiday) || ($isWeekend && !$isExplicitWorking && !$hasRate);

        $frozen = false;
        $reason = null;

        if ($excludeHolidays && (($record && $record->is_holiday) || ($isWeekend && !$isExplicitWorking && !$hasRate))) {
            $frozen = true;
            $reason = ($record && $record->is_holiday)
                ? ($record->remarks ?: 'Holiday / Non-Working Day (Frozen)')
                : ($date->format('l') . ' — Weekly Off (Frozen)');
        } elseif (!$record || !$hasRate) {
            $frozen = true;
            $reason = 'No fuel rate available in database for ' . $date->format('d-M-Y');
        }

        return [
            'valid' => true,
            'frozen' => $frozen,
            'reason' => $reason,
            'rate_date' => $iso,
            'display_date' => $date->format('d-m-Y'),
            'day_name' => $date->format('l'),
            'is_weekend' => $isWeekend,
            'is_holiday' => $isHoliday,
            'premier_rate' => $record?->premier_rate !== null ? (float) $record->premier_rate : null,
            'diesel_rate' => $record?->diesel_rate !== null ? (float) $record->diesel_rate : null,
            'cng_rate' => $record?->cng_rate !== null ? (float) $record->cng_rate : null,
            'remarks' => $record?->remarks,
        ];
    }
}
