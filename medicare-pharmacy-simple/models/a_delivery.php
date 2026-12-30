<?php
declare(strict_types=1);

require_once __DIR__ . '/d_delivery.php';

final class AdminDelivery extends Delivery
{
    public function save(int $id, array $data, string $otp): void
    {
        $fields = [$data['order_code'], $data['customer_name'], $data['address'], $data['phone'], $data['items']];
        if ($id === 0) {
            $query = $this->db->prepare('INSERT INTO delivery_orders (order_code, customer_name, address, phone, items, otp_hash) VALUES (?, ?, ?, ?, ?, ?)');
            $fields[] = password_hash($otp, PASSWORD_DEFAULT);
        } else {
            $sql = 'UPDATE delivery_orders SET order_code = ?, customer_name = ?, address = ?, phone = ?, items = ?';
            if ($otp !== '') {
                $sql .= ', otp_hash = ?, attempts = 0, locked_until = 0';
                $fields[] = password_hash($otp, PASSWORD_DEFAULT);
            }
            $query = $this->db->prepare($sql . ' WHERE id = ?');
            $fields[] = $id;
        }
        $query->execute($fields);
    }

     
    public function delete(int $id): bool
    {
        $query = $this->db->prepare('DELETE FROM delivery_orders WHERE id = ?');
        $query->execute([$id]);
        return $query->rowCount() === 1;
    }
}
