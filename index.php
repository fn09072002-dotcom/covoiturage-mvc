<?php

session_start();

require_once __DIR__ . '/utils/router.php';
require_once __DIR__ . '/controller/auth_controller.php';
require_once __DIR__ . '/controller/trajet_controller.php';
require_once __DIR__ . '/controller/reservation_controller.php';

$route = $_GET['route'] ?? 'auth.login';

echo router($route);
