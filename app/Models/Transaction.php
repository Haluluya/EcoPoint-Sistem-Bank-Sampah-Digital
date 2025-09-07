<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'waste_bank_id',
        'date',
        'status',
        'total_weight',
        'points',
    ];

    protected $casts = [
        'date' => 'date',
        'total_weight' => 'decimal:2',
        'points' => 'integer',
    ];

    /**
     * Get the user that owns the transaction
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the waste bank for this transaction
     */
    public function wasteBank()
    {
        return $this->belongsTo(WasteBank::class);
    }

    /**
     * Get transaction details
     */
    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    /**
     * Alias for backward compatibility
     */
    public function transactionDetails()
    {
        return $this->details();
    }
}
