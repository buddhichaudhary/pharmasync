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

    /** RBAC: does this user's role have the permission listed in config/rbac.php? */
    public function hasPermission(string $permission): bool
    {
        $roles = (config('rbac.permissions', [])[$permission] ?? [])[1] ?? [];

        return in_array($this->role, $roles, true);
    }

    /**
     * Which pharmacy does this user work on?
     * Non-admin: always their own (the request value is ignored, so it cannot be tampered with).
     * Admin: the requested pharmacy if it exists, otherwise the first pharmacy.
     */
    public function resolvePharmacyId(?int $requested = null): ?int
    {
        if (!$this->isAdmin()) {
            return $this->pharmacy_id === null ? null : (int) $this->pharmacy_id;
        }

        if ($requested !== null && Pharmacy::whereKey($requested)->exists()) {
            return $requested;
        }

        $first = Pharmacy::orderBy('name')->value('pharmacy_id');

        return $first === null ? null : (int) $first;
    }

    /** Admin sees every pharmacy; other roles only their own (BR-09). */
    public function canAccessPharmacy(int $pharmacyId): bool
    {
        return $this->isAdmin() || (int) $this->pharmacy_id === $pharmacyId;
    }
}
