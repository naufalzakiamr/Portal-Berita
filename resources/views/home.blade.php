@extends('layouts.app')

@section('title', 'Portal Berita - Berita Terkini dan Terpercaya')



@section('content')
<!-- Skip link untuk accessibility -->
<a href="#main-content" class="clean-skip-link">Skip to main content</a>

<!-- Main Content Container -->
<div class="min-h-screen">
    <div class="clean-container py-8" id="main-content">
        <!-- Hero Section Sederhana - Featured Article -->
        @if($featuredArticle)
            <section class="clean-hero" aria-labelledby="featured-article-title">
                <div class="clean-hero__content">
                    <div class="clean-hero__text">
                        <a href="{{ route('category.show', $featuredArticle->category->slug) }}" class="clean-badge">
                            {{ $featuredArticle->category->name }}
                        </a>
                        
                        <h1 id="featured-article-title">
                            <a href="{{ route('article.show', $featuredArticle->slug) }}" 
                               style="color: inherit; text-decoration: none;"
                               aria-label="Baca artikel utama: {{ $featuredArticle->title }}">
                                {{ $featuredArticle->title }}
                            </a>
                        </h1>
                        
                        <p>{{ $featuredArticle->excerpt }}</p>
                        
                        <div class="meta-text" style="display: flex; align-items: center; gap: 1rem; font-size: 0.875rem; color: #6b7280;">
                            <span>{{ $featuredArticle->user->name }}</span>
                            <span>•</span>
                            <span>{{ $featuredArticle->published_at->format('d M Y') }}</span>
                            <span>•</span>
                            <span>{{ number_format($featuredArticle->view_count ?? 0) }} views</span>
                        </div>
                    </div>
                    
                    @if($featuredArticle->featured_image)
                        <div class="clean-hero__image">
                            <img src="{{ asset('storage/' . $featuredArticle->featured_image) }}" 
                                 alt="{{ $featuredArticle->title }}"
                                 loading="lazy">
                        </div>
                    @endif
                </div>
            </section>
        @endif

        <div class="clean-layout">
            <!-- Main Content -->
            <main>
                <!-- Berita Terbaru Section -->
                <section class="clean-articles" aria-labelledby="latest-news-title">
                    <div class="clean-articles__header">
                        <h2 id="latest-news-title" class="clean-articles__title">Berita Terbaru</h2>
                        <a href="#" class="clean-articles__link">Lihat Semua</a>
                    </div>
                    
                    <div class="stable-grid">
                        @foreach($latestArticles as $article)
                            <article class="consistent-card clean-card">
                                @if($article->featured_image)
                                    <div class="consistent-card__image clean-card__image">
                                        <img src="{{ asset('storage/' . $article->featured_image) }}" 
                                             alt="{{ $article->title }}"
                                             loading="lazy"
                                             style="width: 100%; height: 100%; object-fit: cover;">
                                        <div class="clean-card__category">
                                            {{ $article->category->name }}
                                        </div>
                                    </div>
                                @endif
                                
                                <div class="consistent-card__content">
                                    <h3 class="consistent-card__title">
                                        <a href="{{ route('article.show', $article->slug) }}" 
                                           style="color: inherit; text-decoration: none;"
                                           title="{{ $article->title }}">
                                            {{ $article->title }}
                                        </a>
                                    </h3>
                                    
                                    @if($article->excerpt)
                                        <p class="consistent-card__excerpt">{{ $article->excerpt }}</p>
                                    @endif
                                    
                                    <div class="consistent-card__footer clean-card__meta">
                                        <div class="clean-card__author">
                                            <div class="clean-card__avatar">
                                                {{ substr($article->user->name, 0, 1) }}
                                            </div>
                                            <span>{{ $article->user->name }}</span>
                                        </div>
                                        
                                        <div class="clean-card__stats">
                                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            <span>{{ number_format($article->view_count ?? 0) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            </main>

            <!-- Sidebar Sederhana -->
            <aside role="complementary" aria-label="Sidebar content">
                <!-- Berita Populer -->
                <section class="clean-sidebar" style="margin-bottom: 2rem;" aria-labelledby="popular-articles-title">
                    <h2 id="popular-articles-title" class="clean-sidebar__title">Berita Populer</h2>
                    
                    @foreach($popularArticles as $index => $article)
                        <a href="{{ route('article.show', $article->slug) }}" class="clean-sidebar__item" style="display: flex; align-items: flex-start; gap: 0.75rem;">
                            <div class="clean-sidebar__rank clean-sidebar__rank--{{ $index + 1 }}">
                                {{ $index + 1 }}
                            </div>
                            <div style="flex: 1;">
                                <div class="clean-text-clamp-2" style="font-weight: 500; margin-bottom: 0.25rem;">
                                    {{ $article->title }}
                                </div>
                                <div style="font-size: 0.75rem; color: #6b7280;">
                                    {{ $article->category->name }} • {{ number_format($article->view_count ?? 0) }} views
                                </div>
                            </div>
                        </a>
                    @endforeach
                </section>

                <!-- Kategori -->
                <section class="clean-sidebar" aria-labelledby="categories-title">
                    <h2 id="categories-title" class="clean-sidebar__title">Kategori</h2>
                    
                    @foreach($categories as $category)
                        <a href="{{ route('category.show', $category->slug) }}" class="clean-sidebar__item" style="display: flex; justify-content: space-between; align-items: center;">
                            <span>{{ $category->name }}</span>
                            <span style="background: #d1d5db; color: #374151; padding: 0.125rem 0.5rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">
                                {{ $category->published_articles_count ?? 0 }}
                            </span>
                        </a>
                    @endforeach
                </section>
            </aside>
        </div>
</div>
</div>
@endsection