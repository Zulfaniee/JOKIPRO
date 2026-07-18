<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'phone'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }

    /**
     * Cek apakah user adalah admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Cek apakah user adalah joki
     */
    public function isJoki(): bool
    {
        return $this->role === 'joki';
    }

    /**
     * Cek apakah user adalah customer
     */
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    // ===== RELASI SEBAGAI CUSTOMER =====

    /**
     * Order yang dibuat customer ini
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    /**
     * Review yang dibuat customer ini
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'customer_id');
    }

    // ===== RELASI SEBAGAI JOKI =====

    /**
     * Order yang dikerjakan joki ini
     */
    public function jokiOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'joki_id');
    }

    /**
     * Review yang diterima joki ini
     */
    public function receivedReviews(): HasMany
    {
        return $this->hasMany(Review::class, 'joki_id');
    }

    /**
     * Profil joki (jika role = joki)
     */
    public function jokiProfile(): HasOne
    {
        return $this->hasOne(JokiProfile::class);
    }
}
