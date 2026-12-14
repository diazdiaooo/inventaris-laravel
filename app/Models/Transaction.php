<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'product_id', 'supplier_id', 'type', 'quantity', 'unit_price',
        'reference', 'notes', 'transaction_date', 'user_id','stock_before', 'stock_after'
        
    ];

    protected function casts(): array
    {
        return ['unit_price' => 'decimal:2', 'transaction_date' => 'datetime'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }
}
