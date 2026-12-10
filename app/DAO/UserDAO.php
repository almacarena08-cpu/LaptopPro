<?php
declare(strict_types=1);

namespace Nexora\DAO;

use DomainException;
use PDO;
use PDOException;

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

    public function resolveGoogleAccount(string $googleSub, string $email, string $fullName): int
    {
        $attempt = 0;
        while (true) {
            try {
                return $this->resolveGoogleAccountInTransaction($googleSub, $email, $fullName);
            } catch (PDOException $exception) {
                $sqlState = $exception->errorInfo[0] ?? null;
                if ($sqlState !== '23000' || $attempt > 0) {
                    throw $exception;
                }
                $attempt++;
            }
        }
    }

    private function resolveGoogleAccountInTransaction(string $googleSub, string $email, string $fullName): int
    {
        $this->connection->beginTransaction();
        try {
            $statement = $this->connection->prepare('SELECT id FROM users WHERE google_sub = :google_sub LIMIT 1 FOR UPDATE');
            $statement->execute(['google_sub' => $googleSub]);
            $userId = $statement->fetchColumn();
            if ($userId !== false) {
                $this->connection->commit();
                return (int) $userId;
            }

            $statement = $this->connection->prepare('SELECT id, google_sub FROM users WHERE email = :email LIMIT 1 FOR UPDATE');
            $statement->execute(['email' => $email]);
            $account = $statement->fetch();
            if ($account) {
                $linkedGoogleSub = $account['google_sub'];
                if ($linkedGoogleSub !== null && !hash_equals((string) $linkedGoogleSub, $googleSub)) {
                    throw new DomainException('Esta cuenta de Google ya está vinculada a otro usuario.');
                }
                if ($linkedGoogleSub === null) {
                    $statement = $this->connection->prepare('UPDATE users SET google_sub = :google_sub WHERE id = :id AND google_sub IS NULL');
                    $statement->execute(['google_sub' => $googleSub, 'id' => $account['id']]);
                    if ($statement->rowCount() !== 1) {
                        throw new DomainException('No se pudo vincular Google con la cuenta existente.');
                    }
                }
                $this->connection->commit();
                return (int) $account['id'];
            }

            $localPart = explode('@', $email, 2)[0];
            $baseUsername = preg_replace('/[^A-Za-z0-9_.-]/', '-', $localPart) ?? '';
            $baseUsername = trim($baseUsername, '._-');
            if (\strlen($baseUsername) < 3) {
                $baseUsername = 'googleuser';
            }
            $username = substr($baseUsername, 0, 20) . '_g' . bin2hex(random_bytes(4));
            $fullName = trim($fullName);
            if ($fullName === '') {
                $fullName = $localPart;
            }
            $fullName = mb_substr($fullName, 0, 100, 'UTF-8');
            $passwordHash = password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT);
            $statement = $this->connection->prepare(
                'INSERT INTO users (username, email, full_name, password_hash, google_sub) VALUES (:username, :email, :full_name, :password_hash, :google_sub)'
            );
            $statement->execute([
                'username' => $username,
                'email' => $email,
                'full_name' => $fullName,
                'password_hash' => $passwordHash,
                'google_sub' => $googleSub,
            ]);
            $userId = (int) $this->connection->lastInsertId();
            $this->connection->commit();
            return $userId;
        } finally {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }
        }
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
