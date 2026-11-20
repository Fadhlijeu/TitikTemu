<?php
require_once __DIR__ . '/bootstrap.php';

$controller = new \App\Controllers\ClaimController();
if (\App\Core\Request::isPost()) {
    $controller->store();
} else {
    $controller->showCreate();
}
