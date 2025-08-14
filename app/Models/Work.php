<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Work extends Model
{
    use HasFactory;

    protected $fillable = ['image', 'title', 'link', 'description', 'tag_id', 'body'];

    // Mutator to convert 'body' to JSON when saving
    public function setBodyAttribute($value)
    {
        $this->attributes['body'] = collect($value)->map(function ($block) {
            if ($block['type'] === 'image' && empty($block['data']['image'])) {
                $block['data']['image'] = null; // Handle missing image
            }
            return $block;
        })->toJson();
    }




    // Accessor to convert 'body' back to an array when retrieving
    public function getBodyAttribute($value)
    {
        return json_decode($value, true);
    }

    public function tag()
    {
        return $this->belongsTo(Tag::class);
    }
}
