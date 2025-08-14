<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\News;

class CategoryController extends Controller
{
    public function show($id)
    {
        $category = Category::findOrFail($id);

        // Get all news articles in this category
        $articles = $category->news;

        // Redirect to the news index with the articles filtered by category
        return redirect()->route('news.index')->with([
            'articles' => $articles,
            'categoryName' => $category->name, // Optional: Display category name on the index page
        ]);
    }
}
