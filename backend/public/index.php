<?php

header('Content-Type: application/json');

echo json_encode([
    'message' => 'Welcome to ShopixPHP API',
    'status' => 'success'
]);