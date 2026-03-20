<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'account_id',
        'card_id',
        'beneficiary_id',
        'transaction_reference',
        'transaction_type',
        'direction',
        'status',
        'amount',
        'fee',
        'balance_before',
        'balance_after',
        'currency',
        'description',
        'category',
        'merchant_name',
        'merchant_category',
        'location',
        'ip_address',
        'device_id',
        'metadata',
        'posted_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'fee' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'posted_at' => 'datetime',  
        'metadata' => 'array'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }

    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }
}