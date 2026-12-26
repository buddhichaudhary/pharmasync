<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Medicine extends Model
{
    protected $table = 'medicines';
    protected $primaryKey = 'medicine_id';
    public $timestamps = false;

    protected $fillable = ['category_id', 'name', 'generic_name', 'dosage_form', 'strength', 'unit', 'selling_price', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'selling_price' => 'decimal:2'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    /** Search by name or generic name. Uses bound parameters, so it is safe from SQL injection. */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }
        $like = '%'.addcslashes($term, '%_\\').'%';

        return $query->where(fn (Builder $q) => $q->where('name', 'like', $like)->orWhere('generic_name', 'like', $like));
    }
}
