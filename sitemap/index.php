<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

header('Content-Type: application/xml; charset=utf-8');
header('X-Robots-Tag: noindex');
$paths = ['/', '/catalogo/', '/nosotros/', '/contacto/'];
foreach (get_products([], 1000) as $product) {
    $paths[] = '/producto/' . $product['slug'] . '/';
}
echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($paths as $path) {
    echo '  <url><loc>' . htmlspecialchars(absolute_url($path), ENT_XML1 | ENT_COMPAT, 'UTF-8') . '</loc></url>' . "\n";
}
echo "</urlset>\n";
