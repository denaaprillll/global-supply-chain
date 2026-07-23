<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
     protected $table = 'news';

    protected $fillable = [
        'country_id',
        'title',
        'description',
        'content',
        'source',
        'author',
        'category',
        'url',
        'sentiment',
        'image_url',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function newsCategory()
    {
        return $this->belongsTo(NewsCategory::class, 'category');
    }

    public function newsSentiment()
    {
        return $this->hasOne(NewsSentiment::class);
    }

}
