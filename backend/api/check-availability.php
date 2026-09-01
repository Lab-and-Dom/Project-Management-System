<?php

header('Content-Type: application/json');

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/user-functions.php';

$available = isUserAvailable(
  $connection,
  'Test User 5',
  'testuser5@gmail.com'
);

// echo $available ? ' Available ' : ' Already taken '; OR you can do this instead to check

echo json_encode([
  'available' => $available
]);
