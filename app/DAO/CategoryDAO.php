<?php
declare(strict_types=1);

namespace Nexora\DAO;

use PDO;

final class CategoryDAO
{
    public function __construct(private readonly PDO $connection)
    {
    }

    public function findAllWithProductCount(): array
    {
        $sql = 'SELECT c.id, c.slug, c.name, c.sort_order, COUNT(p.id) AS product_count
                FROM categories c
                LEFT JOIN products p ON p.category_id = c.id AND p.is_active = 1
                GROUP BY c.id, c.slug, c.name, c.sort_order
                ORDER BY c.sort_order, c.name';
        return $this->connection->query($sql)->fetchAll();
    }
}
