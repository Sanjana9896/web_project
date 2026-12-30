<?php
declare(strict_types=1);
require_once __DIR__ . '/../models/bootstrap.php';
require_once __DIR__ . '/../models/session.php';
require_once __DIR__ . '/../models/cookies.php';
require_once __DIR__ . '/../models/d_delivery.php';
 
UserSession::start();
try {
    $db = Database::connect();
    $accounts = new Account($db);
    $cookies = new RememberCookies($db);
    $user = isset($_SESSION['user_id']) ? $accounts->find((int) $_SESSION['user_id']) : false;
    if (isset($_SESSION['user_id']) && !UserSession::valid($user)) {
        UserSession::clear();
        $_SESSION['token'] = bin2hex(random_bytes(32));
        $cookies->forget();
        $user = false;
    }
    if (!$user) {
        $user = $cookies->restore($accounts);
        if ($user) {
            UserSession::signIn($user);
        }
    }
    if (!$user || !in_array($user['role'], ['admin', 'delivery'], true)) {
        header('Location: a_app.php?page=login', true, 303);
        exit;
    }
     
    $delivery = new Delivery($db);
    $token = $_SESSION['token'];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!hash_equals($token, Form::text($_POST, 'token'))) {
            http_response_code(403);
            exit('Form expired. Refresh and try again.');
        }
        $action = Form::text($_POST, 'action');
        if ($action === 'logout') {
            $cookies->forget();
            UserSession::clear();
            $_SESSION['token'] = bin2hex(random_bytes(32));
            header('Location: a_app.php?page=login', true, 303);
            exit;
        }
        if ($action === 'confirm') {
            $id = (int) Form::text($_POST, 'id');
            $error = $delivery->confirm($id, Form::text($_POST, 'otp'));
            if (($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json') {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code($error ? 422 : 200);
                echo json_encode($error ? ['success' => false, 'message' => $error] : ['success' => true, 'redirect' => 'd_rider.php?page=details&id=' . $id]);
                exit;
            }
            UserSession::flash($error ?: 'Delivery confirmed successfully!');
            header('Location: d_rider.php?page=details&id=' . $id, true, 303);
            exit;
        }
        http_response_code(400);
        exit('Unknown action.');
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        exit;
    }
    $page = Form::text($_GET, 'page');
    $id = (int) Form::text($_GET, 'id');
    $order = in_array($page, ['details', 'confirm'], true) ? $delivery->find($id) : false;
    if (in_array($page, ['details', 'confirm'], true) && !$order) {
        http_response_code(404);
        exit('Order not found. <a href="d_rider.php">Back to queue</a>');
    }
    $orders = $page === '' || !in_array($page, ['details', 'confirm'], true) ? $delivery->all() : [];
    $message = $_SESSION['message'] ?? '';
    unset($_SESSION['message']);
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(503);
    exit('Database unavailable.');
}
header('Cache-Control: no-store');
require_once __DIR__ . '/../views/helpers.php';
require __DIR__ . '/../views/d_rider_view.php';
