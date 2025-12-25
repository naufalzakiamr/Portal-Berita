@props(['items' => []])

<nav class="breadcrumb-nav" aria-label="Breadcrumb" role="navigation">
    <div class="breadcrumb-container">
        <ol class="breadcrumb-list" itemscope itemtype="https://schema.org/BreadcrumbList">
            @foreach($items as $index => $item)
                <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                    @if(isset($item['url']) && !$loop->last)
                        <a href="{{ $item['url'] }}" 
                           class="breadcrumb-link"
                           itemprop="item"
                           aria-label="Go to {{ $item['title'] }}">
                            <span itemprop="name">{{ $item['title'] }}</span>
                        </a>
                        <meta itemprop="position" content="{{ $index + 1 }}">
                    @else
                        <span class="breadcrumb-current" 
                              aria-current="page"
                              itemprop="name">
                            {{ $item['title'] }}
                        </span>
                        <meta itemprop="position" content="{{ $index + 1 }}">
                    @endif
                    
                    @if(!$loop->last)
                        <svg class="breadcrumb-separator" 
                             fill="currentColor" 
                             viewBox="0 0 20 20"
                             aria-hidden="true">
                            <path fill-rule="evenodd" 
                                  d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" 
                                  clip-rule="evenodd"></path>
                        </svg>
                    @endif
                </li>
            @endforeach
        </ol>
    </div>
</nav>