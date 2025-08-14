<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rating;
use App\Models\News;

class ReactionController extends Controller
{
    public function store($type, $newsId)
    {
        $news = News::findOrFail($newsId);

        // Find the reaction by type or create a new one
        $reaction = Rating::updateOrCreate(
            ['news_id' => $newsId, 'type' => $type],
            ['count' => \DB::raw('count + 1')]
        );

        return response()->json([
            'success' => true,
            'type' => $type,
            'new_count' => $reaction->count,
        ]);
    }
}
