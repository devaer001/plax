<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionToken extends Model
{
    protected $fillable = [
        'user_id',
        'token',
        'purpose',
        'data',
        'expires_at',
        'is_used'
    ];

    protected $casts = [
        'data' => 'array',
        'expires_at' => 'datetime',
        'is_used' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isValid(): bool
    {
        return !$this->is_used && $this->expires_at->isFuture();
    }

    public static function generateForUser($userId, $purpose, $data = [])
    {
        // Generate 6-digit token
        $token = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        return self::create([
            'user_id' => $userId,
            'token' => $token,
            'purpose' => $purpose,
            'data' => $data,
            'expires_at' => now()->addMinutes(15),
            'is_used' => false,
        ]);
    }
}