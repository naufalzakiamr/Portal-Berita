<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Helpers\ImageOptimization;
use App\Models\Article;

class OptimizeImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:optimize 
                            {--quality=85 : Image quality (1-100)}
                            {--force : Force re-optimization of already optimized images}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Optimize existing images for better performance';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting image optimization...');

        $quality = (int) $this->option('quality');
        $force = $this->option('force');

        if ($quality < 1 || $quality > 100) {
            $this->error('Quality must be between 1 and 100');
            return Command::FAILURE;
        }

        $this->info("Configuration:");
        $this->line("- Quality: {$quality}%");
        $this->line("- Force re-optimization: " . ($force ? 'Yes' : 'No'));
        $this->newLine();

        // Get all articles with featured images
        $articles = Article::whereNotNull('featured_image')->get();
        $totalArticles = $articles->count();

        if ($totalArticles === 0) {
            $this->warn('No articles with featured images found.');
            return Command::SUCCESS;
        }

        $this->info("Found {$totalArticles} articles with featured images.");
        $this->newLine();

        $progressBar = $this->output->createProgressBar($totalArticles);
        $progressBar->start();

        $optimized = 0;
        $skipped = 0;
        $errors = 0;
        $totalSizeBefore = 0;
        $totalSizeAfter = 0;

        foreach ($articles as $article) {
            try {
                $imagePath = $article->featured_image;
                
                // Check if image exists
                if (!Storage::disk('public')->exists($imagePath)) {
                    $skipped++;
                    $progressBar->advance();
                    continue;
                }

                $fullPath = Storage::disk('public')->path($imagePath);
                $sizeBefore = filesize($fullPath);
                $totalSizeBefore += $sizeBefore;

                // Optimize the image
                $success = ImageOptimization::optimizeImage($imagePath, $quality);

                if ($success) {
                    $sizeAfter = filesize($fullPath);
                    $totalSizeAfter += $sizeAfter;
                    $optimized++;
                } else {
                    $totalSizeAfter += $sizeBefore; // No change in size
                    $errors++;
                }

            } catch (\Exception $e) {
                $this->newLine();
                $this->error("Error optimizing {$article->featured_image}: " . $e->getMessage());
                $errors++;
                $totalSizeAfter += $sizeBefore ?? 0;
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine(2);

        // Calculate savings
        $totalSavings = $totalSizeBefore - $totalSizeAfter;
        $percentageSavings = $totalSizeBefore > 0 ? ($totalSavings / $totalSizeBefore) * 100 : 0;

        // Summary
        $this->info('Image optimization completed!');
        $this->table(
            ['Metric', 'Value'],
            [
                ['Images optimized', $optimized],
                ['Images skipped', $skipped],
                ['Errors', $errors],
                ['Total images', $totalArticles],
                ['Size before', $this->formatBytes($totalSizeBefore)],
                ['Size after', $this->formatBytes($totalSizeAfter)],
                ['Total savings', $this->formatBytes($totalSavings)],
                ['Percentage saved', number_format($percentageSavings, 2) . '%']
            ]
        );

        if ($errors > 0) {
            $this->warn("There were {$errors} errors during optimization. Check the logs for details.");
        }

        if ($totalSavings > 0) {
            $this->info("Great! You saved " . $this->formatBytes($totalSavings) . " of storage space.");
        }

        return Command::SUCCESS;
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}