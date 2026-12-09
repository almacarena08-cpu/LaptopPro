<?php
declare(strict_types=1);

namespace Nexora\DAO;

use PDO;

final class NewsletterDAO
{
    public function __construct(private readonly PDO $connection)
    {
    }

    public function subscribe(string $email): void
    {
        $statement = $this->connection->prepare('INSERT INTO newsletter_subscribers (email) VALUES (:email) ON DUPLICATE KEY UPDATE is_active = 1, consented_at = CURRENT_TIMESTAMP');
        $statement->execute(['email' => mb_strtolower($email, 'UTF-8')]);
    }
}
