<?php
declare(strict_types=1);

namespace Nexora\DAO;

use PDO;

final class SchemaDAO
{
    public function __construct(private readonly PDO $connection)
    {
    }

    public function assertApplicationSchema(): void
    {
        foreach ([
            'SELECT id FROM categories LIMIT 0',
            'SELECT id, stock_quantity FROM products LIMIT 0',
            'SELECT id, google_sub FROM users LIMIT 0',
            'SELECT id FROM user_addresses LIMIT 0',
            'SELECT user_id, product_id FROM wishlist_items LIMIT 0',
            'SELECT id FROM orders LIMIT 0',
            'SELECT id FROM order_items LIMIT 0',
        ] as $statement) {
            $this->connection->query($statement);
        }
    }
}
