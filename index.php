<?php
include_once "includes/user-init.php";
include_once "includes/header.php";
?>
<?php
if (isset($userId)) {
  header("Location: home.php");
}
?>


<?php
// Event Handler
if (isset($_POST["submit"])) {
  $username = $_POST["username"];
  $password = $_POST["password"];
  if (empty($username) || empty($password)) {
    $swalError = "Please fill in all the required information!";
  } else {
      

    $sql =  "SELECT * FROM User WHERE username='$username' AND pass= AES_ENCRYPT('$password', 'pass')";
    $result = $conn->query($sql);
    if ($result->num_rows == 0) {
      $sql =  "SELECT * FROM Admin WHERE username='$username' AND pass=AES_ENCRYPT('$password', 'pass')";
      $result = $conn->query($sql);
      if ($result->num_rows == 0) {
        $swalError = "Invalid username or password!";
      } else {
        $row = $result->fetch_assoc();
        $_SESSION["admin_username"] = $row["username"];
        header("Location: admin/index.php");
      }
    } else {
      $row = $result->fetch_assoc();
      $_SESSION["username"] = $row["username"];
      header("Location: home.php");
    }
  }
}

?>
<div class="my-container overflow-auto">
  <h2 class="text-center bold">Login page</h2>
  <form method="post">
    <div class="row mb-3">
      <div class="col-12">
        <label class="form-label bold underline">Username</label>
        <input type="text" class="form-control" name="username">
      </div>
      <div class="col-12">
        <label class="form-label bold">Password</label>
        <input type="password" class="form-control" name="password">
      </div>
    </div>
    <div class="right">
      <a href="register.php" class="btn btn-dark">Register</a>
      <button type="submit" name="submit" class="btn btn-dark">Login</button>
    </div>
  </form>
</div>

<?php
include_once "includes/footer.php";
?>