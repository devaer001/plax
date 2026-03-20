<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    protected $fillable = [
        'bank_id', 'name', 'code', 'address', 'city', 'state',
        'country', 'phone', 'email', 'is_headquarters', 'is_active'
    ];

    protected $casts = [
        'is_headquarters' => 'boolean',
        'is_active' => 'boolean'
    ];

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class);
    }
}