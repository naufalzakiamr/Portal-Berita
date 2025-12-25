@extends('admin.layouts.app')

@section('title', 'View Category')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">{{ $category->name }}</h1>
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.categories.edit', $category) }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit Category
            </a>
            <a href="{{ route('admin.categories.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Categories
            </a>
        </div>
    </div>

    <!-- Category Details -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">{{ $category->name }}</h2>
                    <div class="mt-2 flex items-center space-x-4 text-sm text-gray-500">
                        <span>Slug: <code class="bg-gray-100 px-1 rounded">{{ $category->slug }}</code></span>
                        <span>•</span>
                        <span>Created {{ $category->created_at->format('M d, Y \a\t g:i A') }}</span>
                        @if($category->updated_at != $category->created_at)
                            <span>•</span>
                            <span>Updated {{ $category->updated_at->format('M d, Y') }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6">
            @if($category->description)
                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-2">Description</h3>
                    <p class="text-gray-600">{{ $category->description }}</p>
                </div>
            @endif

            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="text-center p-4 bg-blue-50 rounded-lg">
                    <div class="text-2xl font-bold text-blue-600">{{ $category->articles_count }}</div>
                    <div class="text-sm text-gray-500">Total Articles</div>
                </div>
                <div class="text-center p-4 bg-green-50 rounded-lg">
                    <div class="text-2xl font-bold text-green-600">{{ $category->published_articles_count }}</div>
                    <div class="text-sm text-gray-500">Published Articles</div>
                </div>
                <div class="text-center p-4 bg-yellow-50 rounded-lg">
                    <div class="text-2xl font-bold text-yellow-600">{{ $category->articles_count - $category->published_articles_count }}</div>
                    <div class="text-sm text-gray-500">Draft Articles</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Articles -->
    @if($recentArticles->count() > 0)
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Recent Articles</h3>
            </div>
            <div class="divide-y divide-gray-200">
                @foreach($recentArticles as $article)
                    <div class="p-6 flex items-center justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-2">
                                <h4 class="text-sm font-medium text-gray-900">
                                    <a href="{{ route('admin.articles.show', $article) }}" class="hover:text-blue-600">
                                        {{ $article->title }}
                                    </a>
                                </h4>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $article->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($article->status) }}
                                </span>
                                @if($article->is_featured)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        Featured
                                    </span>
                                @endif
                            </div>
                            <div class="mt-1 text-sm text-gray-500">
                                By {{ $article->user->name }} • {{ $article->created_at->format('M d, Y') }} • {{ number_format($article->view_count) }} views
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('admin.articles.show', $article) }}" 
                               class="text-blue-600 hover:text-blue-900 text-sm">View</a>
                            <a href="{{ route('admin.articles.edit', $article) }}" 
                               class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                        </div>
                    </div>
                @endforeach
            </div>
            
            @if($category->articles_count > 10)
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    <a href="{{ route('admin.articles.index', ['category' => $category->id]) }}" 
                       class="text-blue-600 hover:text-blue-900 text-sm">
                        View all {{ $category->articles_count }} articles in this category →
                    </a>
                </div>
            @endif
        </div>
    @else
        <div class="bg-white shadow rounded-lg">
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No articles</h3>
                <p class="mt-1 text-sm text-gray-500">This category doesn't have any articles yet.</p>
                <div class="mt-6">
                    <a href="{{ route('admin.articles.create') }}" 
                       class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Create Article
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection