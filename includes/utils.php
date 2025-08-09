<?php

function toDateText($timestamp) {
  return date('d/m/Y', $timestamp);
}

function toDateToday() {
  return toDateText(time());
}

function getTimeName($row) {
  return $row["open_time"] . " - " . $row["close_time"];
}

function toTimeText($timestamp) {
  return date('H:i:s', $timestamp);
}

function toTimeToday() {
  return toTimeText(time());
}

function toDateInput($timestamp) {
  return date('Y-m-d', $timestamp);
}

function getBookingStatus($room_id, $time_id, $date) {
  global $conn;
  $sql = "SELECT * FROM schedule WHERE room_id=$room_id AND time_id=$time_id LIMIT 1";
  $result = $conn->query($sql);
  if ($result->num_rows == 0) {
    return "Not Available";
  } else {
    $sql = "SELECT * FROM books WHERE room_id=$room_id AND time_id=$time_id AND book_date='$date' LIMIT 1";
    $result = $conn->query($sql);
    if ($result->num_rows == 0) {
      return "Available";
    } else {
      return "Booked";
    }
  }
}

function getUserBooking($room_id, $time_id, $date) {
  global $conn;
  $sql = "SELECT * FROM schedule WHERE room_id=$room_id AND time_id=$time_id LIMIT 1";
  $result = $conn->query($sql);
  if ($result->num_rows == 0) {
    return null;
  } else {
    $sql = "SELECT * FROM books WHERE room_id=$room_id AND time_id=$time_id AND book_date='$date' LIMIT 1";
    $result = $conn->query($sql);
    if ($result->num_rows == 0) {
      return null;
    } else {
      $book = $result->fetch_assoc();
      $userBookingId = $book["user_id"];
      return getUserById($userBookingId);
    }
  }
}

function getUserById($user_id) {
  global $conn;
  $sql = "SELECT * FROM users WHERE id=$user_id LIMIT 1";
  $result = $conn->query($sql);
  if ($result->num_rows == 0) {
    return null;
  }
  return $result->fetch_assoc();
}

function getTime($time_id) {
  global $conn;
  $sql = "SELECT * FROM times WHERE id=$time_id LIMIT 1";
  $result = $conn->query($sql);
  if ($result->num_rows == 0) {
    return null;
  }
  return $result->fetch_assoc();
}

function redirectPath($errorMsg = "", $path = "./") {
  if ($errorMsg != "") {
?>
    <script>
      Swal.fire({
        title: "ขออภัย!",
        text: "<?php echo $errorMsg ?>",
        icon: "error"
      }).then((result) => {
        window.location.href = "<?php echo $path; ?>";
      });
    </script>
  <?php
  } else {
  ?>
    <script>
      window.location.href = "<?php echo $path; ?>";
    </script>
<?php
  }
  include_once "includes/footer.php";
  die();
  exit();
}


function displayRoomDescription($room) {
  $desc = $room["description"];
  if (strpos($desc, "\n") !== FALSE) {
    $lines = explode("\n", $desc);
    $isFirstLine = true;
    echo "<div class='row'>";
    foreach ($lines as $line) {
      if ($isFirstLine) {
        $isFirstLine = false;
        echo "<div class='col-6'>$line</div>";
        echo "<div class='col-6'><ul>";
      } else {
        echo "<li>$line</li>";
      }
    }
    echo "</ul></div>";
    echo "</div>";
  } else {
    echo $desc;
  }
}

function getDateName($dateString) {
  $dateTime = new DateTime($dateString);
  $monthName = $dateTime->format('F');
  $day = $dateTime->format('d');
  $formattedDate = $monthName . " " . $day;
  return $formattedDate;
}

function getRoomById($room_id) {
  global $conn;
  $sql_room = "SELECT * FROM Room WHERE roomID=$room_id LIMIT 1";
  $result_room = $conn->query($sql_room);
  if ($result_room->num_rows == 0) {
    return null;
  }
  $room = $result_room->fetch_assoc();
  return $room;
}

function getBookById($booking_id) {
  global $conn;
  $sql = "SELECT * FROM Booking WHERE bookID=$booking_id AND bookID NOT IN (SELECT bookID FROM Cancellation) LIMIT 1";
  $result = $conn->query($sql);
  if ($result->num_rows == 0) {
    return null;
  }
  return $result->fetch_assoc();
}
