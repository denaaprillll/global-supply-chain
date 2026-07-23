<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Country extends Model
{
    protected $table = 'countries';

    protected $fillable = [
        'name',
        'iso2',
        'iso3',
        'numeric_code',
        'capital',
        'region',
        'subregion',
        'latitude',
        'longitude',
        'area',
        'population',
        'currency_id',
        'calling_code',
        'internet_domain',
        'timezone',
        'flag_url',
        'coat_of_arms',
        'map_url',
        'is_active',
    ];

    protected $casts = [
        'latitude'   => 'float',
        'longitude'  => 'float',
        'area'       => 'float',
        'population' => 'integer',
        'is_active'  => 'boolean',
    ];

    // ─── Relationships ────────────────────────────────────────────

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function languages(): BelongsToMany
    {
        return $this->belongsToMany(Language::class, 'country_languages')
            ->withPivot('is_official', 'percentage')
            ->withTimestamps();
    }

    public function weatherRecords(): HasMany
    {
        return $this->hasMany(WeatherRecord::class);
    }

    public function latestWeather(): HasOne
    {
        return $this->hasOne(WeatherRecord::class)->latestOfMany('recorded_at');
    }

    public function disasterRecords(): HasMany
    {
        return $this->hasMany(DisasterRecord::class);
    }

    public function latestDisaster(): HasOne
    {
        return $this->hasOne(DisasterRecord::class)->latestOfMany('occurred_at');
    }

    public function economies(): HasMany
    {
        return $this->hasMany(Economy::class, 'country_code', 'iso3');
    }

    public function latestEconomy(): HasOne
    {
        return $this->hasOne(Economy::class, 'country_code', 'iso3')->latestOfMany('year');
    }

    public function ports(): HasMany
    {
        return $this->hasMany(Port::class);
    }

    public function riskScores(): HasMany
    {
        return $this->hasMany(RiskScore::class);
    }

    public function latestRiskScore(): HasOne
    {
        return $this->hasOne(RiskScore::class)->latestOfMany('calculated_at');
    }

    // ─── Scopes ───────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ─── Accessors ────────────────────────────────────────────────

    public function getFlagEmojiAttribute(): string
    {
        if (!$this->iso2) {
            return '🌍';
        }

        // Convert ISO2 code to flag emoji
        $iso2 = strtoupper($this->iso2);
        $codePoints = [];
        
        for ($i = 0; $i < strlen($iso2); $i++) {
            $codePoints[] = 127397 + ord($iso2[$i]);
        }
        
        return implode('', array_map('chr', $codePoints));
    }
}
