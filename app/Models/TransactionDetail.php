<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class TransactionDetail extends Model
{
    protected $table = 'v_transaksi_detail';
    public $timestamps = false;
    protected function casts(): array
    {
        return ['transaction_date' => 'datetime', 'unit_price' => 'decimal:2'];
    }
}