<?php
require_once __DIR__ . '/bootstrap.php';

$controller = new \App\Controllers\AuthController();
if (\App\Core\Request::isPost()) {
    $controller->login();
} else {
    $controller->showLogin();
}
