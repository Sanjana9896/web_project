<?php
declare(strict_types=1);

require_once __DIR__ . '/s_auth.php';
[$db, $user] = salesLogin();
require __DIR__ . '/../views/s_success_view.php';
