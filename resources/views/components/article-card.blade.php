@props([
    'article',
    'type' => 'card', // card, featured, compact
    'class' => ''
])

<article class="clean-card {{ $class }}">
    @if($article->featured_image)
        <div class="clean-card__image">
            <img src="{{ asset('storage/' . $article->featured_image) }}" 
                 alt="{{ $article->title }}"
                 loading="lazy">
            <div class="clean-card__category">
                {{ $article->category->name }}
            </div>
        </div>
    @endif
    
    <div class="clean-card__content">
        <h3 class="clean-card__title">
            <a href="{{ route('article.show', $article->slug) }}">
                {{ $article->title }}
            </a>
        </h3>
        
        @if($article->excerpt)
            <p class="clean-card__excerpt">
                {{ Str::limit($article->excerpt, 120) }}
            </p>
        @endif
        
        <div class="clean-card__meta">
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