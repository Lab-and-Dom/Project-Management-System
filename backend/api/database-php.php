<?php

$connection = pg_connect( // all envs are in dockerfile and used like this for safety reasons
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


$name = 'Test';
$surname = "Tester";
$email = "test@tester.test";
$username = "testuser";
$password = 'testpassword123';
$hashPassword = password_hash($password, PASSWORD_DEFAULT);

$name2 = 'user2name';
$surname2 = "user2surname";
$email2 = "user2@tester.test";
$username2 = "user2username";
$password2 = 'user2password';
$hashPassword2 = password_hash($password2, PASSWORD_DEFAULT);


// TEST IF USER ALREADY EXIST
$checkQuery = "
    SELECT id, username
    FROM users
    WHERE username = 'user2name'
";

$checkResult = pg_query(
  $connection,
  $checkQuery
);

if (pg_num_rows($checkResult) > 0) {

  $user = pg_fetch_assoc($checkResult);

  echo "User already exists - {$username}";
} else {

  $query = "
        INSERT INTO users (
            name,
            surname,
            email,
            date_of_birth,
            gender,
            username,
            password,
            profile_picture,
            activity_status
        )
        VALUES ($1, $2, $3, $4, $5, $6, $7, $8, $9);
    ";

  $result = pg_query_params(
    $connection,
    $query,
    [
      $name2,
      $surname2,
      $email2,
      '1990-01-01',
      'other',
      $username2,
      $hashPassword2,
      'default.jpg',
      'active'
    ]
  );

  if ($result) {
    echo "User inserted successfully {$username} ";
  } else {
    echo 'Error in inserting user';
  }
}


// ////// THEN INSERT THIS INTO SQL USING THE VARS:

// INSERT INTO users (
//     name,
//     surname,
//     email
// ) VALUES (
//     $name,
//     $surname,
//     $email
// );


// ////// FOR POSTGRES INSERTION:

/*
    INSERT INTO users (
        name,
        surname,
        date_of_birth,
        gender,
        username,
        email,
        password,
        profile_picture,
        activity_status
    ) 
    VALUES (
        'Test',
        'User',
        '1990-01-01',
        'other',
        'testuser',
        'test@example.com',
        'testpassword123',
        'default.jpg',
        'active'
    );
*/