<?php
// Include database connection
include('db_connection.php');

// Initialize the query for filtering
$whereClause = "";

// Check if search is performed
if (isset($_POST['search'])) {
    $searchTerm = mysqli_real_escape_string($conn, $_POST['search_term']);
    $searchFilter = $_POST['search_filter'];

    if ($searchFilter == "customer_name") {
        $whereClause = "WHERE users.name LIKE '%$searchTerm%'";
    } elseif ($searchFilter == "phone_number") {
        $whereClause = "WHERE users.phone_number LIKE '%$searchTerm%'";
    } elseif ($searchFilter == "appointment_id") {
        $whereClause = "WHERE bookings.booking_id LIKE '%$searchTerm%'";
    }
}

// Query to fetch appointment data
$query = "SELECT bookings.booking_id, users.name, users.phone_number, services.service_name, bookings.date, bookings.time, bookings.status
          FROM bookings
          JOIN users ON bookings.user_id = users.user_id
          JOIN services ON bookings.service_id = services.service_id
          $whereClause
          ORDER BY bookings.date DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <!-- Include Navbar -->
    <?php include('adminNavbar.php'); ?>

    <div class="main-content">
        <h2>Appointment Reports</h2>

        <!-- Search Form -->
        <form method="POST" action="reports.php">
            <label for="search_filter">Search By:</label>
            <select name="search_filter" id="search_filter">
                <option value="customer_name">Customer Name</option>
                <option value="phone_number">Phone Number</option>
                <option value="appointment_id">Appointment ID</option>
            </select>

            <input type="text" name="search_term" placeholder="Search term..." required>
            <button type="submit" name="search">Search</button>
        </form>

        <!-- Display Report Table -->
        <table>
            <tr>
                <th>Appointment ID</th>
                <th>Customer Name</th>
                <th>Phone Number</th>
                <th>Service</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['booking_id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['phone_number']; ?></td>
                    <td><?php echo $row['service_name']; ?></td>
                    <td><?php echo $row['date']; ?></td>
                    <td><?php echo $row['time']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>

</body>
</html>
