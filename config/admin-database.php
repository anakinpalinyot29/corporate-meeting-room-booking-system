<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'roomAdmin');
define('DB_PASS', 'admin');
define('DB_NAME', 'meetroom');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: (" . mysqli_connect_error() . ") ";
  exit();
}
