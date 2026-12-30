<?php
declare(strict_types=1);
require_once __DIR__ . '/s_auth.php';
require_once __DIR__ . '/../models/s_sales.php';
[$db, $user] = salesLogin();
header('Content-Type: application/json; charset=utf-8');
echo json_encode((new Sales($db))->events(Form::text($_GET, 'q')));
