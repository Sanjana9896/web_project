<?php
declare(strict_types=1);
require_once __DIR__ . '/s_auth.php';
require_once __DIR__ . '/../models/s_sales.php';
 
[$db, $user] = salesLogin();
$action = Form::text($_POST, 'action');
$json = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
 
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals((string) ($_SESSION['token'] ?? ''), Form::text($_POST, 'token'))) {
    http_response_code(403);
    exit('Form expired. Please refresh.');
}
if ($action === 'logout') {
    (new RememberCookies($db))->forget();
    UserSession::clear();
    $_SESSION['token'] = bin2hex(random_bytes(32));
    header('Location: ../a_app.php?page=login', true, 303);
    exit;
}
header('Content-Type: application/json; charset=utf-8');
 
try {
    $message = (new Sales($db))->change($action, $_POST);
    echo json_encode(['message' => $message]);
} catch (InvalidArgumentException $error) {
    http_response_code(422);
    echo json_encode(['message' => $error->getMessage()]);
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo json_encode(['message' => 'Database update failed.']);
}
