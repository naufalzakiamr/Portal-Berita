@extends('layouts.app')

@section('title', $article->title . ' - Portal Berita')
@section('description', $article->excerpt)

@section('content')
<div class="container-mobile md:container-article mobile-section md:section">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['title' => 'Beranda', 'url' => route('home')],
        ['title' => $article->category->name, 'url' => route('category.show', $article->category->slug)],
        ['title' => Str::limit($article->title, 50)]
    ]" />

    <!-- Article Header -->
    <header class="mobile-mb-xl md:mb-8">
        <div class="mobile-flex mobile-items-center mobile-gap-responsive mobile-mb-lg md:flex md:items-center md:gap-3 md:mb-4">
            <span class="badge badge--category badge--sm md:badge--category">
                <svg class="badge__icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
                {{ $article->category->name }}
            </span>
            @if($article->is_featured)
                <span class="badge badge--featured badge--sm md:badge--featured">
                    <svg class="badge__icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <span class="mobile-hidden md:inline">Featured</span>
                </span>
            @endif
        </div>
        
        <h1 class="mobile-heading-1 md:article-title">{{ $article->title }}</h1>
        
        <div class="mobile-flex mobile-items-center mobile-gap-responsive mobile-mb-lg md:meta-layout text-gray-600 md:mb-6">
            <div class="mobile-flex mobile-items-center mobile-gap-responsive md:meta-item">
                <div class="w-8 h-8 md:w-10 md:h-10 bg-gray-300 rounded-full flex items-center justify-center">
                    <span class="text-xs md:text-sm font-medium text-gray-700">{{ substr($article->user->name, 0, 1) }}</span>
                </div>
                <div>
                    <p class="mobile-body-text-small mobile-font-semibold md:font-medium text-gray-900">{{ $article->user->name }}</p>
                    <div class="mobile-flex mobile-items-center mobile-gap-responsive mobile-text-xs md:meta-layout md:text-sm text-gray-500">
                        <span>{{ $article->published_at->format('d M Y') }}</span>
                        <div class="mobile-hidden md:meta-separator"></div>
                        <span>{{ number_format($article->view_count) }} views</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Share -->
        <div class="mobile-social-share md:social-share md:mb-8" role="group" aria-label="Share article">
            <span class="mobile-social-label md:social-share-label">Bagikan:</span>
            <div class="mobile-social-buttons md:social-share-buttons">
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" 
                   target="_blank" 
                   class="mobile-social-button mobile-social-facebook md:social-button md:social-button-facebook"
                   aria-label="Share on Facebook">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </a>
                <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(request()->url()) }}" 
                   target="_blank" 
                   class="mobile-social-button mobile-social-twitter md:social-button md:social-button-twitter"
                   aria-label="Share on Twitter">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                    </svg>
                </a>
                <a href="https://wa.me/?text={{ urlencode($article->title . ' - ' . request()->url()) }}" 
                   target="_blank" 
                   class="mobile-social-button mobile-social-whatsapp md:social-button md:social-button-whatsapp"
                   aria-label="Share on WhatsApp">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                    </svg>
                </a>
                <button class="mobile-social-button mobile-social-copy md:social-button md:social-button-copy" 
                        onclick="navigator.clipboard.writeText(window.location.href)"
                        aria-label="Copy link">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Featured Image -->
    @if($article->featured_image)
        <div class="mobile-mb-xl md:mb-8">
            <x-article-image 
                :src="asset('storage/' . $article->featured_image)"
                :alt="$article->title"
                type="featured"
                class="mobile-article-image md:w-full md:h-96 rounded-lg shadow-lg"
                :lazy="false"
            />
        </div>
    @endif

    <!-- Article Content -->
    <div class="mobile-prose md:prose md:prose-spacing md:reading-width mx-auto mobile-mb-2xl md:mb-12">
        <div class="whitespace-pre-wrap">{{ $article->content }}</div>
    </div>    <!-
- Related Articles -->
    @if($relatedArticles->count() > 0)
        <div class="border-t border-gray-200 pt-12">
            <h3 class="text-responsive-2xl font-bold text-gray-900 mb-8">Berita Terkait</h3>
            <div class="articles-grid">
                @foreach($relatedArticles as $related)
                    <article class="article-card hover-card">
                        <div class="article-card__image">
                            @if($related->featured_image)
                                <x-article-image 
                                    :src="asset('storage/' . $related->featured_image)"
                                    :alt="$related->title"
                                    type="card"
                                    class="w-full h-full object-cover"
                                />
                            @else
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                            <div class="article-card__overlay">
                                <span class="badge badge--category badge--sm">
                                    {{ $related->category->name }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="article-card__content">
                            <h4 class="article-card__title">
                                <a href="{{ route('article.show', $related->slug) }}" class="article-card__link focus-ring">
                                    {{ $related->title }}
                                </a>
                            </h4>
                            
                            <p class="article-card__excerpt">{{ $related->excerpt }}</p>
                            
                            <div class="article-card__footer">
                                <div class="author">
                                    <div class="author__avatar">{{ substr($related->user->name, 0, 1) }}</div>
                                    <span class="author__name">{{ $related->user->name }}</span>
                                </div>
                                <time class="meta-text">{{ $related->published_at->format('d M Y') }}</time>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Comments Section -->
    <div class="mobile-comments md:border-t md:border-gray-200 md:pt-12">
        <h3 class="mobile-comments-title md:text-responsive-2xl md:font-bold text-gray-900 md:mb-8">
            Komentar ({{ $article->comments->count() }})
        </h3>

        <!-- Comment Form -->
        <div class="mobile-comment-form md:bg-gray-50 md:rounded-lg md:p-6 md:mb-8">
            <h4 class="mobile-comment-form-title md:text-lg md:font-semibold text-gray-900 md:mb-4">Tinggalkan Komentar</h4>
            <form action="{{ route('comments.store') }}" method="POST">
                @csrf
                <input type="hidden" name="article_id" value="{{ $article->id }}">
                
                <div class="mobile-grid mobile-grid-2 mobile-gap-responsive md:grid md:grid-cols-1 md:md:grid-cols-2 md:gap-4 mobile-mb-lg md:mb-4">
                    <div class="mobile-form-group md:form-group">
                        <label for="name" class="mobile-form-label md:form-label">Nama</label>
                        <input type="text" name="name" id="name" required class="mobile-form-input md:form-input">
                    </div>
                    <div class="mobile-form-group md:form-group">
                        <label for="email" class="mobile-form-label md:form-label">Email</label>
                        <input type="email" name="email" id="email" required class="mobile-form-input md:form-input">
                    </div>
                </div>
                
                <div class="mobile-form-group md:form-group">
                    <label for="content" class="mobile-form-label md:form-label">Komentar</label>
                    <textarea name="content" id="content" rows="4" required
                              class="mobile-form-textarea md:form-input md:form-textarea"
                              placeholder="Tulis komentar Anda..."></textarea>
                </div>
                
                <button type="submit" class="mobile-button mobile-button-primary md:btn md:btn--primary">
                    <svg class="w-4 h-4 md:btn__icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                    Kirim Komentar
                </button>
            </form>
        </div>

        <!-- Comments List -->
        @if($article->comments->count() > 0)
            <div class="mobile-grid mobile-gap-responsive md:space-y-6">
                @foreach($article->comments as $comment)
                    <div class="mobile-comment-item md:bg-white md:border md:border-gray-200 md:rounded-lg md:p-6">
                        <div class="mobile-comment-header md:flex md:items-center md:mb-4">
                            <div class="mobile-comment-avatar md:w-10 md:h-10 bg-gray-300 rounded-full flex items-center justify-center md:mr-3">
                                <span class="text-xs md:text-sm font-medium text-gray-700">{{ substr($comment->name, 0, 1) }}</span>
                            </div>
                            <div class="mobile-comment-meta">
                                <h5 class="mobile-comment-author md:font-medium text-gray-900">{{ $comment->name }}</h5>
                                <p class="mobile-comment-date md:text-sm text-gray-500">{{ $comment->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        <p class="mobile-comment-content md:text-gray-700 md:leading-relaxed">{{ $comment->content }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="mobile-text-center mobile-p-xl md:text-center md:py-8">
                <p class="mobile-body-text-small text-gray-500 md:text-gray-500">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
            </div>
        @endif
    </div>
</div>
@endsection