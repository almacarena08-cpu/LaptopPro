<?php
declare(strict_types=1);

namespace Nexora\DAO;

use PDO;

final class WishlistDAO
{
    public function __construct(private readonly PDO $connection)
    {
    }

    public function findActiveProductIds(int $userId): array
    {
        $statement = $this->connection->prepare(
            'SELECT w.product_id
             FROM wishlist_items w
             JOIN products p ON p.id = w.product_id AND p.is_active = 1
             WHERE w.user_id = :user_id
             ORDER BY w.created_at DESC'
        );
        $statement->execute(['user_id' => $userId]);
        return array_map('strval', $statement->fetchAll(PDO::FETCH_COLUMN));
    }

    public function findActiveProductsByUser(int $userId): array
    {
        $statement = $this->connection->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM wishlist_items w
             JOIN products p ON p.id = w.product_id AND p.is_active = 1
             JOIN categories c ON c.id = p.category_id
             WHERE w.user_id = :user_id
             ORDER BY w.created_at DESC'
        );
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    public function countActiveByUser(int $userId): int
    {
        $statement = $this->connection->prepare(
            'SELECT COUNT(*)
             FROM wishlist_items w
             JOIN products p ON p.id = w.product_id AND p.is_active = 1
             WHERE w.user_id = :user_id'
        );
        $statement->execute(['user_id' => $userId]);
        return (int) $statement->fetchColumn();
    }

    public function add(int $userId, string $productId): void
    {
        $statement = $this->connection->prepare(
            'INSERT IGNORE INTO wishlist_items (user_id, product_id) VALUES (:user_id, :product_id)'
        );
        $statement->execute(['user_id' => $userId, 'product_id' => $productId]);
    }

    public function addMany(int $userId, array $productIds): void
    {
        if ($productIds === []) {
            return;
        }

        $statement = $this->connection->prepare(
            'INSERT IGNORE INTO wishlist_items (user_id, product_id) VALUES (:user_id, :product_id)'
        );
        foreach (array_unique(array_map('strval', $productIds)) as $productId) {
            $statement->execute(['user_id' => $userId, 'product_id' => $productId]);
        }
    }

    public function remove(int $userId, string $productId): void
    {
        $statement = $this->connection->prepare(
            'DELETE FROM wishlist_items WHERE user_id = :user_id AND product_id = :product_id'
        );
        $statement->execute(['user_id' => $userId, 'product_id' => $productId]);
    }
}
