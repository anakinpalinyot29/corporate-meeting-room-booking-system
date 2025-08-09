<?php
$parent_folder = "../";
include_once "../includes/admin-init.php";
include_once "../includes/header.php";
require_once "../utils/timeTableUtils.php";

if (!isset($admin)) {
    header("Location: ../index.php");
    exit(); // Stop further execution
}

// Fetch room names for the select box
$sql = "SELECT roomID, roomName FROM Room";
$result = $conn->query($sql);
$rooms = $result->fetch_all(MYSQLI_ASSOC);
$days = array(
    'Mon' => 1,
    'Tue' => 2,
    'Wed' => 4,
    'Thu' => 8,
    'Fri' => 16,
    'Sat' => 32,
    'Sun' => 64
);

// Event Handler
if (isset($_POST["submit"])) {
    $roomID = $_POST["room"];

    // Initialize an associative array to store day values

    foreach ($days as $dayName => $dayValue) {
        $openKey = $dayValue . "Open";
        $closeKey = $dayValue . "Close";
        $openTime = $_POST[$openKey];
        $closeTime = $_POST[$closeKey];

        // Update the Schedule table for each day
        if (!(empty($openTime) || empty($closeTime))) {
            $sql = "SELECT * FROM Schedule WHERE roomID = $roomID AND day = $dayValue";
            $result = $conn->query($sql);
            if (mysqli_num_rows($result) > 0) {
                $sql = "UPDATE Schedule 
                    SET open_time = '$openTime', close_time = '$closeTime' 
                    WHERE roomID = $roomID AND day = $dayValue";
                $result = $conn->query($sql);
                if (!$result) {
                    $swalError = "Failed to update schedule.";
                    break; // Exit the loop on the first failure
                }
            } else {
                $sql = "INSERT INTO Schedule (roomID, day, open_time, close_time)
                    VALUES ($roomID, $dayValue, '$openTime', '$closeTime')";
                $conn->query($sql);
            }
        } else {
            $sql = "SELECT * FROM Schedule WHERE roomID = $roomID AND day = $dayValue";
            $result = $conn->query($sql);
            if (mysqli_num_rows($result) > 0) {
                $sql = "DELETE FROM Schedule WHERE roomID = $roomID AND day = $dayValue";
                $result = $conn->query($sql);
            }
        }
    }

    if ($result) {
        $swalSuccess = "Schedule updated successfully.";
    }
}
?>

<div class="my-container overflow-auto">
    <h2 class="text-center bold mb-4">Change Room Schedule</h2>
    <form method="post">
        <div class="row mb-3">
            <label class="col-3 col-form-label"><b>Room: </b></label>
            <div class="col-9">
                <select id="selectRoom" name="room" class="form-control" onchange="reload()" required>
                    <option disabled selected value> -- select an option -- </option>
                    <?php foreach ($rooms as $room) : ?>
                        <?php if (!isset($_GET['roomID'])) : ?>
                            <option value="<?= $room['roomID'] ?>"><?= $room['roomName'] ?></option>
                        <?php else : ?>
                            <?php if ($room['roomID'] == $_GET['roomID']) : ?>
                                <option value="<?= $room['roomID'] ?>" selected><?= $room['roomName'] ?></option>
                            <?php else : ?>
                                <option value="<?= $room['roomID'] ?>"><?= $room['roomName'] ?></option>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <?php if (!isset($_GET['roomID'])) : ?>
            <?php foreach ($days as $dayName => $dayValue) : ?>
                <div class="row mb-3">
                    <label class="col-3 col-form-label"><b><?= $dayName ?>: </b></label>
                    <div class="col-3">
                        <input type="text" class="form-control" name="<?= $dayValue ?>Open" placeholder="Open Time">
                    </div>
                    <div class="col-3">
                        <input type="text" class="form-control" name="<?= $dayValue ?>Close" placeholder="Close Time">
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <?php
            $roomID = $_GET['roomID'];
            $sql = "SELECT * FROM Schedule WHERE roomID = $roomID";
            $result = $conn->query($sql);
            $schedules = $result->fetch_all(MYSQLI_ASSOC);
            $i = 0;
            foreach ($days as $dayName => $dayValue) :
            ?>
                <?php
                $valOpen = "";
                $valClose = "";
                if ($i < count($schedules)) {
                    if ($schedules[$i]['day'] == $dayValue) {
                        $valOpen = $schedules[$i]['open_time'];
                        $valClose = $schedules[$i]['close_time'];
                        $i++;
                    }
                }

                ?>
                <div class="row mb-3">
                    <label class="col-3 col-form-label"><b><?= $dayName ?>: </b></label>
                    <div class="col-3">

                        <input type="text" class="form-control" name="<?= $dayValue  ?>Open" value="<?= $valOpen ?>">
                    </div>
                    <div class="col-3">
                        <input type="text" class="form-control" name="<?= $dayValue ?>Close" value="<?= $valClose ?>">
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="row mb-3">
            <div class="col-12">
                <div class="col-12">
                    <button type="submit" name="submit" class="btn btn-success">Update Schedule</button>
                </div>
            </div>
    </form>
</div>
<script>
    function reload() {

        var room = document.getElementById("selectRoom").value;
        window.location.href = "manage-room.php?roomID=" + room;
    }
</script>


<?php
include_once "../includes/footer.php";
?>