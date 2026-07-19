<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Economy extends Model
{
    protected $fillable = [
        'country_code',
        'year',
        'gdp',
        'inflation',
        'population',
        'exports',
        'imports',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_code', 'iso3');
    }
}
