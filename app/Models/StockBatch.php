<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockBatch extends Model
{
    protected $table = 'stock_batches';
    protected $primaryKey = 'batch_id';
    public $timestamps = false;
    protected $fillable = ['pharmacy_id', 'medicine_id', 'batch_no', 'quantity', 'expiry_date'];

    protected function casts(): array
    {
        return ['expiry_date' => 'date'];
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'medicine_id', 'medicine_id');
    }
}
