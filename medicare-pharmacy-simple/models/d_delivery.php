<?php
declare(strict_types=1);

class Delivery
{
    public function __construct(protected PDO $db) {}

     
    public function all(): array
    {
        return $this->db->query('SELECT id, order_code, customer_name, address, phone, items, status FROM delivery_orders ORDER BY id DESC')->fetchAll();
    }

     
    public function find(int $id): array|false
    {
        $query = $this->db->prepare('SELECT id, order_code, customer_name, address, phone, items, status FROM delivery_orders WHERE id = ?');
        $query->execute([$id]);
        return $query->fetch();
    }

     
    public function confirm(int $id, string $otp): string
    {
        if (!preg_match('/^[0-9]{4}$/D', $otp)) {
            return 'Enter exactly four digits.';
        }
        $this->db->beginTransaction();
        try {
            $query = $this->db->prepare('SELECT otp_hash, status, attempts, locked_until FROM delivery_orders WHERE id = ? FOR UPDATE');
            $query->execute([$id]);
            $order = $query->fetch();
            if (!$order || $order['status'] !== 'Shipping') {
                $message = 'Order not found or already delivered.';
            } elseif ((int) $order['locked_until'] > time()) {
                $message = 'Too many attempts. Try again in 15 minutes.';
            } elseif (!password_verify($otp, $order['otp_hash'])) {
                $attempts = (int) $order['locked_until'] > 0 ? 1 : (int) $order['attempts'] + 1;
                $query = $this->db->prepare('UPDATE delivery_orders SET attempts = ?, locked_until = ? WHERE id = ?');
                $query->execute([$attempts, $attempts >= 5 ? time() + 900 : 0, $id]);
                $message = $attempts >= 5 ? 'Too many attempts. Try again in 15 minutes.' : 'Incorrect OTP. Try again.';
            } else {
                $query = $this->db->prepare("UPDATE delivery_orders SET status = 'Delivered', attempts = 0, locked_until = 0 WHERE id = ?");
                $query->execute([$id]);
                $message = '';
            }
            $this->db->commit();
            return $message;
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
    }
}
