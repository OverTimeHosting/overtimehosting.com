<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use App\Models\Category;  // Import Category Model
use App\Models\Author;  // Import Category Model


class NewsController extends Controller
{
    public function index()
    {
        // Retrieve paginated list of news articles
        $allArticles = News::all();  // Fetch all news articles
        return view('news.index', compact('allArticles'));
    }

    public function show($id)
    {
        $news = News::with(['rating', 'author'])->findOrFail($id);
        $categories = Category::all(); // Fetch all categories
        $article = News::findOrFail($id);
        $author = $news->author;


        return view('news.show', compact('news', 'article',  'categories', 'author'));
    }


    // In your NewsController.php
    public function react(Request $request, $newsId)
    {
        $reactionType = $request->input('reaction');
        $userId = auth()->id();

        // Find or create a reaction record
        $rating = Rating::updateOrCreate(
            [
                'news_id' => $newsId,
                'user_id' => $userId,
            ],
            [
                'emoji_feedback' => $reactionType,
                'verified' => 1,
            ]
        );

        // Get updated count
        $newCount = Rating::where('news_id', $newsId)
            ->where('emoji_feedback', $reactionType)
            ->count();

        return response()->json(['success' => true, 'newCount' => $newCount]);
    }




}
