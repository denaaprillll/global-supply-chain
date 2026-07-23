<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NegativeWord extends Model
{
    protected $fillable = [
        'word',
        'weight',
        'category'
    ];

    protected $casts = [
        'weight' => 'decimal:2'
    ];

    /**
     * Scope to get words by category
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}
