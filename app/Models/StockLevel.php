<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Composite key (pharmacy_id + medicine_id). Eloquent cannot save such a model, so write with set(). */
class StockLevel extends Model
{
    protected $table = 'stock_levels';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['pharmacy_id', 'medicine_id', 'min_level', 'max_level'];

    public static function set(int $pharmacyId, int $medicineId, int $min, int $max): void
    {
        static::query()->updateOrInsert(
            ['pharmacy_id' => $pharmacyId, 'medicine_id' => $medicineId],
            ['min_level' => $min, 'max_level' => $max]
        );
    }
}
