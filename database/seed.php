<?php
declare(strict_types=1);

use Nexora\DAO\ProductDAO;
use Nexora\Database\Connection;

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Ejecutá este archivo desde la consola de XAMPP.\n");
}

require_once dirname(__DIR__) . '/app/autoload.php';
$pdo = Connection::get();
$contentDirectory = dirname(__DIR__) . '/content';
$source = array_merge(
    json_decode(file_get_contents($contentDirectory . '/products.json'), true, 512, JSON_THROW_ON_ERROR),
    json_decode(file_get_contents($contentDirectory . '/products-extra.json'), true, 512, JSON_THROW_ON_ERROR)
);
$productDao = new ProductDAO($pdo);

$pdo->beginTransaction();
try {
    foreach ($source as $product) {
        $productDao->upsertProduct($product);
    }
    $pdo->commit();
    fwrite(STDOUT, count($source) . " productos cargados o actualizados en la base nexora.\n");
} catch (Throwable $exception) {
    $pdo->rollBack();
    fwrite(STDERR, 'No se pudo cargar el catálogo: ' . $exception->getMessage() . "\n");
    exit(1);
}
