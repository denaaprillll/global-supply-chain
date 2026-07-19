<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeatherRecord extends Model
{
    protected $fillable = [
        'country_id',
        'city',
        'timezone',
        'temperature',
        'rainfall',
        'humidity',
        'pressure',
        'wind_speed',
        'weather_code',
        'weather_status',
        'weather_description',
        'storm_risk',
        'source',
        'recorded_at',
    ];

    protected $casts = [
        'temperature' => 'float',
        'rainfall'    => 'float',
        'humidity'    => 'float',
        'pressure'    => 'float',
        'wind_speed'  => 'float',
        'storm_risk'  => 'integer',
        'weather_code'=> 'integer',
        'recorded_at' => 'datetime',
    ];

    // ─── Relationships ────────────────────────────────────────────

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
