<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WasteBank extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'latitude',
        'longitude',
        'operating_hours',
        'contact',
        'phone',
        'email',
        'manager_name',
        'description',
        'open_time',
        'close_time',
        'operating_days',
        'status',
        'image',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'operating_days' => 'array',
    ];

    /**
     * Get transactions for this waste bank
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
