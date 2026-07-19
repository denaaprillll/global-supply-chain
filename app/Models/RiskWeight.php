<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiskWeight extends Model
{
    protected $fillable = [
        'factor_name',
        'factor_code',
        'weight',
        'max_score',
        'description',
        'is_active',
    ];

    protected $casts = [
        'weight'    => 'float',
        'max_score' => 'float',
        'is_active' => 'boolean',
    ];

    // ─── Scopes ───────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
