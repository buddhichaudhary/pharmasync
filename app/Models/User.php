<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public const ROLES = ['admin', 'pharmacist', 'cashier'];

    protected $table = 'users';
    protected $primaryKey = 'user_id';
    public $timestamps = false;

    protected $fillable = ['pharmacy_id', 'username', 'password_hash', 'full_name', 'role', 'status'];
    protected $hidden = ['password_hash'];

    /** 'hashed' = Laravel runs Hash::make() when the value is set, so plain text is never stored. */
    protected function casts(): array
    {
        return ['password_hash' => 'hashed'];
    }

    // The schema calls the column password_hash, not password, so tell Laravel's auth system.
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    // No "remember me" feature, so no remember_token column.
    public function getRememberTokenName(): string
    {
        return '';
    }

    public function pharmacy(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class, 'pharmacy_id', 'pharmacy_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /** Admin sees every pharmacy; other roles only their own (BR-09). */
    public function canAccessPharmacy(int $pharmacyId): bool
    {
        return $this->isAdmin() || (int) $this->pharmacy_id === $pharmacyId;
    }
}
