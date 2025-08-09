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
  $room_name = $_POST["room_name"];
  $slot_size = $_POST["slot_size"];
  $description = $_POST["description"];

  $img = $_FILES["img"];
  if (empty($room_name) || empty($slot_size) || empty($img)) {
    $swalError = "Please fill in all the information!";
  } else {

    $image = $_FILES['img'];
    $imageName = $image['name'];
    $imageTmpName = $image['tmp_name'];
    $imageExt = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($imageExt, $allowedExtensions)) {
      $swalError = "Invalid image format.";
    } else {
      $newImageName = uniqid() . "." . $imageExt;
      $uploadsDir = '../imgs/rooms/';
      $destination = $uploadsDir . $newImageName;
      if (!move_uploaded_file($imageTmpName, $destination)) {
        $swalError = "Failed to upload image.";
      } else {
        $days = array("0000001", "0000010", "0000100", "0001000", "0010000", "0100000", "1000000");
        $sql = "INSERT INTO Room (roomName, capacity, description, image_name) VALUES ('$room_name', $slot_size, '$description', '$newImageName')";
        // echo $sql;
        $result = $conn->query($sql);
        $last_id = mysqli_insert_id($conn);
        foreach ($days as $day) {
          if ($_POST[$day . "Open"] && $_POST[$day . "Close"]) {
            $open = $_POST[$day . "Open"];
            $close = $_POST[$day . "Close"];
            $day = 'B' . "'$day'";
            $sql = "INSERT INTO Schedule (roomID, day, open_time, close_time) VALUES ($last_id, $day, '$open', '$close')";
            $result = $conn->query($sql);
          }
          if (!$result) {
            $swalError = "Failed to add Schedule.";
          }
        }
        $swalSuccess = "Added a room!";
      }
    }
  }
}

?>

<div class="my-container overflow-auto">
  <h2 class="text-center bold mb-4">Add Room</h2>
  <form method="post" enctype="multipart/form-data">
    <div class="row mb-3">
      <label class="col-3 col-form-label"><b>Room Title: </b></label>
      <div class="col-9">
        <input type="text" class="form-control" name="room_name">
      </div>
    </div>
    <div class="row mb-3">
      <label class="col-3 col-form-label"><b> Size: </b></label>
      <div class="col-9">
        <input type="number" class="form-control" name="slot_size">
      </div>
    </div>
    <div class="row mb-3">
      <label class="col-3 col-form-label"><b> Date: </b> </label>
      <div class="col-9">
        <input type="text" class="form-control" name="date" value="<?php echo toDateToday(); ?>" disabled>
      </div>
    </div>

    <div class="row mb-3">
      <label><b>Monday</b></label>
      <label class="col-3 col-form-label"> Open: </label>
      <div class="col-3">
        <input type="text" class="form-control" name="0000001Open" value="08:00">
      </div>
      <label class="col-3 col-form-label"> Close: </label>
      <div class="col-3">
        <input type="text" class="form-control" name="0000001Close" value="16:00">
      </div>
    </div>

    <div class="row mb-3">
      <label><b>Tuesday</b></label>
      <label class="col-3 col-form-label"> Open: </label>
      <div class="col-3">
        <input type="text" class="form-control" name="0000010Open" value="08:00">
      </div>
      <label class="col-3 col-form-label"> Close: </label>
      <div class="col-3">
        <input type="text" class="form-control" name="0000010Close" value="16:00">
      </div>
    </div>

    <div class="row mb-3">
      <label><b>Wednesday</b></label>
      <label class="col-3 col-form-label"> Open: </label>
      <div class="col-3">
        <input type="text" class="form-control" name="0000100Open" value="08:00">
      </div>
      <label class="col-3 col-form-label"> Close: </label>
      <div class="col-3">
        <input type="text" class="form-control" name="0000100Close" value="16:00">
      </div>
    </div>

    <div class="row mb-3">
      <label><b>Thursday</b></label>
      <label class="col-3 col-form-label"> Open: </label>
      <div class="col-3">
        <input type="text" class="form-control" name="0001000Open" value="08:00">
      </div>
      <label class="col-3 col-form-label"> Close: </label>
      <div class="col-3">
        <input type="text" class="form-control" name="0001000Close" value="16:00">
      </div>
    </div>

    <div class="row mb-3">
      <label><b>Friday</b></label>
      <label class="col-3 col-form-label"> Open: </label>
      <div class="col-3">
        <input type="text" class="form-control" name="0010000Open" value="08:00">
      </div>
      <label class="col-3 col-form-label"> Close: </label>
      <div class="col-3">
        <input type="text" class="form-control" name="0010000Close" value="16:00">
      </div>
    </div>

    <div class="row mb-3">
      <label><b>Saturday</b></label>
      <label class="col-3 col-form-label"> Open: </label>
      <div class="col-3">
        <input type="text" class="form-control" name="0100000Open">
      </div>
      <label class="col-3 col-form-label"> Close: </label>
      <div class="col-3">
        <input type="text" class="form-control" name="0100000Close">
      </div>
    </div>

    <div class="row mb-3">
      <label><b>Sunday</b></label>
      <label class="col-3 col-form-label"> Open: </label>
      <div class="col-3">
        <input type="text" class="form-control" name="1000000Open" >
      </div>
      <label class="col-3 col-form-label"> Close: </label>
      <div class="col-3">
        <input type="text" class="form-control" name="1000000Close">
      </div>
    </div>

    <div class="row mb-3">
      <label class="col-3 col-form-label"><b>Upload Image: </b> </label>
      <div class="col-9">
        <input id="imageInput" name="img" type="file" class="form-control">
      </div>
    </div>
    <div class="imagepreview-wrapper" class="text-center full-width">
      <div id="imagePreview"></div>
    </div>
    <div class="right">
      <a href="./" class="btn btn-light mr-2">Back</a>
      <button type="submit" name="submit" class="btn btn-success right">Add</button>
    </div>
  </form>
</div>

<script>
  const imageInput = document.getElementById('imageInput');
  const imagePreview = document.getElementById('imagePreview');

  imageInput.addEventListener('change', (event) => {
    const imageFile = event.target.files[0];
    const imageURL = URL.createObjectURL(imageFile);

    imagePreview.style.display = 'block';
    imagePreview.innerHTML = `<img src="${imageURL}">`;
  });
  $('#select-multiple').selectpicker();
</script>

<?php
include_once "../includes/footer.php";
?>