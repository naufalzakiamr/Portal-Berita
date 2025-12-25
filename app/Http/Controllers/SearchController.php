<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->get('q');
        $category = $request->get('category');
        
        $articles = collect();
        
        if ($query) {
            $articlesQuery = Article::published()
                ->with(['category', 'user'])
                ->where(function($q) use ($query) {
                    $q->where('title', 'like', '%' . $query . '%')
                      ->orWhere('content', 'like', '%' . $query . '%')
                      ->orWhere('excerpt', 'like', '%' . $query . '%');
                });

            if ($category) {
                $articlesQuery->where('category_id', $category);
            }

            $articles = $articlesQuery->latest('published_at')->paginate(12)->withQueryString();
        }

        $categories = Category::withCount('publishedArticles')
            ->having('published_articles_count', '>', 0)
            ->orderBy('name')
            ->get();

        return view('search.index', compact('articles', 'query', 'category', 'categories'));
    }
}
