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
// Event Handler
if (isset($_POST["cancel"])) {
  $booking_id = $_POST["booking_id"];
  $reason = $_POST["reason"];
  $book = getBookById($booking_id);
  if (!$reason)
    $swalError = "Please fill in the reason!";
  elseif ($book == null ) {
    $swalError = "Not found this booking in yours books!";
  } else {
    $sql = "INSERT INTO Cancellation (bookID, detail) VALUES ($booking_id, '$reason')";
    $result = $conn->query($sql);
    if (!$result) {
      $swalError = $result->error . "";
    } else 
      $swalSuccess = "Cancelled your booking!";
  }
}

?>
<div class="my-container overflow-auto">
  <h2 class="text-center bold mb-4">Booking Status</h2>
  <?php
  $sql = "SELECT * FROM Booking WHERE u_username=\"$username\"
    AND bookID NOT IN (SELECT bookID FROM Cancellation)
    AND bookedDate >= CURDATE()
    ORDER BY startTime DESC";
  $result = $conn->query($sql);
  while ($book = $result->fetch_assoc()) {
    $room = getRoomById($book["roomID"]);
  ?>
    <hr>
    <div class="f-20 bold text-center overflow-auto">
      <div class="booking-status">
        <img class="img mb-3" src="imgs/rooms/<?php echo $room["image_name"] ?>" alt="">
        <div class="mb-1">
          You have booked <span class="underline">Room <?php echo $room["roomName"]; ?></span>
        </div>
        <div class="mb-1">
          Time: <span class="text-danger"><?=$book["startTime"]?> to <?=$book["endTime"]?></span>
        </div>
        <div>
          Date: <span class="text-danger"><?php echo getDateName($book["bookedDate"]) ?></span>
        </div>
        <div>
          <form method="post">
            <textarea name="reason" class="form-control mb-2" placeholder="Reason for cancellation" required></textarea>
            <div class="right">
            <input type="submit" name="cancel" class="btn btn-danger f-20 bold" value="Cancel">
            <input type="hidden" name="booking_id" value="<?php echo $book["bookID"]; ?>">
          </div>
          </form>
        </div>
      </div>

    </div>
  <?php
  }
  if ($result->num_rows != 0) {
    echo "<hr>";
  } else {
  ?>
    <div class="text-center f-20 bold">
      No reservations
    </div>
  <?php
  }
  ?>
</div>

<?php
include_once "includes/footer.php";
?>