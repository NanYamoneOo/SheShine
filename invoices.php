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

// Query to fetch invoice data (only confirmed appointments)
$query = "SELECT bookings.booking_id, users.name, users.phone_number, bookings.date, bookings.time, bookings.status, 
                 GROUP_CONCAT(services.service_name) AS services, 
                 SUM(services.price) AS total_price
          FROM bookings
          JOIN users ON bookings.user_id = users.user_id
          JOIN services ON bookings.service_id = services.service_id
          $whereClause
          WHERE bookings.status = 'confirmed'  -- Filter for only confirmed bookings
          GROUP BY bookings.booking_id
          ORDER BY bookings.date DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoices</title>
    <link rel="stylesheet" href="styles.css">
    
</head>
<body>

    <!-- Include Navbar -->
    <?php include('adminNavbar.php'); ?>

    <div class="main-content">
        <h2>Customer Invoices</h2>

        <!-- Search Form -->
        <form method="POST" action="invoices.php">
            <label for="search_filter">Search By:</label>
            <select name="search_filter" id="search_filter">
                <option value="customer_name">Customer Name</option>
                <option value="phone_number">Phone Number</option>
                <option value="appointment_id">Appointment ID</option>
            </select>

            <input type="text" name="search_term" placeholder="Search term..." required>
            <button type="submit" name="search">Search</button>
        </form>

        <!-- Display Invoice Table -->
        <table>
            <tr>
                <th>Appointment ID</th>
                <th>Customer Name</th>
                <th>Phone Number</th>
                <th>Service</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Price</th>
                <th>Action</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['booking_id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['phone_number']; ?></td>
                    <td><?php echo $row['services']; ?></td>
                    <td><?php echo $row['date']; ?></td>
                    <td><?php echo $row['time']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td><?php echo $row['total_price']; ?></td>
                    <td><a href="generateInvoice.php?booking_id=<?php echo $row['booking_id']; ?>">Generate Invoice</a></td>
                </tr>
            <?php } ?>
        </table>
    </div>

</body>
</html>
