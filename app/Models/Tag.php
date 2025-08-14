<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = ['name', 'color', 'boxicon'];

    public function news()
    {
        return $this->belongsToMany(News::class, 'news_tag');
    }

    public function works()
    {
        return $this->hasMany(Work::class);
    }


}
