<?php
require_once __DIR__ . '/s_auth.php';
require_once __DIR__ . '/../models/s_sales.php';
require_once __DIR__ . '/../views/helpers.php';
 
[$db, $user] = salesLogin();
$sales = new Sales($db);
$data = $sales->data();
foreach ($data['orders'] as &$order) {
    foreach (['customer', 'address', 'phone'] as $field) $order[$field] = e($order[$field]);
}
unset($order);
foreach ($data['items'] as &$items) {
    foreach ($items as &$item) {
        $item[0] = e($item[0]);
        $item[1] = e($item[1]);
    }
    unset($item);
}
unset($items);
foreach ($data['medicines'] as &$medicine) {
    foreach ([0, 1, 3] as $field) $medicine[$field] = e($medicine[$field]);
}
unset($medicine);
$data['name'] = e($user['name']);
$data['token'] = $_SESSION['token'];
header('Cache-Control: no-store');
require __DIR__ . '/../views/s_view.php';
