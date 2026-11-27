<?php
require_once __DIR__ . '/bootstrap.php';

$controller = new \App\Controllers\DashboardController();
$controller->markNotificationsRead();
