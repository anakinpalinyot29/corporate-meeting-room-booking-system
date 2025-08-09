<?php
    date_default_timezone_set('Asia/Bangkok');
    require_once('../config/user-database.php');
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $roomID = $_POST['room_id'];
        $username = $_POST['username'];
        $bookedDate = $_POST['booked_date'];
        $startTime = $_POST['start_time'];
        $endTime = $_POST['end_time'];

        $insertQuery = "INSERT INTO Booking (roomID, u_username, bookedDate, startTime, endTime) VALUES ('$roomID', '$username', '$bookedDate', '$startTime', '$endTime')";

        if ($res = $conn->query($insertQuery)) {
            echo "Booking successful!";
        } else {
            echo "mysql error: " . $conn->error;
        }
    }
?>
