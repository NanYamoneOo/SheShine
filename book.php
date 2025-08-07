<?php
session_start(); // Start the session to access session variables
$mysqli = new mysqli('localhost', 'root', '', 'she_shine_salon');

// Check if the user is logged in
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];  // Get logged-in user ID from session
} else {
    // Handle case when the user is not logged in
    echo "Please log in to book an appointment.";
    exit();
}

$date = null;
if (isset($_GET['date'])) {
    $date = $_GET['date'];
    $stmt = $mysqli->prepare('SELECT * FROM bookings WHERE date = ?');
    $stmt->bind_param('s', $date);
    $bookings = array();
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $bookings[] = $row['time'];
            }
            $stmt->close();
        }
    }
} else {
    // Setting default date to today if not provided
    $date = date('Y-m-d');
}

// Initialize message variable
$msg = "";

if (isset($_POST['submit'])) {
    $service_id = $_POST['service_id'];
    $stylist_id = $_POST['stylist_id'] ?: NULL;  // If 'Any Stylist' is selected, set to NULL
    $time = $_POST['time']; // Starting time
    $date = $_POST['date']; // Booking date

    // Convert the time to a DateTime object for easy comparison
    $selected_time = DateTime::createFromFormat('H:i', $time);
    $start_time = DateTime::createFromFormat('H:i', '09:00'); // Salon open time
    $end_time = DateTime::createFromFormat('H:i', '19:00'); // Salon close time

    // Check if the selected time is within the salon's operating hours
    if ($selected_time < $start_time || $selected_time > $end_time) {
        $msg = "<div class='alert alert-danger'>Please select a time between 9:00 AM and 7:00 PM.</div>";
    } else {
        // Check for overlapping bookings
        $stmt = $mysqli->prepare('SELECT * FROM bookings WHERE date = ? AND time = ? AND (stylist_id IS NULL OR stylist_id = ?)');
        $stmt->bind_param('sss', $date, $time, $stylist_id);

        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $msg = "<div class='alert alert-danger'>Time slot already booked!</div>";
            } else {
                // Insert booking details into the database
                $stmt = $mysqli->prepare('INSERT INTO bookings (user_id, service_id, stylist_id, date, time) VALUES (?, ?, ?, ?, ?)');
                $stmt->bind_param('iiiss', $user_id, $service_id, $stylist_id, $date, $time);
                $stmt->execute();
                $msg = "<div class='alert alert-success'>Booking Successful!</div>";
            }
        }
    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salon Booking System</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<?php include 'userNav.php'; ?><br>

    <div class="container header-spacing">
        <h1 class="text-center">Book Appointment for: <?php echo date('d/m/Y', strtotime($date)); ?></h1>
        <hr>
        <div class="row justify-content-center">
            <div class="col-md-12">
                <?php if (isset($msg)) echo $msg; ?>
            </div>
            <div class="col-md-6">
                <form action="" method="post">
                    <!-- Pass the selected date as a hidden input -->
                    <input type="hidden" name="date" value="<?php echo $date; ?>">

                    <!-- Dynamically fetch user_id from session -->
                    <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">

                    <div class="form-group">
                        <label for="time">Select Time</label>
                        <input required type="time" name="time" class="form-control" min="09:00" max="19:00">
                    </div>

                    <div class="form-group">
                        <label for="service">Select Service</label>
                        <select required name="service_id" class="form-control">
                            <?php
                            // Fetch services from the database
                            $services = $mysqli->query("SELECT * FROM services");
                            while ($service = $services->fetch_assoc()) {
                                echo "<option value='{$service['service_id']}'>{$service['service_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="stylist">Select Stylist</label>
                        <select required name="stylist_id" class="form-control">
                            <option value="">Any Stylist</option> <!-- Add this option for 'Any Stylist' -->
                            <?php
                            // Fetch stylists from the database
                            $stylists = $mysqli->query("SELECT * FROM stylists");
                            while ($stylist = $stylists->fetch_assoc()) {
                                echo "<option value='{$stylist['stylist_id']}'>{$stylist['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group text-end">
                        <button class="btn btn-primary" type="submit" name="submit">Book Appointment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
