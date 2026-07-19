<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskScore extends Model
{
    protected $fillable = [
        'country_id',
        'economy_score',
        'inflation_score',
        'currency_score',
        'weather_score',
        'disaster_score',
        'political_score',
        'port_score',
        'supply_chain_score',
        'total_score',
        'risk_level',
        'recommendation',
        'calculated_at',
    ];

    protected $casts = [
        'economy_score'      => 'float',
        'inflation_score'    => 'float',
        'currency_score'     => 'float',
        'weather_score'      => 'float',
        'disaster_score'     => 'float',
        'political_score'    => 'float',
        'port_score'         => 'float',
        'supply_chain_score' => 'float',
        'total_score'        => 'float',
        'calculated_at'      => 'datetime',
    ];

    // ─── Relationships ────────────────────────────────────────────

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
