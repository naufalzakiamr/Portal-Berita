<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(Category $category, Request $request): View
    {
        $query = $category->articles()
            ->published()
            ->with(['user', 'category'])
            ->latest('published_at');

        $articles = $query->paginate(12)->withQueryString();

        return view('categories.show', compact('category', 'articles'));
    }
}
