<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExchangeRate extends Model
{
    protected $fillable = [
        'base_currency_id',
        'target_currency_id',
        'exchange_rate',
        'buy_rate',
        'sell_rate',
        'change_percentage',
        'source',
        'recorded_at',
    ];

    protected $casts = [
        'exchange_rate'     => 'float',
        'buy_rate'          => 'float',
        'sell_rate'         => 'float',
        'change_percentage' => 'float',
        'recorded_at'       => 'datetime',
    ];

    // ─── Relationships ────────────────────────────────────────────

    public function baseCurrency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'base_currency_id');
    }

    public function targetCurrency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'target_currency_id');
    }
}
