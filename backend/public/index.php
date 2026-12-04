<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';

$dbHost = $_ENV['DB_HOST'];

echo $dbHost;


// header('Content-Type: application/json');

// echo json_encode([
//     'message' => 'Welcome to ShopixPHP API',
//     'status' => 'success'
// ]);