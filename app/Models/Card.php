<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Card extends Model
{
    protected $fillable = [
        'user_id', 'account_id', 'card_number', 'card_holder_name',
        'card_type', 'card_brand', 'cvv', 'pin', 'expiry_date',
        'issued_date', 'credit_limit', 'available_credit',
        'interest_rate', 'cashback_rate', 'rewards', 'status',
        'is_virtual', 'is_contactless', 'is_international', 'limits'
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'issued_date' => 'date',
        'credit_limit' => 'decimal:2',
        'available_credit' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'cashback_rate' => 'decimal:2',
        'rewards' => 'array',
        'limits' => 'array',
        'is_virtual' => 'boolean',
        'is_contactless' => 'boolean',
        'is_international' => 'boolean'
    ];

    protected $hidden = ['cvv', 'pin'];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($card) {
            // Generate card number if not provided
            if (empty($card->card_number)) {
                $card->card_number = static::generateCardNumber();
            }
            
            // Generate CVV
            if (empty($card->cvv)) {
                $card->cvv = rand(100, 999);
            }
            
            // Set card holder name from user
            if (empty($card->card_holder_name) && $card->user) {
                $card->card_holder_name = strtoupper($card->user->name);
            }
            
            // Set expiry date (3 years from now)
            if (empty($card->expiry_date)) {
                $card->expiry_date = now()->addYears(3);
            }
            
            // Set issued date
            if (empty($card->issued_date)) {
                $card->issued_date = now();
            }
        });
    }

    public static function generateCardNumber()
    {
        do {
            // Format: XXXX XXXX XXXX XXXX (16 digits)
            $number = implode(' ', [
                rand(1000, 9999),
                rand(1000, 9999),
                rand(1000, 9999),
                rand(1000, 9999)
            ]);
        } while (static::where('card_number', $number)->exists());
        
        return $number;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function getMaskedNumberAttribute()
    {
        $number = str_replace(' ', '', $this->card_number);
        return 'XXXX XXXX XXXX ' . substr($number, -4);
    }
}