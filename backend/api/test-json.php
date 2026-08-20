<?php

// CORS setup so localhost 5173 and 8000 can speak to eachother
header('Access-Control-Allow-Origin: http://localhost:5173');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  exit;
}

$json = file_get_contents('php://input');

$data = json_decode($json, true);

echo $data['name'];
