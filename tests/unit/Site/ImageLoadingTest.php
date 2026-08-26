<?php

declare(strict_types=1);

$imageFiles = [];

foreach ([$root . '/public_html', $root . '/templates'] as $directory) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));

    foreach ($iterator as $file) {
        if (!$file->isFile() || !in_array(strtolower($file->getExtension()), ['php', 'html'], true)) {
            continue;
        }

        $imageFiles[] = $file->getPathname();
    }
}

$missingLazyLoading = [];
$imageCount = 0;

foreach ($imageFiles as $file) {
    $source = file_get_contents($file);

    if (!is_string($source)) {
        continue;
    }

    $html = preg_replace('/<\?(?:php|=)?[\s\S]*?\?>/i', '', $source);

    if (!is_string($html)) {
        continue;
    }

    preg_match_all('/<img\b[^>]*>/i', $html, $matches);

    foreach ($matches[0] as $tag) {
        $imageCount++;

        if (preg_match('/\bloading\s*=\s*["\']lazy["\']/i', $tag) !== 1) {
            $relativePath = str_replace($root . '/', '', $file);
            $missingLazyLoading[] = $relativePath;
        }
    }
}

$assert(
    $imageCount > 0 && $missingLazyLoading === [],
    'Every static image uses native lazy loading.'
);

$adminScript = file_get_contents($root . '/public_html/js/admin.js');
$assert(
    is_string($adminScript)
        && str_contains($adminScript, "image = document.createElement('img');")
        && str_contains($adminScript, "image.loading = 'lazy';"),
    'Images created dynamically by the admin interface use native lazy loading.'
);
