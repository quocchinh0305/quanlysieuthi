<?php
function getProductImageUrl($imagePath) {
    $imagePath = trim((string) $imagePath);
    if ($imagePath === '') {
        return '';
    }

    if (preg_match('#^https?://#i', $imagePath)) {
        return filter_var($imagePath, FILTER_VALIDATE_URL) ? $imagePath : '';
    }

    $relativePath = str_replace('\\', '/', $imagePath);
    $relativePath = preg_replace('#^/?quanlysieuthi/#', '', $relativePath);
    $relativePath = ltrim($relativePath, '/');
    $segments = explode('/', $relativePath);
    if (
        $relativePath === '' ||
        in_array('..', $segments, true) ||
        preg_match('/^[a-zA-Z]:/', $relativePath)
    ) {
        return '';
    }

    $projectRoot = dirname(__DIR__);
    $candidates = [$projectRoot . '/' . $relativePath];
    if (strpos($relativePath, '/') === false) {
        $candidates[] = $projectRoot . '/hinhanh/' . $relativePath;
    }

    foreach ($candidates as $filePath) {
        if (is_file($filePath)) {
            $publicPath = str_replace('\\', '/', substr($filePath, strlen($projectRoot)));
            return '/quanlysieuthi' . implode('/', array_map('rawurlencode', explode('/', $publicPath)));
        }
    }

    return '';
}
