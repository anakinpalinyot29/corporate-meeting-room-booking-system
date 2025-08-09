<?php
function getSchedule($roomID, $day)
{
    global $conn;
    $sql = "SELECT openTime, closeTime FROM Schedule WHERE roomID = $roomID AND day = $day";
    $result = $conn->query($sql);
    $schedule = $result->fetch_assoc();
    return $schedule;
}