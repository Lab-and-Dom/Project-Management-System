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

<!--
<body>
  <form action="database-php.php" method="post">
    <label>name:</label>
    <input type="text" name="name" required>
    <input type="submit" name="submit" value="submit">
  </form>
</body>
-->

</html>

<?php

$connection = pg_connect(
  "host=" . getenv('DB_HOST') .
    " dbname=" . getenv('DB_NAME') .
    " user=" . getenv('DB_USER') .
    " password=" . getenv('DB_PASSWORD')
);

if ($connection) {
  echo 'CONNECTED SUCCESFULLY <br>';
} else {
  echo 'CONNECTION FAILED <br>';
}


function createUser($connection)
{
  $count = 1;

  while (true) {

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
      break;
    }

    $count++;
  }
}

function testInsertion(
  $connection,
  $username,
  $email,
  $password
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

createUser($connection);
?>