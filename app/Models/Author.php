<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    // Specify the fields that are mass assignable
    protected $fillable = [
        'name',
        'email',
        'bio',
        'profile_picture',
        'github_handle',
        'discord_handle',
    ];

    /**
     * Define the relationship with the News model
     */
    public function news()
    {
        return $this->hasMany(News::class);
    }
}
