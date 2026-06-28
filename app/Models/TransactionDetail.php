<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'invoice_number',
        'product_id',
        'product_code',
        'product_name',
        'qty',
        'price',
        'cost_price',
        'disc_1',
        'disc_2',
        'disc_3',
        'net_price',
        'amount',
        'cost_amount',
        'gross_profit',
    ];

    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'disc_1' => 'decimal:2',
            'disc_2' => 'decimal:2',
            'disc_3' => 'decimal:2',
            'net_price' => 'decimal:2',
            'amount' => 'decimal:2',
            'cost_amount' => 'decimal:2',
            'gross_profit' => 'decimal:2',
        ];
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
