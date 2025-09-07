<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransactionDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'waste_category_id',
        'weight',
        'price',
        'points',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'price' => 'decimal:2',
        'points' => 'integer',
    ];

    /**
     * Get the transaction that owns this detail
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get the waste category
     */
    public function wasteCategory()
    {
        return $this->belongsTo(WasteCategory::class);
    }
}
