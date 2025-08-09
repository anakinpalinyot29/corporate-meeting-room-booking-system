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
<?php
// Event Handler
if (isset($_POST["submit"])) {
  if (empty($_POST["rooms"]))
    $swalError = "Please select rooms!";
  else {
    $rooms = $_POST["rooms"];
    foreach ($rooms as $room_id) {
      $sql = "SELECT image_name FROM Room WHERE RoomID=$room_id";
      $res = $conn->query($sql);
      $row = $res->fetch_array();
      unlink("../imgs/rooms/" . $row["image_name"]);
      $sql = "DELETE FROM Room WHERE RoomID=$room_id";
      $result_time = $conn->query($sql);
    }
    $removedCount = count($rooms);
    $swalSuccess = "Removed $removedCount rooms!";
  }
}

?>

<div class="my-container overflow-auto">
  <h2 class="text-center bold mb-4">Remove Room</h2>
  <form method="post" enctype="multipart/form-data">
    <div class="row mb-3">
      <label class="col-3 col-form-label">Room: </label>
      <div class="col-9">
        <select id="select-multiple" class="form-control form-select" multiple name="rooms[]">
          <?php
          $sql = "SELECT * FROM Room";
          $result = $conn->query($sql);
          while ($row = $result->fetch_assoc()) {
          ?>
            <option value="<?php echo $row['roomID']; ?>">
              <?php echo $row["roomName"]; ?>
            </option>
          <?php
          }
          ?>
        </select>
      </div>
    </div>
    <div class="right">
      <a href="./" class="btn btn-light mr-2">Back</a>
      <button type="submit" name="submit" class="btn btn-danger right">Remove</button>
    </div>
  </form>
</div>

<script>
  $('#select-multiple').selectpicker();
</script>

<?php
include_once "../includes/footer.php";
?>