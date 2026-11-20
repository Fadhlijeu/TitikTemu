<?php
require_once __DIR__ . '/bootstrap.php';

$controller = new \App\Controllers\DashboardController();
if (\App\Core\Request::isPost()) {
    $controller->updateProfile();
} else {
    $controller->profile();
}
