<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Helpers\ImageOptimization;
use App\Models\Article;

class GenerateResponsiveImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:generate-responsive 
                            {--force : Force regeneration of existing images}
                            {--format=* : Specify formats to generate (webp, original)}
                            {--widths=* : Specify widths to generate}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate responsive image variants for existing images';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting responsive image generation...');

        $force = $this->option('force');
        $formats = $this->option('format') ?: ['webp', 'original'];
        $widths = $this->option('widths') ?: [320, 640, 768, 1024, 1280, 1920];

        // Convert string widths to integers
        $widths = array_map('intval', $widths);

        $this->info('Configuration:');
        $this->line('- Force regeneration: ' . ($force ? 'Yes' : 'No'));
        $this->line('- Formats: ' . implode(', ', $formats));
        $this->line('- Widths: ' . implode(', ', $widths));
        $this->newLine();

        // Get all articles with featured images
        $articles = Article::whereNotNull('featured_image')->get();
        $totalArticles = $articles->count();

        if ($totalArticles === 0) {
            $this->warn('No articles with featured images found.');
            return;
        }

        $this->info("Found {$totalArticles} articles with featured images.");
        $this->newLine();

        $progressBar = $this->output->createProgressBar($totalArticles);
        $progressBar->start();

        $processed = 0;
        $skipped = 0;
        $errors = 0;

        foreach ($articles as $article) {
            try {
                $imagePath = $article->featured_image;
                
                // Check if original image exists
                if (!Storage::disk('public')->exists($imagePath)) {
                    $this->newLine();
                    $this->warn("Image not found: {$imagePath}");
                    $skipped++;
                    $progressBar->advance();
                    continue;
                }

                // Check if we should skip (if not forcing and variants exist)
                if (!$force && $this->hasExistingVariants($imagePath, $widths, $formats)) {
                    $skipped++;
                    $progressBar->advance();
                    continue;
                }

                // Generate responsive images
                $generatedImages = ImageOptimization::generateResponsiveImages(
                    $imagePath, 
                    $widths, 
                    $formats
                );

                if (!empty($generatedImages)) {
                    $processed++;
                } else {
                    $errors++;
                }

            } catch (\Exception $e) {
                $this->newLine();
                $this->error("Error processing {$article->featured_image}: " . $e->getMessage());
                $errors++;
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine(2);

        // Summary
        $this->info('Image generation completed!');
        $this->table(
            ['Status', 'Count'],
            [
                ['Processed', $processed],
                ['Skipped', $skipped],
                ['Errors', $errors],
                ['Total', $totalArticles]
            ]
        );

        if ($errors > 0) {
            $this->warn("There were {$errors} errors during processing. Check the logs for details.");
        }

        return Command::SUCCESS;
    }

    /**
     * Check if image variants already exist
     */
    private function hasExistingVariants($imagePath, $widths, $formats)
    {
        $pathInfo = pathinfo($imagePath);
        $baseName = $pathInfo['filename'];
        $directory = $pathInfo['dirname'];

        foreach ($widths as $width) {
            foreach ($formats as $format) {
                $targetFormat = $format === 'original' ? strtolower($pathInfo['extension']) : $format;
                $targetPath = $directory . '/' . $baseName . '-' . $width . 'w.' . $targetFormat;
                
                if (!Storage::disk('public')->exists($targetPath)) {
                    return false;
                }
            }
        }

        return true;
    }
}