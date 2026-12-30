<?php
declare(strict_types=1);

final class Account
{
    public function __construct(private PDO $db)
    {
    }

    public function find(int $id): array|false
    {
        $statement = $this->db->prepare('SELECT * FROM accounts WHERE id = ?');
        $statement->execute([$id]);
        return $statement->fetch();
    }

    public function authenticate(string $username, string $password): array|false
    {
        $statement = $this->db->prepare('SELECT * FROM accounts WHERE username = ?');
        $statement->execute([$username]);
        $account = $statement->fetch();
        return $account && password_verify($password, $account['password_hash']) ? $account : false;
    }

    public function create(string $name, string $email, string $username, string $password, string $role = 'admin'): int
    {
        $statement = $this->db->prepare('INSERT INTO accounts (name, email, username, password_hash, role) VALUES (?, ?, ?, ?, ?)');
        $statement->execute([$name, $email, $username, password_hash($password, PASSWORD_DEFAULT), $role]);
        return (int) $this->db->lastInsertId();
    }

    public function deliveryPeople(): array
    {
        return $this->db->query("SELECT id, name, email, username FROM accounts WHERE role = 'delivery' ORDER BY id DESC")->fetchAll();
    }

    public function updateProfile(int $id, string $name, string $email, string $username): void
    {
        $statement = $this->db->prepare('UPDATE accounts SET name = ?, email = ?, username = ? WHERE id = ?');
        $statement->execute([$name, $email, $username, $id]);
    }

    public function updatePassword(array $account, string $password): bool
    {
        $statement = $this->db->prepare(
            'UPDATE accounts SET password_hash = ?, password_updated_at = CURRENT_TIMESTAMP WHERE id = ? AND password_hash = ?'
        );
        $statement->execute([password_hash($password, PASSWORD_DEFAULT), $account['id'], $account['password_hash']]);
        return $statement->rowCount() === 1;
    }

    public function requestRecovery(string $email): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO recovery_requests (account_id) SELECT id FROM accounts WHERE email = ?'
        );
        $statement->execute([$email]);
    }
}
