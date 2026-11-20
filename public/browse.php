<?php
require_once __DIR__ . '/bootstrap.php';

$controller = new \App\Controllers\BrowseController();
$controller->index();
