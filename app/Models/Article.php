<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'meta_description',
        'meta_keywords',
        'featured_image',
        'is_published',
        'view_count'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
            }
            if (empty($article->excerpt)) {
                $article->excerpt = Str::limit(strip_tags($article->content), 150);
            }
            if (empty($article->meta_description)) {
                $article->meta_description = Str::limit(strip_tags($article->content), 160);
            }
        });
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}