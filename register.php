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
  $repassword = $_POST["repassword"];
  $fname = $_POST["fname"];
  $lname = $_POST["lname"];
  $contact = $_POST["contact"];
  if (empty($username) || empty($password) || empty($repassword) || empty($fname) || empty($contact) || empty($lname)) {
    $swalError = "Please fill in all the information!";
  } else if ($password != $repassword) {
    $swalError = "The passwords do not match!";
  } else {
    $sql =  "SELECT * FROM User WHERE username='$username'";
    $result = $conn->query($sql);
    if ($result->num_rows != 0) {
      $swalError = "Username cannot be duplicated!";
    } else {
      $sql = "INSERT INTO User (username, pass, fname, lname, contact)
      VALUES ('$username', AES_ENCRYPT('$password', 'pass'),'$fname', '$lname','$contact')";
      $result = $conn->query($sql);
      if (!$result) 
        $swalError = $result->error . "";
      else
        $swalSuccess = "Registered as a member!";
    }
  }
}

?>
<div class="my-container overflow-auto">
  <h2 class="text-center bold">Create member</h2>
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
      <div class="col-12">
        <label class="form-label bold">Confirm password</label>
        <input type="password" class="form-control" name="repassword">
      </div>
      <div class="col-12">
        <label class="form-label bold">First name</label>
        <input type="text" class="form-control" name="fname">
      </div>
      <div class="col-12">
        <label class="form-label bold">Last name</label>
        <input type="text" class="form-control" name="lname">
      </div>
      <div class="col-12">
        <label class="form-label bold">Contact</label>
        <input type="text" class="form-control" name="contact">
      </div>
    </div>
    <div class="right">
      <a href="./" class="btn btn-light mr-2">Back</a>
      <button type="submit" name="submit" class="btn btn-dark">Submit</button>
    </div>
  </form>
</div>

<?php
include_once "includes/footer.php";
?>