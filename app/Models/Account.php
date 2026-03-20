<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Account extends Model
{
    protected $fillable = [
        'user_id', 'branch_id', 'account_number', 'account_name',
        'account_type', 'ownership_type', 'balance', 'available_balance',
        'ledger_balance', 'currency', 'interest_rate', 'opened_date',
        'closed_date', 'status', 'is_lien', 'lien_amount',
        'routing_number', 'swift_code', 'iban', 'features', 'limits'
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'available_balance' => 'decimal:2',
        'ledger_balance' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'is_lien' => 'boolean',
        'lien_amount' => 'decimal:2',
        'opened_date' => 'date',
        'closed_date' => 'date',
        'features' => 'array',
        'limits' => 'array'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($account) {
            // Generate account number if not provided
            if (empty($account->account_number)) {
                $account->account_number = static::generateAccountNumber();
            }
            
            // Set routing number (bank's routing number)
            if (empty($account->routing_number)) {
                $account->routing_number = '021000021'; // Example routing number
            }
            
            // Set opened date if not set
            if (empty($account->opened_date)) {
                $account->opened_date = now();
            }
            
            // Initialize balances
            $account->available_balance = $account->balance ?? 0;
            $account->ledger_balance = $account->balance ?? 0;
        });
    }

    public static function generateAccountNumber()
    {
        do {
            // Format: XXXX-XXXX-XXXX-XXXX (16 digits)
            $number = implode('-', [
                rand(1000, 9999),
                rand(1000, 9999),
                rand(1000, 9999),
                rand(1000, 9999)
            ]);
        } while (static::where('account_number', $number)->exists());
        
        return $number;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function cards(): HasMany
    {
        return $this->hasMany(Card::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function getMaskedNumberAttribute()
    {
        $number = str_replace('-', '', $this->account_number);
        return 'XXXX-XXXX-XXXX-' . substr($number, -4);
    }
}