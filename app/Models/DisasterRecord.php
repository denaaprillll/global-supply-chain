<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DisasterRecord extends Model
{
    protected $fillable = [
        'country_id',
        'event_id',
        'place',
        'latitude',
        'longitude',
        'depth',
        'magnitude',
        'tsunami',
        'occurred_at',
        'source',
    ];

    protected $casts = [
        'latitude'    => 'float',
        'longitude'   => 'float',
        'depth'       => 'float',
        'magnitude'   => 'float',
        'tsunami'     => 'boolean',
        'occurred_at' => 'datetime',
    ];

    // ─── Relationships ────────────────────────────────────────────

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
