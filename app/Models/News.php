<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class News extends Model
{
    protected $fillable = [
        'title', 'description', 'body', 'bg_image', 'news_logo', 'user_id',
    ];

    protected static function booted()
    {
        static::creating(function ($news) {
            // Set the authenticated user's ID if not already set
            if (Auth::check() && ! isset($news->user_id)) {
                $news->user_id = Auth::id();
            }
        });
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'news_tag');
    }


    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function author()
    {
        return $this->belongsTo(Author::class);
    }


    public function rating()
    {
        return $this->hasMany(Rating::class); // Replace with your actual Rating model and foreign key if needed
    }


    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
