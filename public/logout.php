<?php
require_once __DIR__ . '/bootstrap.php';

$controller = new \App\Controllers\AuthController();
$controller->logout();
