<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PerformanceHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Add performance and caching headers
        $this->addCachingHeaders($response, $request);
        $this->addSecurityHeaders($response);
        $this->addPerformanceHeaders($response);
        $this->addCompressionHeaders($response);

        return $response;
    }

    /**
     * Add caching headers based on content type
     */
    protected function addCachingHeaders(Response $response, Request $request): void
    {
        $path = $request->path();
        $contentType = $response->headers->get('Content-Type', '');

        // Static assets - long cache
        if (preg_match('/\.(css|js|jpg|jpeg|png|gif|webp|svg|woff|woff2|ttf|eot|ico)$/i', $path)) {
            $response->headers->set('Cache-Control', 'public, max-age=31536000, immutable'); // 1 year
            $response->headers->set('Expires', gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');
        }
        // HTML pages - short cache with revalidation
        elseif (str_contains($contentType, 'text/html')) {
            $response->headers->set('Cache-Control', 'public, max-age=300, must-revalidate'); // 5 minutes
            $response->headers->set('Expires', gmdate('D, d M Y H:i:s', time() + 300) . ' GMT');
        }
        // API responses - very short cache
        elseif ($request->is('api/*')) {
            $response->headers->set('Cache-Control', 'public, max-age=60, must-revalidate'); // 1 minute
        }

        // Add ETag for better caching
        if (!$response->headers->has('ETag') && $response->getContent()) {
            $etag = md5($response->getContent());
            $response->headers->set('ETag', '"' . $etag . '"');
            
            // Check if client has cached version
            if ($request->header('If-None-Match') === '"' . $etag . '"') {
                $response->setStatusCode(304);
                $response->setContent('');
            }
        }
    }

    /**
     * Add security headers that also improve performance
     */
    protected function addSecurityHeaders(Response $response): void
    {
        // DNS prefetch control
        $response->headers->set('X-DNS-Prefetch-Control', 'on');
        
        // Referrer policy for better privacy and performance
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        
        // Content type options
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        
        // Frame options
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
    }

    /**
     * Add performance-specific headers
     */
    protected function addPerformanceHeaders(Response $response): void
    {
        // Resource hints
        $resourceHints = [
            'dns-prefetch' => ['//fonts.bunny.net', '//fonts.gstatic.com'],
            'preconnect' => ['//fonts.bunny.net'],
        ];

        foreach ($resourceHints as $hint => $domains) {
            foreach ($domains as $domain) {
                $response->headers->set('Link', "<{$domain}>; rel={$hint}", false);
            }
        }

        // Server timing (for debugging in development)
        if (config('app.debug')) {
            $serverTiming = [
                'app;dur=' . round((microtime(true) - LARAVEL_START) * 1000, 2),
                'db;dur=' . $this->getDatabaseTime(),
            ];
            $response->headers->set('Server-Timing', implode(', ', $serverTiming));
        }
    }

    /**
     * Add compression headers
     */
    protected function addCompressionHeaders(Response $response): void
    {
        $contentType = $response->headers->get('Content-Type', '');
        
        // Indicate that compression is acceptable for text-based content
        if (str_contains($contentType, 'text/') || 
            str_contains($contentType, 'application/json') ||
            str_contains($contentType, 'application/javascript') ||
            str_contains($contentType, 'application/xml')) {
            
            $response->headers->set('Vary', 'Accept-Encoding', false);
        }
    }

    /**
     * Get database query time for server timing
     */
    protected function getDatabaseTime(): float
    {
        try {
            $queries = \DB::getQueryLog();
            $totalTime = 0;
            
            foreach ($queries as $query) {
                $totalTime += $query['time'] ?? 0;
            }
            
            return $totalTime;
        } catch (\Exception $e) {
            return 0;
        }
    }
}
