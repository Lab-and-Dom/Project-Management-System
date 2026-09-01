<?php

$connection = pg_connect(
  "host=" . getenv('DB_HOST') .
    " dbname=" . getenv('DB_NAME') .
    " user=" . getenv('DB_USER') .
    " password=" . getenv('DB_PASSWORD')
);

if (!$connection) {
  die('Database connection failed');
}

// if ($connection) { // check database connection
//   echo 'DATABASE CONNECTED SUCCESFULLY <br>';
// } else {
//   echo 'DATABASE CONNECTION FAILED <br>';
// }