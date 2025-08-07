<?php
// Include database connection
include('db_connection.php');

// Check if the ID is provided
if (isset($_GET['id'])) {
    $booking_id = $_GET['id'];

    // Fetch appointment details
    $query = "SELECT * FROM bookings WHERE booking_id = '$booking_id'";
    $result = mysqli_query($conn, $query);
    $booking = mysqli_fetch_assoc($result);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Appointment</title>
</head>
<body>

    <h2>Appointment Details</h2>

    <?php if ($booking) { ?>
        <p>Booking ID: <?php echo $booking['booking_id']; ?></p>
        <p>User ID: <?php echo $booking['user_id']; ?></p>
        <p>Service: <?php echo getServiceName($booking['service_id'], $conn); ?></p>
        <p>Stylist: <?php echo getStylistName($booking['stylist_id'], $conn); ?></p>
        <p>Date: <?php echo $booking['date']; ?></p>
        <p>Time: <?php echo $booking['time']; ?></p>
        <p>Status: <?php echo ucfirst($booking['status']); ?></p>
    <?php } else {
        echo "<p>Appointment not found.</p>";
    } ?>

</body>
</html>
