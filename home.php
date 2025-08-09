<?php
include_once "includes/user-init.php";
include_once "includes/header.php";
?>

<?php
if (!isset($username)) {
  header("Location: ./");
}
?>
<?php
if (isset($_POST["logout"])) {
  unset($_SESSION["username"]);
  unset($_SESSION["admin_username"]);
  $swalSuccess = "You've been logout already!";
}
?>

<div class="my-container overflow-auto">
  <h2 class="text-center bold">Reserve your meeting rooms</h2>

  <div class="select-menu-wrapper">
    <div class="select-menu">
      <h5>Check booking status</h5>
      <a href="booking-status.php">
        <img src="imgs/check-booking-status.png" alt="">
      </a>
    </div>
    <div class="select-menu">
      <h5>Reservation</h5>
      <?php echo "<a href='timetable.php?username=$username'>"?>
        <img src="imgs/reservation.png" alt="">
      </a>
    </div>
  </div>
  <div class="text-center">
    Welcome! <span class="bold"> <?php echo $user["fname"] . " " . $user["lname"]; ?></span>
  </div>
  <div class="right mt-2">
    <form method="post">
      <input class="btn btn-dark" type="submit" name="logout" value="Logout">
    </form>
  </div>
</div>



<?php
include_once "includes/footer.php";
?>
