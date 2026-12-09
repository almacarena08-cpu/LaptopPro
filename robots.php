<?php
header('Content-Type: text/plain; charset=utf-8');
$app = require __DIR__ . '/config/app.php';
$basePath = rtrim($app['base_path'], '/');
$siteUrl = rtrim($app['base_url'], '/') . ($basePath === '' ? '' : $basePath);
echo "User-agent: *\nAllow: /\nDisallow: /database/\nDisallow: /config/\nDisallow: /includes/\nSitemap: " . $siteUrl . "/sitemap.xml\n";
