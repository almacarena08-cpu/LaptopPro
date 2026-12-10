<?php
header('Content-Type: text/plain; charset=utf-8');
$app = require dirname(__DIR__) . '/config/app.php';
$basePath = rtrim($app['base_path'], '/');
$siteUrl = rtrim($app['base_url'], '/') . ($basePath === '' ? '' : $basePath);
echo "User-agent: *\nAllow: /\nDisallow: /.git/\nDisallow: /app/\nDisallow: /config/\nDisallow: /content/\nDisallow: /database/\nDisallow: /includes/\nSitemap: " . $siteUrl . "/sitemap.xml\n";
