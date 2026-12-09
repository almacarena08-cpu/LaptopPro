<?php
declare(strict_types=1);

namespace Nexora\DAO;

use PDO;

final class OrderDAO
{
    public function __construct(private readonly PDO $connection)
    {
    }

    public function create(array $order): int
    {
        $sql = 'INSERT INTO orders (order_number, user_id, address_id, recipient_name, recipient_phone, street, street_number, floor, apartment, neighborhood, city, province, postal_code, delivery_notes, payment_method, payment_status, order_status, subtotal, shipping, total, currency)
                VALUES (:order_number, :user_id, :address_id, :recipient_name, :recipient_phone, :street, :street_number, :floor, :apartment, :neighborhood, :city, :province, :postal_code, :delivery_notes, :payment_method, :payment_status, :order_status, :subtotal, :shipping, :total, :currency)';
        $statement = $this->connection->prepare($sql);
        $statement->execute($order);
        return (int) $this->connection->lastInsertId();
    }

    public function addItem(array $item): void
    {
        $sql = 'INSERT INTO order_items (order_id, product_id, product_name, product_slug, quantity, unit_price, line_total)
                VALUES (:order_id, :product_id, :product_name, :product_slug, :quantity, :unit_price, :line_total)';
        $statement = $this->connection->prepare($sql);
        $statement->execute($item);
    }

    public function findByIdForUser(int $id, int $userId): ?array
    {
        $statement = $this->connection->prepare('SELECT * FROM orders WHERE id = :id AND user_id = :user_id LIMIT 1');
        $statement->execute(['id' => $id, 'user_id' => $userId]);
        return $statement->fetch() ?: null;
    }

    public function findItems(int $orderId): array
    {
        $statement = $this->connection->prepare('SELECT product_name, product_slug, quantity, unit_price, line_total FROM order_items WHERE order_id = :order_id ORDER BY id');
        $statement->execute(['order_id' => $orderId]);
        return $statement->fetchAll();
    }

    public function findForUser(int $userId): array
    {
        $statement = $this->connection->prepare('SELECT id, order_number, order_status, payment_method, payment_status, total, created_at FROM orders WHERE user_id = :user_id ORDER BY created_at DESC');
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    public function findRecentForUser(int $userId, int $limit = 3): array
    {
        $limit = max(1, min(20, $limit));
        $statement = $this->connection->prepare('SELECT id, order_number, order_status, total, created_at FROM orders WHERE user_id = :user_id ORDER BY created_at DESC LIMIT ' . $limit);
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }
}
