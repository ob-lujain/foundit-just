<?php
require 'includes/photos.php';
$name = $_GET['file'] ?? '';
if (!is_string($name) || !preg_match('/^[a-f0-9]{32}[.](jpg|png)$/D', $name, $parts)) {
    http_response_code(404);
    exit;
}
$file = photoDirectory() . '/' . $name;
if (!is_file($file)) {
    http_response_code(404);
    exit;
}
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'none'; sandbox");
header('Content-Type: ' . ($parts[1] === 'png' ? 'image/png' : 'image/jpeg'));
readfile($file);
