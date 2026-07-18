<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JokiProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bio',
        'mlbb_username',
        'win_rate',
        'highest_rank',
        'total_completed',
        'is_available',
        'profile_photo',
    ];

    protected $casts = [
        'is_available'    => 'boolean',
        'win_rate'        => 'integer',
        'total_completed' => 'integer',
    ];

    /**
     * User (joki) pemilik profil ini
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
