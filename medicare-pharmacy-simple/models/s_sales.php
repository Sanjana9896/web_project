<?php
declare(strict_types=1);

final class Sales {
    public function __construct(private PDO $db) {}

     
    public function data(): array {
        $orders = [];
        $items = [];
        foreach ($this->db->query('SELECT * FROM sales_orders ORDER BY id DESC') as $row) {
            $orders[] = ['id' => $row['order_code'], 'customer' => $row['customer_name'],
                'address' => $row['address'], 'phone' => $row['phone'],
                'items' => (int) $row['item_count'], 'total' => (float) $row['total'],
                'fee' => (float) $row['delivery_fee'], 'status' => $row['status']];
        }
        foreach ($this->db->query('SELECT * FROM sales_order_items ORDER BY order_code, position') as $row) {
            $items[$row['order_code']][] = [$row['name'], $row['description'],
                (int) $row['quantity'], (bool) $row['checked']];
        }
        $medicines = [];
        foreach ($this->db->query('SELECT * FROM sales_medicines ORDER BY id') as $row) {
            $medicines[] = [$row['name'], $row['category'], (int) $row['stock'],
                $row['unit'], 'BDT ' . number_format((float) $row['price'], 2)];
        }
        return ['orders' => $orders, 'items' => $items, 'medicines' => $medicines,
            'events' => $this->events('')];
    }

     
    public function events(string $search): array {
        $query = $this->db->prepare('SELECT id, order_code, action_type, status, total_items FROM sales_order_events WHERE order_code LIKE ? OR status LIKE ? ORDER BY id DESC');
        $query->execute(['%' . $search . '%', '%' . $search . '%']);
        return $query->fetchAll();
    }

    private function event(string $id, string $action, string $status, int $count): void {
        $query = $this->db->prepare('INSERT INTO sales_order_events (order_code, action_type, status, total_items) VALUES (?, ?, ?, ?)');
        $query->execute([$id, $action, $status, $count]);
    }

     
    public function change(string $action, array $post): string {
        $id = Form::text($post, 'id');
        if ($action === 'update_event' || $action === 'delete_event') {
            if (!ctype_digit($id)) throw new InvalidArgumentException('Invalid history record.');
            if ($action === 'delete_event') {
                $query = $this->db->prepare('DELETE FROM sales_order_events WHERE id = ?');
                $query->execute([$id]);
            } else {
                $status = Form::text($post, 'status');
                if (!in_array($status, ['Processing', 'Ready', 'Notified'], true)) throw new InvalidArgumentException('Invalid status.');
                $query = $this->db->prepare('UPDATE sales_order_events SET status = ? WHERE id = ?');
                $query->execute([$status, $id]);
            }
            return $query->rowCount() ? 'History updated.' : 'No history change was needed.';
        }
        if (!preg_match('/^[0-9]{1,12}$/D', $id)) throw new InvalidArgumentException('Invalid order.');
        $this->db->beginTransaction();
        try {
            $query = $this->db->prepare('SELECT * FROM sales_orders WHERE order_code = ? FOR UPDATE');
            $query->execute([$id]);
            $order = $query->fetch();
            if (!$order) throw new InvalidArgumentException('Order not found.');
            $status = $order['status'];
            if ($action === 'start_packaging' && $status === 'Pending') {
                $this->db->prepare("UPDATE sales_orders SET status = 'Processing' WHERE order_code = ?")->execute([$id]);
                $this->event($id, $action, 'Processing', (int) $order['item_count']);
                $message = 'Packaging started.';
            } elseif ($action === 'check_item' && $status === 'Processing') {
                $position = Form::text($post, 'item');
                $checked = Form::text($post, 'checked');
                if (!ctype_digit($position) || !in_array($checked, ['0', '1'], true)) throw new InvalidArgumentException('Invalid item.');
                $this->db->prepare('UPDATE sales_order_items SET checked = ? WHERE order_code = ? AND position = ?')->execute([$checked, $id, $position]);
                $message = 'Packing progress saved.';
            } elseif ($action === 'process_order' && $status === 'Processing') {
                $query = $this->db->prepare('SELECT COUNT(*) AS total, SUM(checked = 0) AS remaining FROM sales_order_items WHERE order_code = ?');
                $query->execute([$id]);
                $counts = $query->fetch();
                if (!$counts['total'] || $counts['remaining']) throw new InvalidArgumentException('Check every item first.');
                $this->db->prepare("UPDATE sales_orders SET status = 'Ready' WHERE order_code = ?")->execute([$id]);
                $this->event($id, $action, 'Ready', (int) $order['item_count']);
                $message = 'Order ready for delivery.';
            } elseif ($action === 'notify_delivery' && $status === 'Ready') {
                $code = 'MD-' . $id;
                $query = $this->db->prepare('SELECT id FROM delivery_orders WHERE order_code = ?');
                $query->execute([$code]);
                if ($query->fetch()) throw new InvalidArgumentException('This delivery order already exists.');
                $otp = (string) random_int(1000, 9999);
                $query = $this->db->prepare('INSERT INTO delivery_orders (order_code, customer_name, address, phone, items, otp_hash) VALUES (?, ?, ?, ?, ?, ?)');
                $query->execute([$code, $order['customer_name'], $order['address'], $order['phone'],
                    $order['item_count'] . ' items', password_hash($otp, PASSWORD_DEFAULT)]);
                $this->db->prepare("UPDATE sales_orders SET status = 'Notified' WHERE order_code = ?")->execute([$id]);
                $this->event($id, $action, 'Notified', (int) $order['item_count']);
                $message = 'Added to delivery queue. Demo OTP: ' . $otp;
            } else {
                throw new InvalidArgumentException('This action is unavailable for the current order.');
            }
            $this->db->commit();
            return $message;
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $error;
        }
    }
}
