<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsSentiment extends Model
{
    protected $fillable = [
        'news_id',
        'sentiment',
        'positive_score',
        'negative_score',
        'positive_percentage',
        'negative_percentage',
        'neutral_percentage',
        'positive_words',
        'negative_words',
        'total_words',
        'analyzed_words',
        'confidence',
        'analyzed_at'
    ];

    protected $casts = [
        'positive_score' => 'decimal:2',
        'negative_score' => 'decimal:2',
        'positive_percentage' => 'decimal:1',
        'negative_percentage' => 'decimal:1',
        'neutral_percentage' => 'decimal:1',
        'positive_words' => 'json',
        'negative_words' => 'json'
    ];

    public function news()
    {
        return $this->belongsTo(News::class);
    }
}
