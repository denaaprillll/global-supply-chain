<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Port extends Model
{
    protected $fillable = [
        'country_id',
        'port_name',
        'port_code',
        'city',
        'latitude',
        'longitude',
        'capacity',
        'congestion_level',
        'status',
        'description',
        'source',
    ];

    protected $casts = [
        'latitude'         => 'float',
        'longitude'        => 'float',
        'capacity'         => 'integer',
        'congestion_level' => 'integer',
    ];

    // ─── Relationships ────────────────────────────────────────────

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(PortStatusLog::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────

    public function scopeOpen(Builder $q): Builder
    {
        return $q->where('status', 'Open');
    }

    public function scopeSearch(Builder $q, ?string $term): Builder
    {
        if (! $term) {
            return $q;
        }

        return $q->where(function (Builder $sub) use ($term) {
            $sub->where('port_name', 'like', "%{$term}%")
                ->orWhere('port_code', 'like', "%{$term}%")
                ->orWhere('city',      'like', "%{$term}%");
        });
    }

    // ─── Accessors ────────────────────────────────────────────────

    /**
     * Human-readable congestion label.
     */
    public function getCongestionLabelAttribute(): string
    {
        return match (true) {
            $this->congestion_level >= 80 => 'Severe',
            $this->congestion_level >= 50 => 'Moderate',
            $this->congestion_level >= 20 => 'Low',
            default                       => 'None',
        };
    }

    /**
     * Tailwind colour class for the status badge.
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'Open'      => 'text-emerald-400 bg-emerald-400/10 ring-emerald-400/20',
            'Limited'   => 'text-amber-400   bg-amber-400/10   ring-amber-400/20',
            'Congested' => 'text-orange-400  bg-orange-400/10  ring-orange-400/20',
            'Closed'    => 'text-red-400     bg-red-400/10     ring-red-400/20',
            default     => 'text-slate-400   bg-slate-400/10   ring-slate-400/20',
        };
    }
}
