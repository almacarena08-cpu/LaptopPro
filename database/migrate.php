<?php
declare(strict_types=1);

use Nexora\Database\Connection;

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Ejecutá esta actualización desde la consola de XAMPP.\n");
}

require_once dirname(__DIR__) . '/app/autoload.php';
$pdo = Connection::get();

$column = $pdo->query("SHOW COLUMNS FROM products LIKE 'stock_quantity'")->fetch();
if (!$column) {
    $pdo->exec('ALTER TABLE products ADD COLUMN stock_quantity SMALLINT UNSIGNED NOT NULL DEFAULT 25 AFTER specs_json');
    fwrite(STDOUT, "Inventario agregado: los productos existentes empiezan con 25 unidades de prueba.\n");
} else {
    fwrite(STDOUT, "El inventario ya estaba configurado.\n");
}
