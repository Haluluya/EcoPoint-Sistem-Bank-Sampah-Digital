<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WasteCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price_per_kg',
        'icon',
        'description',
    ];

    protected $casts = [
        'price_per_kg' => 'decimal:2',
    ];

    /**
     * Get transaction details for this waste category
     */
    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
