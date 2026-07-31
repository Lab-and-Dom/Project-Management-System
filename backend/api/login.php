<?php
// This is a simple backend placeholder for the login system.
// It reads POST data, checks the credentials, and returns a JSON response.

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    // Read the JSON body sent from the frontend login form.
    $input = json_decode(file_get_contents('php://input'), true) ?? [];

    $email = $input['email'] ?? '';
    $password = $input['password'] ?? '';

    // Demo login check: this will be replaced later with a real database lookup.
    if ($email === 'admin@example.com' && $password === 'password123') {
        echo json_encode([
            'success' => true,
            'message' => 'Login successful',
            'token' => 'demo-token'
        ]);
    } else {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid credentials'
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
}
