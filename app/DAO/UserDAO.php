<?php
declare(strict_types=1);

namespace Nexora\DAO;

use PDO;

final class UserDAO
{
    public function __construct(private readonly PDO $connection)
    {
    }

    public function findById(int $id): ?array
    {
        $statement = $this->connection->prepare('SELECT id, username, email, full_name, created_at FROM users WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    public function findForAuthentication(string $identifier): ?array
    {
        $statement = $this->connection->prepare('SELECT id, password_hash FROM users WHERE username = :username OR email = :email LIMIT 1');
        $statement->execute(['username' => $identifier, 'email' => mb_strtolower($identifier, 'UTF-8')]);
        return $statement->fetch() ?: null;
    }

    public function create(string $username, string $email, string $fullName, string $passwordHash): int
    {
        $statement = $this->connection->prepare('INSERT INTO users (username, email, full_name, password_hash) VALUES (:username, :email, :full_name, :password_hash)');
        $statement->execute([
            'username' => $username,
            'email' => $email,
            'full_name' => $fullName,
            'password_hash' => $passwordHash,
        ]);
        return (int) $this->connection->lastInsertId();
    }

    public function findPasswordHash(int $id): string|false
    {
        $statement = $this->connection->prepare('SELECT password_hash FROM users WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        return $statement->fetchColumn();
    }

    public function delete(int $id): bool
    {
        $statement = $this->connection->prepare('DELETE FROM users WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $statement->rowCount() === 1;
    }
}
