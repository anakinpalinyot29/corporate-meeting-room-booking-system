<?php
$parent_folder = "../";
include_once "../includes/admin-init.php";
include_once "../includes/header.php";
?>
<?php
if (!isset($admin)) {
  header("Location: ../index.php");
}
?>

<div class="my-container overflow-auto">
  <h2 class="text-center bold mb-4">Admin</h2>
  <div class="text-center pt-2">
    <a class="btn btn-success mr-2" href="create-room.php">Add Room</a>
    <a class="btn btn-success" href="manage-room.php">Manage schedule</a>
    <a class="btn btn-danger" href="remove-room.php">Delete Room</a>
    <a class="btn btn-danger" href="cancle-booking.php">Cancle User's booking</a>
  </div>
  <?php
  ?>
</div>



<?php
include_once "../includes/footer.php";
?>