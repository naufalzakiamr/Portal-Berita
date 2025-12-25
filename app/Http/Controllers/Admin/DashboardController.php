<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Get basic statistics
        $stats = [
            'total_articles' => Article::count(),
            'published_articles' => Article::published()->count(),
            'draft_articles' => Article::where('status', 'draft')->count(),
            'total_categories' => Category::count(),
            'total_users' => User::count(),
            'pending_comments' => Comment::pending()->count(),
            'approved_comments' => Comment::approved()->count(),
            'total_views' => Article::sum('view_count'),
        ];

        // Get today's statistics
        $todayStats = [
            'articles_today' => Article::whereDate('created_at', today())->count(),
            'comments_today' => Comment::whereDate('created_at', today())->count(),
            'views_today' => Article::whereDate('updated_at', today())->sum('view_count'),
        ];

        // Get popular articles (top 5)
        $popularArticles = Article::published()
            ->with(['category', 'user'])
            ->orderBy('view_count', 'desc')
            ->limit(5)
            ->get();

        // Get recent articles (last 5)
        $recentArticles = Article::with(['category', 'user'])
            ->latest()
            ->limit(5)
            ->get();

        // Get recent comments (last 5)
        $recentComments = Comment::with('article')
            ->latest()
            ->limit(5)
            ->get();

        // Get categories with article count
        $categoriesStats = Category::withCount('articles')
            ->orderBy('articles_count', 'desc')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'todayStats',
            'popularArticles',
            'recentArticles',
            'recentComments',
            'categoriesStats'
        ));
    }
}
