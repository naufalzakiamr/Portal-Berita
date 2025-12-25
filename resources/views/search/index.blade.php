@extends('layouts.app')

@section('title', 'Pencarian: ' . $query . ' - Portal Berita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Search Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Hasil Pencarian</h1>
        @if($query)
            <p class="text-xl text-gray-600">
                Menampilkan hasil untuk: <strong>"{{ $query }}"</strong>
            </p>
            @if($articles->count() > 0)
                <p class="text-gray-500 mt-2">{{ $articles->total() }} artikel ditemukan</p>
            @endif
        @endif
    </div>

    <!-- Search Form -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form action="{{ route('search') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label for="q" class="block text-sm font-medium text-gray-700 mb-2">Kata Kunci</label>
                    <input type="text" name="q" id="q" value="{{ $query }}" 
                           placeholder="Masukkan kata kunci pencarian..." 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select name="category" id="category" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $category == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }} ({{ $cat->published_articles_count }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="flex justify-end">
                <button type="submit" 
                        class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Cari
                </button>
            </div>
        </form>
    </div>

    <!-- Search Results -->
    @if($query)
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada hasil</h3>
                <p class="mt-1 text-sm text-gray-500">Tidak ditemukan artikel yang sesuai dengan pencarian "{{ $query }}".</p>
                <p class="mt-1 text-sm text-gray-500">Coba gunakan kata kunci yang berbeda atau lebih umum.</p>
            </div>
        @endif
    @else
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Mulai Pencarian</h3>
            <p class="mt-1 text-sm text-gray-500">Masukkan kata kunci untuk mencari artikel yang Anda inginkan.</p>
        </div>
    @endif
</div>
@endsection