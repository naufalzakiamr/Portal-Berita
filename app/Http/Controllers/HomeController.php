<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Get featured article
        $featuredArticle = Article::published()
            ->featured()
            ->with(['category', 'user'])
            ->latest('published_at')
            ->first();

        // Get latest articles (excluding featured)
        $latestArticles = Article::published()
            ->with(['category', 'user'])
            ->when($featuredArticle, function($query) use ($featuredArticle) {
                return $query->where('id', '!=', $featuredArticle->id);
            })
            ->latest('published_at')
            ->limit(6)
            ->get();

        // Get popular articles
        $popularArticles = Article::published()
            ->with(['category', 'user'])
            ->popular()
            ->limit(5)
            ->get();

        // Get categories with article count
        $categories = Category::withCount('publishedArticles')
            ->having('published_articles_count', '>', 0)
            ->orderBy('published_articles_count', 'desc')
            ->limit(8)
            ->get();

        return view('home', compact(
            'featuredArticle',
            'latestArticles', 
            'popularArticles',
            'categories'
        ));
    }
}
