<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'joki_id',
        'from_rank_id',
        'to_rank_id',
        'from_star',
        'to_star',
        'total_price',
        'status',
        'game_username',
        'game_password',
        'game_server',
        'note',
        'joki_note',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'started_at'   => 'datetime',
        'completed_at' => 'datetime',
        'total_price'  => 'integer',
    ];

    /**
     * Customer yang memesan
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Joki yang mengerjakan
     */
    public function joki(): BelongsTo
    {
        return $this->belongsTo(User::class, 'joki_id');
    }

    /**
     * Rank awal order
     */
    public function fromRank(): BelongsTo
    {
        return $this->belongsTo(Rank::class, 'from_rank_id');
    }

    /**
     * Rank tujuan order
     */
    public function toRank(): BelongsTo
    {
        return $this->belongsTo(Rank::class, 'to_rank_id');
    }

    /**
     * Pembayaran untuk order ini
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Payout untuk order ini
     */
    public function payout(): HasOne
    {
        return $this->hasOne(Payout::class);
    }

    /**
     * Review untuk order ini
     */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    /**
     * Scope untuk filter by status
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Calculate total stars considering rank progression
     */
    public function calculateTotalStars(): int
    {
        if (!$this->fromRank || !$this->toRank) {
            return 0;
        }

        // Jika rank sama, hanya hitung bintang dalam rank tersebut
        if ($this->fromRank->order_index === $this->toRank->order_index) {
            return max($this->to_star - $this->from_star, 0);
        }

        // Jika rank berbeda, hitung bintang melintasi ranks
        $totalStars = 0;
        $fromRange = $this->getRankStarRange($this->fromRank->order_index);
        $toRange = $this->getRankStarRange($this->toRank->order_index);

        // Sisa bintang di rank awal (dari from_star sampai max rank tersebut)
        $totalStars += max($fromRange['max'] - $this->from_star, 0);

        // Seluruh bintang di rank tengah
        for ($rankOrder = $this->fromRank->order_index + 1; $rankOrder < $this->toRank->order_index; $rankOrder++) {
            $range = $this->getRankStarRange($rankOrder);
            $totalStars += ($range['max'] - $range['min'] + 1);
        }

        // Bintang di rank tujuan (dari min range sampai to_star)
        $totalStars += max($this->to_star - $toRange['min'] + 1, 0);

        return $totalStars;
    }

    /**
     * Get star range for a rank order_index
     */
    private function getRankStarRange(int $rankOrder): array
    {
        if ($rankOrder <= 6) {
            return ['min' => 1, 'max' => 5];
        }

        if ($rankOrder === 7) {
            return ['min' => 1, 'max' => 24];
        }

        if ($rankOrder === 8) {
            return ['min' => 25, 'max' => 49];
        }

        if ($rankOrder === 9) {
            return ['min' => 50, 'max' => 99];
        }

        return ['min' => 100, 'max' => 1000];
    }

}