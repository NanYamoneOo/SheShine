<?php
include("db_connection.php"); // Include your database connection

// Check if the 'action' and 'booking_id' are set
if (isset($_GET['action']) && isset($_GET['booking_id'])) {
    $action = $_GET['action'];
    $booking_id = $_GET['booking_id'];

    if ($action == 'confirm') {
        $status = 'confirmed'; // Set status to confirm (for accepted)
        // Redirect to the accepted appointments page
        $redirect_page = 'acceptedAppt.php';
    } elseif ($action == 'cancel') {
        $status = 'canceled'; // Set status to canceled (for rejected)
        // Redirect to the rejected appointments page
        $redirect_page = 'rejectedAppt.php';
    } else {
        $status = null; // If action is not confirm or cancel, do nothing
    }

    if ($status) {
        // Update the status in the database
        $query = "UPDATE bookings SET status = ? WHERE booking_id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "si", $status, $booking_id);

        if (mysqli_stmt_execute($stmt)) {
            // Redirect to the correct page based on action
            header("Location: $redirect_page");
            exit();
        } else {
            echo "Error updating the booking status.";
        }
    }
}

// Query to fetch only pending appointments
$query = "SELECT b.booking_id, u.name AS customer_name, u.phone_number, u.email, 
                 s.service_name, st.name AS stylist_name, b.date, b.time, b.status 
          FROM bookings b
          JOIN users u ON b.user_id = u.user_id
          JOIN services s ON b.service_id = s.service_id
          JOIN stylists st ON b.stylist_id = st.stylist_id
          WHERE b.status = 'pending'
          ORDER BY b.date DESC";

$result = mysqli_query($conn, $query);

if (!$result) {
    die('Query Failed: ' . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Appointments</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; }
        .sidebar { width: 250px; background-color: #2c3e50; color: white; padding: 20px; }
        .content { flex: 1; padding: 20px; margin-left: 260px; }
        table { width: 90%; margin-left: auto; margin-right: auto; border-collapse: collapse; text-align: left; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 10px; }
        th { background-color: #3498db; color: white; }
        td a { color: red; }
        td a:hover { color: darkred; }
        .btn { background-color: #3498db; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; }
        .btn:hover { background-color: #2980b9; }
    </style>
</head>
<body>

<?php include('adminNavbar.php'); ?>

<div class="content">
    <h2>New Appointments (Pending)</h2>
    <table>
        <tr>
            <th>Booking ID</th>
            <th>Customer Name</th>
            <th>Phone Number</th>
            <th>Email</th>
            <th>Service</th>
            <th>Stylist</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $row['booking_id']; ?></td>
                <td><?php echo $row['customer_name']; ?></td>
                <td><?php echo $row['phone_number']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['service_name']; ?></td>
                <td><?php echo $row['stylist_name']; ?></td>
                <td><?php echo $row['date']; ?></td>
                <td><?php echo $row['time']; ?></td>
                <td><?php echo ucfirst($row['status']); ?></td>
                <td>
                    <!-- Updated Action Buttons with 'confirm' and 'cancel' actions -->
                    <a href="newAppt.php?action=confirm&booking_id=<?php echo $row['booking_id']; ?>" class="btn">Confirm</a>
                    <a href="newAppt.php?action=cancel&booking_id=<?php echo $row['booking_id']; ?>" class="btn">Cancel</a>
                </td>
            </tr>
            <?php
        }
        ?>
    </table>
</div>

</body>
</html>
