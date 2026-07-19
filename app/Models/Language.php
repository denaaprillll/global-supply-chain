<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Language extends Model
{
    protected $fillable = [
        'code',
        'name',
        'native_name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ─── Relationships ────────────────────────────────────────────

    public function countries(): BelongsToMany
    {
        return $this->belongsToMany(Country::class, 'country_languages')
            ->withPivot('is_official', 'percentage')
            ->withTimestamps();
    }
}
