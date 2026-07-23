<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = [
        'role_name',
        'description',
    ];

    // ─── Accessors ────────────────────────────────────────────

    public function getNameAttribute()
    {
        return $this->role_name;
    }

    // ─── Relationships ────────────────────────────────────────────

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
