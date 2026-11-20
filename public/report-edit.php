<?php
require_once __DIR__ . '/bootstrap.php';

$controller = new \App\Controllers\ReportController();
if (\App\Core\Request::isPost()) {
    $controller->update();
} else {
    $controller->showEdit();
}
