<?php

namespace App\Services;

use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\StockBatch;
use App\Models\StockLevel;
use Illuminate\Support\Collection;

/**
 * Stock rules (see "Database Tables and RBAC" doc, section 5.3).
 *  current stock = sum of quantity of batches that have NOT expired
 *  low  : current <= min_level      over : current > max_level
 *  none : no stock_levels row for this branch + medicine, so no alert
 */
class StockService
{
    public const LOW = 'low';
    public const OVER = 'over';
    public const OK = 'ok';
    public const NONE = 'none';

    public static function status(int $current, ?int $min, ?int $max): string
    {
        if ($min === null || $max === null) {
            return self::NONE;
        }
        if ($current <= $min) {
            return self::LOW;
        }

        return $current > $max ? self::OVER : self::OK;
    }

    /** One row per active medicine for one pharmacy. */
    public function summary(int $pharmacyId): Collection
    {
        $today = now()->toDateString();

        $qty = StockBatch::where('pharmacy_id', $pharmacyId)
            ->where('expiry_date', '>=', $today)
            ->selectRaw('medicine_id, SUM(quantity) as qty')
            ->groupBy('medicine_id')
            ->pluck('qty', 'medicine_id');

        $levels = StockLevel::where('pharmacy_id', $pharmacyId)->get()->keyBy('medicine_id');

        return Medicine::with('category')->where('is_active', true)->orderBy('name')->get()
            ->map(function (Medicine $m) use ($qty, $levels) {
                $current = (int) ($qty[$m->medicine_id] ?? 0);
                $level = $levels[$m->medicine_id] ?? null;
                $min = $level?->min_level;
                $max = $level?->max_level;

                return (object) [
                    'medicine' => $m,
                    'current'  => $current,
                    'min'      => $min === null ? null : (int) $min,
                    'max'      => $max === null ? null : (int) $max,
                    'status'   => self::status($current, $min === null ? null : (int) $min, $max === null ? null : (int) $max),
                ];
            });
    }

    public function lowStockCount(int $pharmacyId): int
    {
        return $this->summary($pharmacyId)->where('status', self::LOW)->count();
    }

    /** Admin: all pharmacies together. Others: own pharmacy. */
    public function lowStockCountFor($user): int
    {
        if ($user->isAdmin()) {
            return Pharmacy::pluck('pharmacy_id')->sum(fn ($id) => $this->lowStockCount((int) $id));
        }

        return $user->pharmacy_id === null ? 0 : $this->lowStockCount((int) $user->pharmacy_id);
    }
}
