<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pharmacy extends Model
{
    protected $table = 'pharmacies';
    protected $primaryKey = 'pharmacy_id';
    public $timestamps = false;

    protected $fillable = ['name', 'address', 'phone', 'is_active', 'in_redistribution'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'in_redistribution' => 'boolean'];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'pharmacy_id', 'pharmacy_id');
    }
}
