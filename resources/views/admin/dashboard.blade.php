@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Articles -->
        <div class="admin-card">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 admin-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium admin-text-secondary truncate">Total Articles</dt>
                            <dd class="text-lg font-medium admin-text-primary">{{ $stats['total_articles'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="admin-bg-tertiary px-5 py-3">
                <div class="text-sm">
                    <span class="admin-badge admin-badge-success">{{ $stats['published_articles'] }} published</span>
                    <span class="admin-badge admin-badge-warning ml-2">{{ $stats['draft_articles'] }} draft</span>
                </div>
            </div>
        </div>

        <!-- Total Views -->
        <div class="admin-card">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 admin-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium admin-text-secondary truncate">Total Views</dt>
                            <dd class="text-lg font-medium admin-text-primary">{{ number_format($stats['total_views']) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="admin-bg-tertiary px-5 py-3">
                <div class="text-sm">
                    <span class="admin-badge admin-badge-info">{{ number_format($todayStats['views_today']) }} today</span>
                </div>
            </div>
        </div>

        <!-- Comments -->
        <div class="admin-card">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 admin-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium admin-text-secondary truncate">Comments</dt>
                            <dd class="text-lg font-medium admin-text-primary">{{ $stats['approved_comments'] + $stats['pending_comments'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="admin-bg-tertiary px-5 py-3">
                <div class="text-sm">
                    <span class="admin-badge admin-badge-warning">{{ $stats['pending_comments'] }}</span>
                    <span class="text-gray-500">pending</span>
                    <span class="text-green-600 font-medium ml-2">{{ $stats['approved_comments'] }}</span>
                    <span class="text-gray-500">approved</span>
                </div>
            </div>
        </div>

        <!-- Users -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Users</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $stats['total_users'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <span class="text-purple-600 font-medium">{{ $stats['total_categories'] }}</span>
                    <span class="text-gray-500">categories</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Popular Articles -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Popular Articles</h3>
            </div>
            <div class="p-6">
                @if($popularArticles->count() > 0)
                    <div class="space-y-4">
                        @foreach($popularArticles as $article)
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $article->title }}</p>
                                    <p class="text-sm text-gray-500">{{ $article->category->name }} • {{ $article->user->name }}</p>
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ number_format($article->view_count) }} views
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">No articles found</p>
                @endif
            </div>
        </div>

        <!-- Recent Comments -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Recent Comments</h3>
            </div>
            <div class="p-6">
                @if($recentComments->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentComments as $comment)
                            <div class="border-l-4 {{ $comment->status === 'approved' ? 'border-green-400' : ($comment->status === 'pending' ? 'border-yellow-400' : 'border-red-400') }} pl-4">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-900">{{ $comment->name }}</p>
                                    <span class="text-xs px-2 py-1 rounded-full {{ $comment->status === 'approved' ? 'bg-green-100 text-green-800' : ($comment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($comment->status) }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">{{ Str::limit($comment->content, 60) }}</p>
                                <p class="text-xs text-gray-500 mt-1">on "{{ Str::limit($comment->article->title, 40) }}"</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">No comments found</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Categories Statistics -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Categories Statistics</h3>
        </div>
        <div class="p-6">
            @if($categoriesStats->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($categoriesStats as $category)
                        <div class="text-center p-4 border rounded-lg">
                            <h4 class="font-medium text-gray-900">{{ $category->name }}</h4>
                            <p class="text-2xl font-bold text-blue-600 mt-2">{{ $category->articles_count }}</p>
                            <p class="text-sm text-gray-500">articles</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">No categories found</p>
            @endif
        </div>
    </div>
</div>
@endsection