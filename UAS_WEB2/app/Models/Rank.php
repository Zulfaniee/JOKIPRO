<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rank extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price_per_star',
        'order_index',
    ];

    /**
     * Orders yang berasal dari rank ini (from_rank)
     */
    public function ordersFrom(): HasMany
    {
        return $this->hasMany(Order::class, 'from_rank_id');
    }

    /**
     * Orders yang menuju rank ini (to_rank)
     */
    public function ordersTo(): HasMany
    {
        return $this->hasMany(Order::class, 'to_rank_id');
    }
}
