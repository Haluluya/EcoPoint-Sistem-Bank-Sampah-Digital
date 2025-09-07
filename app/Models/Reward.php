<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reward extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'category',
        'points_required',
        'stock',
        'image',
        'status',
        'terms',
    ];

    protected $casts = [
        'points_required' => 'integer',
        'stock' => 'integer',
    ];

    /**
     * Get reward redemptions
     */
    public function rewardRedemptions()
    {
        return $this->hasMany(RewardRedemption::class);
    }

    /**
     * Alias for rewardRedemptions
     */
    public function redemptions()
    {
        return $this->hasMany(RewardRedemption::class);
    }

    /**
     * Check if reward is available
     */
    public function isAvailable(): bool
    {
        return $this->stock > 0;
    }
}
