<?php
declare(strict_types=1);

namespace Nexora\DAO;

use PDO;

final class AddressDAO
{
    public function __construct(private readonly PDO $connection)
    {
    }

    public function findActiveByUser(int $userId): array
    {
        $statement = $this->connection->prepare('SELECT * FROM user_addresses WHERE user_id = :user_id AND is_active = 1 ORDER BY is_default DESC, created_at DESC');
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    public function findArchivedByUser(int $userId): array
    {
        $statement = $this->connection->prepare('SELECT * FROM user_addresses WHERE user_id = :user_id AND is_active = 0 ORDER BY archived_at DESC, created_at DESC');
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    public function countActiveByUser(int $userId): int
    {
        $statement = $this->connection->prepare('SELECT COUNT(*) FROM user_addresses WHERE user_id = :user_id AND is_active = 1');
        $statement->execute(['user_id' => $userId]);
        return (int) $statement->fetchColumn();
    }

    public function create(int $userId, array $address, bool $makeDefault = false): int
    {
        if ($makeDefault) {
            $this->clearDefault($userId);
        }
        $statement = $this->connection->prepare('INSERT INTO user_addresses (user_id, label, recipient_name, phone, street, street_number, floor, apartment, neighborhood, city, province, postal_code, delivery_notes, is_default) VALUES (:user_id, :label, :recipient_name, :phone, :street, :street_number, :floor, :apartment, :neighborhood, :city, :province, :postal_code, :delivery_notes, :is_default)');
        $statement->execute([
            'user_id' => $userId,
            'label' => $address['label'],
            'recipient_name' => $address['recipient_name'],
            'phone' => $address['phone'],
            'street' => $address['street'],
            'street_number' => $address['street_number'],
            'floor' => $address['floor'] !== '' ? $address['floor'] : null,
            'apartment' => $address['apartment'] !== '' ? $address['apartment'] : null,
            'neighborhood' => $address['neighborhood'] !== '' ? $address['neighborhood'] : null,
            'city' => $address['city'],
            'province' => $address['province'],
            'postal_code' => $address['postal_code'],
            'delivery_notes' => $address['delivery_notes'] !== '' ? $address['delivery_notes'] : null,
            'is_default' => $makeDefault ? 1 : 0,
        ]);
        return (int) $this->connection->lastInsertId();
    }

    public function findActiveForUserForUpdate(int $id, int $userId): ?array
    {
        $statement = $this->connection->prepare('SELECT * FROM user_addresses WHERE id = :id AND user_id = :user_id AND is_active = 1 FOR UPDATE');
        $statement->execute(['id' => $id, 'user_id' => $userId]);
        return $statement->fetch() ?: null;
    }

    public function clearDefault(int $userId): void
    {
        $statement = $this->connection->prepare('UPDATE user_addresses SET is_default = 0 WHERE user_id = :user_id AND is_active = 1');
        $statement->execute(['user_id' => $userId]);
    }

    public function setDefault(int $id, int $userId): bool
    {
        $this->clearDefault($userId);
        $statement = $this->connection->prepare('UPDATE user_addresses SET is_default = 1 WHERE id = :id AND user_id = :user_id AND is_active = 1');
        $statement->execute(['id' => $id, 'user_id' => $userId]);
        return $statement->rowCount() === 1;
    }

    public function archive(int $id, int $userId): bool
    {
        $statement = $this->connection->prepare('UPDATE user_addresses SET is_active = 0, is_default = 0, archived_at = CURRENT_TIMESTAMP WHERE id = :id AND user_id = :user_id AND is_active = 1');
        $statement->execute(['id' => $id, 'user_id' => $userId]);
        return $statement->rowCount() === 1;
    }

    public function promoteFirstActive(int $userId): void
    {
        $statement = $this->connection->prepare('UPDATE user_addresses SET is_default = 1 WHERE user_id = :user_id AND is_active = 1 ORDER BY is_default DESC, id ASC LIMIT 1');
        $statement->execute(['user_id' => $userId]);
    }
}
