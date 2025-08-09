<?php

function numDayToStr($numericDay) {
    switch ($numericDay) {
        case 0:
            return "Sun";
            break;
        case 1:
            return "Mon";
            break;
        case 2:
            return "Tue";
            break;
        case 3:
            return "Wed";
            break;
        case 4:
            return "Thu";
            break;
        case 5:
            return "Fri";
            break;
        case 6:
            return "Sat";
            break;
        default:
            return "Invalid Day";
    }
}

function dbDayToNum($dbDay) {
    $numDay = (int)$dbDay;
    $numDay = decbin($numDay);
    $numDay = strlen($numDay . "") % 7;
    return $numDay;
}

function setSchedule(&$schedule, $roomID, $today, &$mysqli)
{
    $q = "SELECT Open_time as open, Close_time as close FROM Schedule WHERE RoomID = " . $roomID
     . " AND Day = " . $today;
    $res= $mysqli->query($q);
    if (!$res)
    {
        echo "Query failed: " . $mysqli->error;
        exit();
    }
    if ($res->num_rows > 0)
    {
    $period = $res->fetch_assoc();
    $openTime   =   $period['open'];
    $closeTime  =   $period['close'];
    $openTime   =   (int)substr($openTime, 0, 2) * 100 +
                    (int)substr($openTime, -2);
    $closeTime   =   (int)substr($closeTime, 0, 2) * 100 +
                    (int)substr($closeTime, -2);
    $schedule[$roomID] = array($openTime, $closeTime);
    }
    
}

function intTime2str($time)
{
    $hh = (string)($time / 100);
    $mm = (string)($time % 100);
    $hh = strlen($hh) == 2 ? $hh: '0' . $hh;
    $mm = strlen($mm) == 2 ? $mm: '0' . $mm;
    return $hh . ':' . $mm;
}
function strTime2int($time)
{
    $hh = (int)substr($time, 0, 2);
    $mm = (int)substr($time, -2);
    return $hh * 100 + $mm;
}

function isAlailable($bookingTimes, $time)
{
    foreach ($bookingTimes as $bookingTime)
    {
        if ($time >= $bookingTime[0] && $time < $bookingTime[1])
            return false;
    }
    return true;
}

function generateTimeRow($user, $roomID, $today, $period, &$mysqli) 
{
    $q = "SELECT startTime, endTime FROM Booking WHERE roomID = " . $roomID . " AND (WEEKDAY(bookedDate) + 1)%7 = " . $today ." AND bookID NOT IN (SELECT bookID FROM Cancellation)";  
    $res = $mysqli->query($q);
    $bookingTimes = array();
    if (!$res)
    {
        echo "Query failed: " . $mysqli->error;
        exit();
    }

    if ($res->num_rows >= 0)
    {
        while ($row = $res->fetch_assoc())
        {
            $startTime = $row['startTime'];
            $endTime = $row['endTime'];
            $startTime = strTime2int($startTime);
            $endTime = strTime2int($endTime);
            $bookingTimes[] = array($startTime, $endTime);
        }
        while ($period[0] <= $period[1])
        {
            $time = intTime2str($period[0]);
            $end = intTime2str($period[0] + 100);
            if (isAlailable($bookingTimes, $period[0]))
            {
                echo "<td class = 'available clickable' onclick=\"confirmAction('$user' , $roomID , '$time', '$end')\">";
                echo '<b>Available</b>';
                echo '</td>';
        
            }
            else
            {
                echo '<td class = unavailable>';
                echo 'Booked';
                echo '</td>';
            }
            $period[0] += 100;
        }
    }
    else
    {
        echo "hello";
    }
}
