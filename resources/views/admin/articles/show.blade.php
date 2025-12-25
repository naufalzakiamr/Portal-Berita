@extends('admin.layouts.app')

@section('title', 'View Article')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">View Article</h1>
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.articles.edit', $article) }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit Article
            </a>
            <a href="{{ route('admin.articles.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Articles
            </a>
        </div>
    </div>

    <!-- Article Details -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <!-- Article Header -->
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">{{ $article->title }}</h2>
                    <div class="mt-2 flex items-center space-x-4 text-sm text-gray-500">
                        <span>By {{ $article->user->name }}</span>
                        <span>•</span>
                        <span>{{ $article->category->name }}</span>
                        <span>•</span>
                        <span>{{ $article->created_at->format('M d, Y \a\t g:i A') }}</span>
                        @if($article->published_at)
                            <span>•</span>
                            <span>Published {{ $article->published_at->format('M d, Y') }}</span>
                        @endif
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $article->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ ucfirst($article->status) }}
                    </span>
                    @if($article->is_featured)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            Featured
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Article Content -->
        <div class="p-6">
            <!-- Featured Image -->
            @if($article->featured_image)
                <div class="mb-6">
                    <img src="{{ asset('storage/' . $article->featured_image) }}" 
                         alt="{{ $article->title }}" 
                         class="w-full h-64 object-cover rounded-lg shadow">
                </div>
            @endif

            <!-- Excerpt -->
            @if($article->excerpt)
                <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                    <h3 class="text-sm font-medium text-gray-700 mb-2">Excerpt</h3>
                    <p class="text-gray-600">{{ $article->excerpt }}</p>
                </div>
            @endif

            <!-- Content -->
            <div class="prose max-w-none">
                <h3 class="text-sm font-medium text-gray-700 mb-4">Content</h3>
                <div class="text-gray-900 whitespace-pre-wrap">{{ $article->content }}</div>
            </div>
        </div>

        <!-- Article Stats -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="text-center">
                    <div class="text-2xl font-bold text-blue-600">{{ number_format($article->view_count) }}</div>
                    <div class="text-sm text-gray-500">Views</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-green-600">{{ $article->comments->where('status', 'approved')->count() }}</div>
                    <div class="text-sm text-gray-500">Approved Comments</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-orange-600">{{ $article->comments->where('status', 'pending')->count() }}</div>
                    <div class="text-sm text-gray-500">Pending Comments</div>
                </div>
            </div>
        </div>
    </div>    <!-- C
omments Section -->
    @if($article->comments->count() > 0)
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Comments ({{ $article->comments->count() }})</h3>
            </div>
            <div class="divide-y divide-gray-200">
                @foreach($article->comments->sortByDesc('created_at') as $comment)
                    <div class="p-6">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-2">
                                    <h4 class="text-sm font-medium text-gray-900">{{ $comment->name }}</h4>
                                    <span class="text-sm text-gray-500">{{ $comment->email }}</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $comment->status === 'approved' ? 'bg-green-100 text-green-800' : ($comment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($comment->status) }}
                                    </span>
                                </div>
                              
                              <p class="text-sm text-gray-500 mt-1">{{ $comment->created_at->format('M d, Y \a\t g:i A') }}</p>
                                <p class="text-gray-700 mt-2">{{ $comment->content }}</p>
                            </div>
                            <div class="flex items-center space-x-2 ml-4">
                                @if($comment->status === 'pending')
                                    <button class="text-green-600 hover:text-green-900 text-sm">Approve</button>
                                    <button class="text-red-600 hover:text-red-900 text-sm">Reject</button>
                                @elseif($comment->status === 'approved')
                                    <button class="text-red-600 hover:text-red-900 text-sm">Reject</button>
                                @else
                                    <button class="text-green-600 hover:text-green-900 text-sm">Approve</button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection