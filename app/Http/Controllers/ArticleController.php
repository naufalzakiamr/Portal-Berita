<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function show(Article $article): View
    {
        // Only show published articles
        if ($article->status !== 'published') {
            abort(404);
        }

        // Increment view count
        $article->increment('view_count');

        // Load relationships
        $article->load(['category', 'user', 'comments' => function($query) {
            $query->approved()->latest();
        }]);

        // Get related articles
        $relatedArticles = Article::published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->with(['category', 'user'])
            ->latest('published_at')
            ->limit(4)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles'));
    }
}
