<?php
include("db_connection.php");

// Query to fetch confirmed (accepted) appointments
$query = "SELECT b.booking_id, u.name AS customer_name, u.phone_number, u.email, 
                 s.service_name, st.name AS stylist_name, b.date, b.time, b.status 
          FROM bookings b
          JOIN users u ON b.user_id = u.user_id
          JOIN services s ON b.service_id = s.service_id
          JOIN stylists st ON b.stylist_id = st.stylist_id
          WHERE b.status = 'confirmed'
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
    <title>Confirmed (Accepted) Appointments</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; }
        .sidebar { width: 250px; background-color: #2c3e50; color: white; padding: 20px; }
        .content { flex: 1; padding: 20px; margin-left: 260px; }
        table { width: 90%; margin-left: auto; margin-right: auto; border-collapse: collapse; text-align: left; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 10px; }
        th { background-color: #2ecc71; color: white; }
        td a { color: green; }
        td a:hover { color: darkgreen; }
    </style>
</head>
<body>

<?php include('adminNavbar.php'); ?>

<div class="content">
    <h2>Confirmed (Accepted) Appointments</h2>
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
            </tr>
            <?php
        }
        ?>
    </table>
</div>

</body>
</html>
