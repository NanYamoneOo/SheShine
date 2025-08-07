<?php

function build_calendar($month, $year)
{
    $mysqli = new mysqli('localhost', 'root', '', 'she_shine_salon');


    $daysofWeek = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
    $firstDayOfMonth = mktime(0, 0, 0, $month, 1, $year);
    $numberDays = date('t', $firstDayOfMonth);
    $dateComponents = getdate($firstDayOfMonth);
    $monthName = $dateComponents['month'];
    $dayOfWeek = $dateComponents['wday'];
    if($dayOfWeek==0){
        $dayOfWeek = 6;
    }else{
        $dayOfWeek = $dayOfWeek-1;
    }

    $dateToday = date('Y-m-d');
    $calendar = "<center><h2 style='color:rgb(236, 152, 194);'>$monthName $year</h2>";

    $prev_month = date('m', mktime(0, 0, 0, $month - 1, 1, $year));
    $prev_year = date('Y', mktime(0, 0, 0, $month - 1, 1, $year));
    $next_month = date('m', mktime(0, 0, 0, $month + 1, 1, $year));
    $next_year = date('Y', mktime(0, 0, 0, $month + 1, 1, $year));

    $calendar .= "<a class='btn btn-primary btn-xs' style='margin-right: 10px; background-color:rgb(12, 2, 7); border-color: #ff69b4;' href='?month=" . $prev_month . "&year=" . $prev_year . "'>Prev Month</a>";
    $calendar .= "<a class='btn btn-primary btn-xs' style='margin-right: 10px; background-color:rgb(16, 5, 11); border-color: #ff69b4;' href='?month=" . date('m') . "&year=" . date('Y') . "'>Current Month</a>";
    $calendar .= "<a class='btn btn-primary btn-xs' style='background-color:rgb(2, 0, 1); border-color: #ff69b4;' href='?month=" . $next_month . "&year=" . $next_year . "'>Next Month</a></center>";

    $calendar .= "<br><table class='table table-bordered'>";
    $calendar .= "<tr>";
    foreach ($daysofWeek as $day) {
        $calendar .= "<th class='header' style='background-color:rgb(244, 164, 221); color: #333;'>$day</th>";
    }

    $calendar .= "</tr><tr>";
    $currentDay = 1;
    if ($dayOfWeek > 0) {
        for ($k = 0; $k < $dayOfWeek; $k++) {
            $calendar .= "<td class='empty'></td>";
        }
    }

    $month = str_pad($month, 2, "0", STR_PAD_LEFT);
    while ($currentDay <= $numberDays) {
        if ($dayOfWeek == 7) {
            $dayOfWeek = 0;
            $calendar .= "</tr><tr>";
        }

        $currentDayRel = str_pad($currentDay, 2, "0", STR_PAD_LEFT);
        $date = "$year-$month-$currentDayRel";
        $dayName = strtolower(date('l', strtotime($date)));
        $todayClass = ($date == $dateToday) ? 'today' : '';
        $pastClass = ($date < $dateToday) ? 'past' : '';

        $calendar .= "<td class='$todayClass $pastClass' style='background-color:rgb(243, 221, 236);'><h4 style='color: #333;'>$currentDay</h4>";
        if ($dayName=='wednesday'){
            $calendar .= "<span class='btn btn-primary btn-xs'>Holidays</span>";
        }elseif ($date < $dateToday) {
            $calendar .= "<span class='btn btn-secondary btn-xs'>N/A</span>";
        } 
        else {

            $totalbookings = checkSlots($mysqli, $date);
            if($totalbookings==15){
                // $calendar.="<td class='$today'><h4>$currentDay</h4><a href='#' class='btn btn-danger btn-xs'>Fully Booked</a>";
                $calendar .= "<a href='book.php?date=".$date."' class='btn btn-danger btn-xs''>Fully Booked</a>";
            }else{
                $calendar .= "<a href='book.php?date=".$date."' class='btn btn-success btn-xs''>Available</a>";
            }
        }
        $calendar .= "</td>";
        $currentDay++;
        $dayOfWeek++;
    }

    if ($dayOfWeek < 7) {
        $remainingDays = 7 - $dayOfWeek;
        for ($i = 0; $i < $remainingDays; $i++) {
            $calendar .= "<td class='empty'></td>";
        }
    }

    $calendar .= "</tr></table>";

    return $calendar;
}

    function checkSlots($mysqli, $date){

    $stmt = $mysqli->prepare('SELECT * FROM bookings WHERE date = ?');
    $stmt->bind_param('s', $date);
    $totalbookings = 0;
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $totalbookings++;
            }
            $stmt->close();
        }
    }
    return $totalbookings;
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <title>Document</title>
    <style>
        @media only screen and (max-width: 760px),
        (min-device-width:802px) and (max-device-width: 1020px) {
            /* Force table to not be like tables anymore */
            table,
            thead,
            tbody,
            th,
            td,
            tr {
                display: block;
            }

            .empty {
                display: none;
            }

            /* hide table headers (but not display: none; , for accessibility) */
            th {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }

            tr {
                border: 1px solid #ccc;
            }

            td {
                /* behave like a 'row' */
                border : none; 
                border-bottom: 1px solid #eee;
                position: relative;
                padding-left: 50%;
            }

            /* label the data */
            td:nth-of-type(1):before {
                content: "Sunday";
            }
            td:nth-of-type(2):before {
                content: "Monday";
            }
            td:nth-of-type(3):before {
                content: "Tuesday";
            }
            td:nth-of-type(4):before {
                content: "Wednesday";
            }
            td:nth-of-type(5):before {
                content: "Thursday";
            }
            td:nth-of-type(6):before {
                content: "Friday";
            }
            td:nth-of-type(7):before {
                content: "Saturday";
            }
        }

        /* smartphones (portrait and landscape) */
        @media only screen and (min-device-width: 320px) and (max-device-width:480px){
            body {
                padding: 0;
                margin: 0;
            }
        }

        /* Ipads and tablets (portrait and landscape) */
        @media only screen and (min-device-width: 802px) and (max-device-width:1020px){
            body {
                width: 495px;
            }
        }

        @media (min-width: 641px) {
            table {
                table-layout: fixed;
            }

            td {
                width: 33%;
                height: 100px; /* Increase height */
            }
        }

        .row {
            margin-top: 20px;
        }

        .today {
            background:rgba(243, 144, 195, 0.86) !important; /* pastel pink */
        }

        .past {
            background:rgb(250, 174, 221); /* misty rose */
        }

    </style>
</head>
<body>
<?php include 'userNav.php'; ?>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
            <?php
                    $dateComponents = getdate();
                    if (isset($_GET['month']) && isset($_GET['year'])) {
                        $month = $_GET['month'];
                        $year = $_GET['year'];
                    } else {
                        $month = $dateComponents['mon'];
                        $year = $dateComponents['year'];
                    }

                    echo build_calendar($month, $year);
                ?>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>
