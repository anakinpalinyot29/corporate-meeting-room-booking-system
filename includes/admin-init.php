<?php
ini_set('display_errors', 0);
date_default_timezone_set('Asia/Bangkok');
session_start();
$currentPath = __DIR__;
$parentPath = dirname($currentPath);
include_once $parentPath . '/config/admin-database.php';
include_once __DIR__ . '/utils.php';
if (isset($_SESSION["username"])) {
  $sql = "SELECT * FROM User WHERE username = " . '"' . $_SESSION["username"] .'"';
  $result = $conn->query($sql);
  if ($result->num_rows == 0) {
    unset($_SESSION["username"]);
  } else {
    $username = $_SESSION["username"];
    $user = $result->fetch_assoc();
  }
  $result->free();
}
if (isset($_SESSION["admin_username"])) {
  $sql = "SELECT * FROM Admin WHERE username = " . '"' . $_SESSION["admin_username"] . '"';
  $result = $conn->query($sql);
  if ($result->num_rows == 0) {
    unset($_SESSION["admin_username"]);
  } else {
    $adminUsername = $_SESSION["admin_username"];
    $admin = $result->fetch_assoc();
  }
  $result->free();
}
