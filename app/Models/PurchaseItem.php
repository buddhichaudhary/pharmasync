<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseItem extends Model
{
    protected $table = 'purchase_items';
    protected $primaryKey = 'purchase_item_id';
    public $timestamps = false;
    protected $fillable = ['purchase_id', 'medicine_id', 'batch_no', 'quantity', 'cost_price', 'expiry_date'];

    protected function casts(): array
    {
        return ['expiry_date' => 'date', 'cost_price' => 'decimal:2'];
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'medicine_id', 'medicine_id');
    }
}
