<?php
declare(strict_types=1);

namespace Nexora\DAO;

use PDO;

final class ContactMessageDAO
{
    public function __construct(private readonly PDO $connection)
    {
    }

    public function create(array $message): void
    {
        $statement = $this->connection->prepare('INSERT INTO contact_messages (name, email, topic, message) VALUES (:name, :email, :topic, :message)');
        $statement->execute($message);
    }
}
