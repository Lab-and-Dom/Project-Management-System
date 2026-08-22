<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<style>
  body {
    background-color: black;
    color: white;
  }
</style>

</html>

<?php

$connection = pg_connect(
  "host=" . getenv('DB_HOST') .
    " dbname=" . getenv('DB_NAME') .
    " user=" . getenv('DB_USER') .
    " password=" . getenv('DB_PASSWORD')
);

if ($connection) {
  echo 'DATABASE CONNECTED SUCCESFULLY <br>';
} else {
  echo 'DATABASE CONNECTION FAILED <br>';
}

// looks at the ACTUAL users table, finds the highest "Test User N" number currently there, and returns N+1.
function getNextCount($connection)
{
  $query = "
    SELECT username
    FROM users
    WHERE username ~ '^Test User [0-9]+$'
    ORDER BY (substring(username FROM 'Test User ([0-9]+)'))::int DESC
    LIMIT 1
  ";

  $result = pg_query($connection, $query);
  $row = pg_fetch_assoc($result);

  if (!$row) {
    return 1; // no "Test User N" rows exist yet — start at 1
  }

  // pull the number back out of "Test User 7" -> 7, then add 1
  $matches = [];
  preg_match('/Test User (\d+)/', $row['username'], $matches);
  return (int)$matches[1] + 1;
}

function createUser($connection)
{
  $count = getNextCount($connection);

  $username = "Test User " . $count;
  $email = "testuseremail" . $count . "@gmail.com";

  $password = password_hash(
    "Test User Password " . $count,
    PASSWORD_DEFAULT
  );

  $result = testInsertion(
    $connection,
    $username,
    $email,
    $password
  );

  if ($result === true) {
    echo "User inserted successfully: {$username}";
  }
  // on failure, testInsertion() already echoed why —
  // and since the next reload re-queries MAX() from the real table,
  // it naturally moves forward without needing a manual increment step
}

function testInsertion(
  $connection,
  string $username,
  string $email,
  string $password
) {

  $query = '
    INSERT INTO users (
      name,
      surname,
      date_of_birth,
      gender,
      username,
      email,
      password,
      profile_picture,
      created_at,
      last_active_at,
      activity_status
    )
    VALUES (
      $1,
      $2,
      $3,
      $4,
      $5,
      $6,
      $7,
      $8,
      CURRENT_TIMESTAMP,
      CURRENT_TIMESTAMP,
      $9
    )
  ';

  $params = [
    'Name',
    'Surname',
    '2001-01-01',
    'Male',
    $username,
    $email,
    $password,
    'picture',
    'Active'
  ];

  $result = pg_query_params(
    $connection,
    $query,
    $params
  );

  if ($result) {
    return true;
  }

  $error = pg_last_error($connection);

  if (str_contains($error, 'users_username_key')) {
    echo "Username ({$username}) already exists.<br>";
    return false;
  }

  if (str_contains($error, 'users_email_key')) {
    echo "Email ({$email}) already in use.<br>";
    return false;
  }

  echo "Database error: {$error}<br>";

  return false;
}

function deleteAllUsers($connection)
{
  $query = '
    DELETE FROM users;  
  ';

  $runQuery = pg_query(
    $connection,
    $query
  );

  echo '<br> Users deleted succesfully! <br>';
}

///////////////////// Uncomment this and refresh page to delete users and restart testing phase
// deleteAllUsers($connection);
createUser($connection);

///////////////////// Get all users, run through specific info in the database, later usable in a safer method maybe
// $queryGetUsers = '
//   SELECT * FROM users;
// ';

// $runGetUsers = pg_query(
//   $connection,
//   $queryGetUsers
// );

// while ($user = pg_fetch_assoc($runGetUsers)) {
//   echo "<br> {$user['username']} - {$user['email']} <br>";
//   echo '<br> Success! <br>';
// }

function isUsernameAvailable($connection, string $username, string $email)
{

  $query = "
    SELECT username, email FROM users
    WHERE username = $1 OR email = $2;
  ";

  $runQuery = pg_query_params(
    $connection,
    $query,
    [
      $username, // $1
      $email     // $2
    ]
  );

  $result = pg_num_rows($runQuery);

  if ($result) {
    return false;
  } else {
    return true;
  }
}

isUsernameAvailable($connection, 'Test User 5', 'testuser5@gmail.com');
?>