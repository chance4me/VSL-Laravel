<?php
$assetPath = '';

if (!function_exists('cache_version')) {
    function cache_version(): string
    {
        $versionFile = storage_path('app/cache_version.txt');
        
        if (file_exists($versionFile)) {
            return trim(file_get_contents($versionFile));
        }
        
        return '';
    }
}

if (!function_exists('versionize')) {
    function versionize(string $path): string
    {
        return asset($path) . '?v=' . cache_version();
    }
}
