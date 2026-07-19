<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsCategory extends Model
{
    protected $table = 'news_categories';

    protected $fillable = [
        'category_name',
        'slug',
        'description',
        'is_active',
    ];

    public function news()
    {
        return $this->hasMany(News::class, 'category');
    }
}
