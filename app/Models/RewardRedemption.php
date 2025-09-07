<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RewardRedemption extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reward_id',
        'points_used',
        'redemption_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'redemption_date' => 'date',
    ];

    /**
     * Get the user that owns the redemption
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the reward
     */
    public function reward()
    {
        return $this->belongsTo(Reward::class);
    }
}
