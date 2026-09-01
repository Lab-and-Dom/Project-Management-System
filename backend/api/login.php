<?php

header('Access-Control-Allow-Origin: http://localhost:5173');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

require_once __DIR__ . '/database.php';

$input = json_decode(
    file_get_contents('php://input'),
    true
);

$email = $input['email'];
$password = $input['password'];

if (!$email || !$password) {
    echo json_encode([
        'success' => false,
        'message' => 'Shmogle'
    ]);

    exit;
};

var_dump($input);
