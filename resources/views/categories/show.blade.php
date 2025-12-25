@extends('layouts.app')

@section('title', $category->name . ' - Portal Berita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <x-breadcrumb :items="[
            ['title' => 'Beranda', 'url' => route('home')],
            ['title' => $category->name]
        ]" />
        
        <h1 class="text-4xl font-bold text-gray-900">{{ $category->name }}</h1>
        @if($category->description)
            <p class="text-xl text-gray-600 mt-2">{{ $category->description }}</p>
        @endif
        <p class="text-gray-500 mt-2">{{ $articles->total() }} artikel ditemukan</p>
    </div>

    <!-- Articles Grid -->
    @if($articles->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @foreach($articles as $article)
                <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    @if($article->featured_image)
                        <x-article-image 
                            :src="asset('storage/' . $article->featured_image)"
                            :alt="$article->title"
                            type="card"
                            class="w-full h-48"
                        />
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif
                    
                    <div class="p-6">
                        <div class="flex items-center mb-3">
                            @if($article->is_featured)
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-medium mr-2">
                                    FEATURED
                                </span>
                            @endif
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-medium">
                                {{ $article->category->name }}
                            </span>
                        </div>
                        
                        <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                            <a href="{{ route('article.show', $article->slug) }}" class="hover:text-blue-600">
                                {{ $article->title }}
                            </a>
                        </h3>
                        
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $article->excerpt }}</p>
                        
                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <span>{{ $article->user->name }}</span>
                            <div class="flex items-center space-x-2">
                                <span>{{ $article->published_at->format('d M Y') }}</span>
                                <span>•</span>
                                <span>{{ number_format($article->view_count) }} views</span>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="flex justify-center">
            {{ $articles->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada artikel</h3>
            <p class="mt-1 text-sm text-gray-500">Belum ada artikel yang dipublikasikan dalam kategori ini.</p>
        </div>
    @endif
</div>
@endsection