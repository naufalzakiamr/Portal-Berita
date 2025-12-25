<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ImageOptimization
{
    /**
     * Default image widths for responsive images
     */
    const DEFAULT_WIDTHS = [320, 640, 768, 1024, 1280, 1920];

    /**
     * Default quality settings
     */
    const DEFAULT_QUALITY = [
        'webp' => 85,
        'jpeg' => 85,
        'png' => 95,
        'avif' => 80
    ];

    /**
     * Generate responsive image variants
     *
     * @param string $imagePath
     * @param array $widths
     * @param array $formats
     * @return array
     */
    public static function generateResponsiveImages($imagePath, $widths = null, $formats = ['webp', 'original'])
    {
        $widths = $widths ?? self::DEFAULT_WIDTHS;
        $generatedImages = [];

        if (!Storage::disk('public')->exists($imagePath)) {
            return $generatedImages;
        }

        $pathInfo = pathinfo($imagePath);
        $baseName = $pathInfo['filename'];
        $extension = strtolower($pathInfo['extension']);
        $directory = $pathInfo['dirname'];

        // Load original image
        $originalImage = Image::make(Storage::disk('public')->path($imagePath));
        $originalWidth = $originalImage->width();

        foreach ($widths as $width) {
            // Skip if requested width is larger than original
            if ($width > $originalWidth) {
                continue;
            }

            foreach ($formats as $format) {
                $targetFormat = $format === 'original' ? $extension : $format;
                $targetPath = $directory . '/' . $baseName . '-' . $width . 'w.' . $targetFormat;

                // Skip if file already exists
                if (Storage::disk('public')->exists($targetPath)) {
                    $generatedImages[] = $targetPath;
                    continue;
                }

                // Create resized image
                $resizedImage = clone $originalImage;
                $resizedImage->resize($width, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });

                // Apply format-specific optimizations
                switch ($targetFormat) {
                    case 'webp':
                        $resizedImage->encode('webp', self::DEFAULT_QUALITY['webp']);
                        break;
                    case 'jpg':
                    case 'jpeg':
                        $resizedImage->encode('jpg', self::DEFAULT_QUALITY['jpeg']);
                        break;
                    case 'png':
                        $resizedImage->encode('png', self::DEFAULT_QUALITY['png']);
                        break;
                    default:
                        $resizedImage->encode($targetFormat);
                }

                // Save the resized image
                Storage::disk('public')->put($targetPath, $resizedImage->stream());
                $generatedImages[] = $targetPath;
            }
        }

        return $generatedImages;
    }

    /**
     * Generate srcset string for responsive images
     *
     * @param string $imagePath
     * @param array $widths
     * @param string $format
     * @return string
     */
    public static function generateSrcSet($imagePath, $widths = null, $format = 'original')
    {
        $widths = $widths ?? self::DEFAULT_WIDTHS;
        $pathInfo = pathinfo($imagePath);
        $baseName = $pathInfo['filename'];
        $extension = $format === 'original' ? strtolower($pathInfo['extension']) : $format;
        $directory = $pathInfo['dirname'];

        $srcsetParts = [];

        foreach ($widths as $width) {
            $imagePath = $directory . '/' . $baseName . '-' . $width . 'w.' . $extension;
            
            // Check if the image exists
            if (Storage::disk('public')->exists($imagePath)) {
                $srcsetParts[] = asset('storage/' . $imagePath) . ' ' . $width . 'w';
            }
        }

        return implode(', ', $srcsetParts);
    }

    /**
     * Get optimal image sizes attribute
     *
     * @param string $type
     * @return string
     */
    public static function getSizesAttribute($type = 'default')
    {
        $sizesMap = [
            'hero' => '100vw',
            'card' => '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw',
            'thumbnail' => '150px',
            'featured' => '(max-width: 768px) 100vw, 75vw',
            'sidebar' => '(max-width: 768px) 100vw, 300px',
            'default' => '100vw'
        ];

        return $sizesMap[$type] ?? $sizesMap['default'];
    }

    /**
     * Optimize existing image
     *
     * @param string $imagePath
     * @param int $quality
     * @return bool
     */
    public static function optimizeImage($imagePath, $quality = null)
    {
        if (!Storage::disk('public')->exists($imagePath)) {
            return false;
        }

        $pathInfo = pathinfo($imagePath);
        $extension = strtolower($pathInfo['extension']);
        $quality = $quality ?? self::DEFAULT_QUALITY[$extension] ?? 85;

        try {
            $image = Image::make(Storage::disk('public')->path($imagePath));
            
            // Apply optimization based on format
            switch ($extension) {
                case 'jpg':
                case 'jpeg':
                    $image->encode('jpg', $quality);
                    break;
                case 'png':
                    // For PNG, we optimize without quality loss but with compression
                    $image->encode('png');
                    break;
                case 'webp':
                    $image->encode('webp', $quality);
                    break;
            }

            Storage::disk('public')->put($imagePath, $image->stream());
            return true;
        } catch (\Exception $e) {
            \Log::error('Image optimization failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate WebP version of an image
     *
     * @param string $imagePath
     * @param int $quality
     * @return string|null
     */
    public static function generateWebP($imagePath, $quality = null)
    {
        if (!Storage::disk('public')->exists($imagePath)) {
            return null;
        }

        $pathInfo = pathinfo($imagePath);
        $webpPath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '.webp';

        // Skip if WebP already exists
        if (Storage::disk('public')->exists($webpPath)) {
            return $webpPath;
        }

        $quality = $quality ?? self::DEFAULT_QUALITY['webp'];

        try {
            $image = Image::make(Storage::disk('public')->path($imagePath));
            $image->encode('webp', $quality);
            Storage::disk('public')->put($webpPath, $image->stream());
            return $webpPath;
        } catch (\Exception $e) {
            \Log::error('WebP generation failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get image dimensions
     *
     * @param string $imagePath
     * @return array|null
     */
    public static function getImageDimensions($imagePath)
    {
        if (!Storage::disk('public')->exists($imagePath)) {
            return null;
        }

        try {
            $image = Image::make(Storage::disk('public')->path($imagePath));
            return [
                'width' => $image->width(),
                'height' => $image->height(),
                'aspect_ratio' => round($image->width() / $image->height(), 2)
            ];
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Clean up old image variants
     *
     * @param string $originalPath
     * @return bool
     */
    public static function cleanupImageVariants($originalPath)
    {
        $pathInfo = pathinfo($originalPath);
        $baseName = $pathInfo['filename'];
        $directory = $pathInfo['dirname'];

        $pattern = $directory . '/' . $baseName . '-*w.*';
        $files = Storage::disk('public')->files($directory);

        foreach ($files as $file) {
            if (fnmatch($pattern, $file)) {
                Storage::disk('public')->delete($file);
            }
        }

        return true;
    }

    /**
     * Process uploaded image
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $directory
     * @param array $options
     * @return array
     */
    public static function processUploadedImage($file, $directory = 'images', $options = [])
    {
        $options = array_merge([
            'generate_responsive' => true,
            'generate_webp' => true,
            'optimize' => true,
            'max_width' => 1920,
            'quality' => 85
        ], $options);

        // Store original image
        $originalPath = $file->store($directory, 'public');

        // Optimize original if requested
        if ($options['optimize']) {
            self::optimizeImage($originalPath, $options['quality']);
        }

        $result = [
            'original' => $originalPath,
            'responsive' => [],
            'webp' => null
        ];

        // Generate responsive variants
        if ($options['generate_responsive']) {
            $result['responsive'] = self::generateResponsiveImages($originalPath);
        }

        // Generate WebP version
        if ($options['generate_webp']) {
            $result['webp'] = self::generateWebP($originalPath, $options['quality']);
        }

        return $result;
    }
}