<?php
// Read and minify critical CSS
$criticalCssPath = resource_path('css/critical.css');
if (file_exists($criticalCssPath)) {
    $criticalCss = file_get_contents($criticalCssPath);
    // Basic CSS minification
    $criticalCss = preg_replace('/\/\*.*?\*\//s', '', $criticalCss); // Remove comments
    $criticalCss = preg_replace('/\s+/', ' ', $criticalCss); // Compress whitespace
    $criticalCss = trim($criticalCss);
    echo $criticalCss;
}
?>