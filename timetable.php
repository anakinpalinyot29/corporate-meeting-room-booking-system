<?php
require_once('config/user-database.php');
require_once('utils/timeTableUtils.php');
date_default_timezone_set('Asia/Bangkok');
if (!isset($_GET['username'])) {
    header("Location: index.php");
    exit();
}
$user = $_GET['username'];
$today = date('w');
$today = (int)$today - 1 < 0 ? 2 ** 6 : 2 ** ((int)$today - 1);
$schedule = array();
$roomNames = array();

// Query to select roomID from the rooms table
$q = "SELECT roomID as id, roomName as name FROM Room Order BY roomName";
$rooms = $conn->query($q);
if (!$rooms)
    echo "Query failed: " . $conn->error;

// Get all the schedule of the room
while ($row = $rooms->fetch_assoc()) {
    $roomNames[$row['id']] = $row['name'];
    setSchedule($schedule, $row['id'], $today, $conn);
}
if (sizeof($schedule) == 0)
    exit("No room available today");

$startTime = array_column($schedule, 0);
$startTime = min($startTime);
$endTime = array_column($schedule, 1);
$endTime = max($endTime);

?>

<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.datatables.net/v/bs5/dt-1.13.7/datatables.min.css" rel="stylesheet">
    <script src="https://cdn.datatables.net/v/bs5/dt-1.13.7/datatables.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
    <link href="timetableStyle.css?t=<?php echo time(); ?>" rel="stylesheet">
</head>

<body>
    <div class="container">
        <h2 class="mt-4 mb-4">Room Booking</h2>

        <table class="table table-bordered table-centered">
            <thead>
                <tr>
                    <th scope="col"></th>
                    <?php
                    $i = $startTime;
                    while ($i <= $endTime) {
                        echo '<th scope="col">' . intTime2str($i) . '</th>';
                        $i += 100;
                    }
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($schedule as $roomID => $period) {
                    if ($period) {
                        echo '<tr>';
                        echo '<th scope="row">' . $roomNames[$roomID] . '</th>';
                        $i = $period[0];
                        $j = $startTime;
                        while ($j < $i) {
                            echo '<td style="background-color: #808080"></td>';
                            $j = $j + 100;
                        }
                        generateTimeRow($user, $roomID, dbDayToNum($today), $period, $conn);
                        $period[1] = $period[1] + 100;
                        while ($period[1] <= $endTime) {
                            echo '<td style="background-color: #808080"></td>';
                            $period[1] = $period[1] + 100;
                        }
                        echo '</tr>';
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>

<script>

    function confirmAction(user, roomID, startTime, endTime) {
        Swal.fire({
            title: "Are you sure to book this room at " + startTime + " to " + endTime + "?",
            text: "<?php echo $swalSuccess ?>",
            showCancelButton: true,
            icon: "question"
        }).then((result) => {
            if (result.isConfirmed) {
                var formData = new FormData();
                var ok;
                formData.append('room_id', roomID);
                formData.append('username', user);
                formData.append('booked_date', "<?php echo date("Y-m-d") ?>"); // Replace with the actual date
                formData.append('start_time', startTime); // Replace with the actual start time
                formData.append('end_time', endTime); // Replace with the actual end time
                // Send POST request using fetch API
                fetch('./utils/bookingHandler.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => {
                        ok = response.ok;
                    })
                    .then(data => {
                        if (ok){
                            Swal.fire({
                                title: "Booking successful!",
                                icon: "success"
                            }).then((result) => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: "Reaching the limit of booking!",
                                icon: "error"
                            }).then((result) => {
                                location.reload();
                            });
                        }
                    })
                    .catch(error => {
                        console.log(error);
                    });
            } else if (result.isDenied) {
                location.reload();
            }
        });
    }
</script>