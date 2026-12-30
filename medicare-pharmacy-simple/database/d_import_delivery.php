<?php
declare(strict_types=1);
 
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../models/bootstrap.php';
$db = Database::connect();
$migration = 'delivery_initial_import_v1';
$check = $db->prepare('SELECT name FROM project_migrations WHERE name = ?');
$check->execute([$migration]);
if ($check->fetch()) {
    echo "Delivery import already completed.\n";
    exit;
}
$exists = $db->query("SELECT SCHEMA_NAME FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = 'medicare_delivery'")->fetchColumn();
if ($exists) {
     
    $rows = $db->query('SELECT order_code, customer_name, address, phone, items, otp, status FROM medicare_delivery.orders')->fetchAll();
} else {
    $rows = [
        ['order_code' => 'ORD-10475', 'customer_name' => 'Maria Binte Haque', 'address' => 'House 14, Rd 6, Dhanmondi, Dhaka', 'phone' => '+880 1712-334455', 'items' => '3 medicines', 'otp' => '4826', 'status' => 'Shipping'],
        ['order_code' => 'ORD-10476', 'customer_name' => "Ma'ariz Bin Bashar", 'address' => 'Flat 4B, Green Road, Dhaka', 'phone' => '+880 1712-334456', 'items' => '2 medicines', 'otp' => '7351', 'status' => 'Shipping'],
        ['order_code' => 'ORD-14643', 'customer_name' => 'Shihab Hasan', 'address' => 'Flat 4B, Green Road, Dhaka', 'phone' => '+880 1712-334457', 'items' => '1 medicine', 'otp' => '2194', 'status' => 'Delivered'],
    ];
}
$db->beginTransaction();
try {
    $insert = $db->prepare('INSERT INTO delivery_orders (order_code, customer_name, address, phone, items, otp_hash, status) VALUES (?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE order_code = order_code');
    foreach ($rows as $row) {
        if (!preg_match('/^[0-9]{4}$/D', (string) $row['otp']) || !in_array($row['status'], ['Shipping', 'Delivered'], true)) {
            throw new RuntimeException('Invalid OTP or status for order ' . $row['order_code']);
        }
        $insert->execute([$row['order_code'], $row['customer_name'], $row['address'], $row['phone'], $row['items'], password_hash((string) $row['otp'], PASSWORD_DEFAULT), $row['status']]);
    }
    $db->prepare('INSERT INTO project_migrations (name) VALUES (?)')->execute([$migration]);
    $db->commit();
    echo 'Delivery import completed. Source rows: ' . count($rows) . ". Existing order codes were kept.\n";
} catch (Throwable $error) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    throw $error;
}
