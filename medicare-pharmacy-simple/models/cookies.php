<?php
declare(strict_types=1);

 
final class RememberCookies
{
    private const NAME = 'MEDICARE_REMEMBER';
    private const DURATION = 30 * 86400;

    public function __construct(private PDO $db) {}

    private function write(string $value, int $expires): void
    {
        setcookie(self::NAME, $value, [
            'expires' => $expires,
            'path' => '/',
            'httponly' => true,
            'secure' => UserSession::secure(),
            'samesite' => 'Lax',
        ]);
    }

    private function parts(): ?array
    {
        $value = $_COOKIE[self::NAME] ?? '';
        if (!is_string($value) || !preg_match('/^([a-f0-9]{32}):([a-f0-9]{64})$/D', $value, $matches)) {
            return null;
        }
        return [$matches[1], $matches[2]];
    }

     
    public function forget(): void
    {
        $parts = $this->parts();
        if ($parts) {
            $statement = $this->db->prepare('DELETE FROM remember_tokens WHERE selector = ?');
            $statement->execute([$parts[0]]);
        }
        $this->write('', time() - 3600);
    }

     
    public function issue(int $accountId): void
    {
        $this->forget();
        $selector = bin2hex(random_bytes(16));
        $validator = bin2hex(random_bytes(32));
        $expires = time() + self::DURATION;
        $statement = $this->db->prepare(
            'INSERT INTO remember_tokens (selector, validator_hash, account_id, expires_at) VALUES (?, ?, ?, ?)'
        );
        $statement->execute([$selector, hash('sha256', $validator), $accountId, $expires]);
        $this->write($selector . ':' . $validator, $expires);
    }

     
    public function restore(Account $accounts): array|false
    {
        $parts = $this->parts();
        if (!$parts) {
            return false;
        }
        [$selector, $validator] = $parts;
        $statement = $this->db->prepare('SELECT * FROM remember_tokens WHERE selector = ? AND expires_at > ?');
        $statement->execute([$selector, time()]);
        $token = $statement->fetch();
        if (!$token || !hash_equals($token['validator_hash'], hash('sha256', $validator))) {
            $this->write('', time() - 3600);
            return false;
        }
        $account = $accounts->find((int) $token['account_id']);
        if (!$account) {
            $this->forget();
            return false;
        }
         
        $next = bin2hex(random_bytes(32));
        $update = $this->db->prepare(
            'UPDATE remember_tokens SET validator_hash = ? WHERE selector = ? AND validator_hash = ? AND expires_at > ?'
        );
        $update->execute([hash('sha256', $next), $selector, $token['validator_hash'], time()]);
        if ($update->rowCount() !== 1) {
            return false;
        }
        $this->write($selector . ':' . $next, (int) $token['expires_at']);
        return $account;
    }

    public function revokeAll(int $accountId): void
    {
        $statement = $this->db->prepare('DELETE FROM remember_tokens WHERE account_id = ?');
        $statement->execute([$accountId]);
        $this->write('', time() - 3600);
    }
}
