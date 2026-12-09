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

$pdo->exec(<<<'SQL'
    CREATE TABLE IF NOT EXISTS wishlist_items (
        user_id BIGINT UNSIGNED NOT NULL,
        product_id VARCHAR(80) NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (user_id, product_id),
        INDEX idx_wishlist_product (product_id),
        INDEX idx_wishlist_user_created (user_id, created_at),
        CONSTRAINT fk_wishlist_user FOREIGN KEY (user_id) REFERENCES users(id)
            ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT fk_wishlist_product FOREIGN KEY (product_id) REFERENCES products(id)
            ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    SQL
);
fwrite(STDOUT, "La tabla de lista de deseos está lista.\n");
