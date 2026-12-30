<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/bootstrap.php';
require_once __DIR__ . '/../models/session.php';
require_once __DIR__ . '/../models/cookies.php';
function salesLogin(): array {
    UserSession::start();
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
        if ($user) UserSession::signIn($user);
    }
    if (!$user || !in_array($user['role'], ['salesperson', 'admin'], true)) {
        header('Location: ../a_app.php?page=login', true, 303);
        exit;
    }
    return [$db, $user];
}
