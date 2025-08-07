<?php
// Include database connection
include('db_connection.php');

// Check if booking_id is passed in the URL
if (isset($_GET['booking_id'])) {
    $booking_id = $_GET['booking_id'];
} else {
    echo "Booking ID not provided!";
    exit;
}

// Fetch appointment details for the given booking_id
$query = "SELECT bookings.booking_id, users.name, users.phone_number, bookings.date, bookings.time, bookings.status, 
                 GROUP_CONCAT(services.service_name) AS services, 
                 SUM(services.price) AS total_price
          FROM bookings
          JOIN users ON bookings.user_id = users.user_id
          JOIN services ON bookings.service_id = services.service_id
          WHERE bookings.booking_id = '$booking_id'
          GROUP BY bookings.booking_id";

$result = mysqli_query($conn, $query);

// Check if result is found
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    // Fetch booking details
    $name = $row['name'];
    $phone_number = $row['phone_number'];
    $services = $row['services'];
    $date = $row['date'];
    $time = $row['time'];
    $status = $row['status'];
    $total_price = number_format($row['total_price'], 2);
} else {
    echo "No booking found!";
    exit;
}

// HTML structure for the invoice
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - Booking ID: <?php echo $booking_id; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .invoice-container {
            border: 1px solid #ddd;
            padding: 20px;
            width: 80%;
            margin: 0 auto;
        }
        .invoice-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .invoice-header h1 {
            font-size: 36px;
            margin: 0;
        }
        .invoice-details {
            margin-bottom: 20px;
        }
        .invoice-details th, .invoice-details td {
            padding: 10px;
            text-align: left;
        }
        .invoice-details th {
            background-color: #f4f4f4;
        }
        .total-price {
            font-size: 18px;
            font-weight: bold;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="invoice-container">
    <div class="invoice-header">
        <h1>Invoice</h1>
        <p><strong>Booking ID:</strong> <?php echo $booking_id; ?></p>
    </div>

    <div class="invoice-details">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <th>Customer Name</th>
                <td><?php echo $name; ?></td>
            </tr>
            <tr>
                <th>Phone Number</th>
                <td><?php echo $phone_number; ?></td>
            </tr>
            <tr>
                <th>Services Booked</th>
                <td><?php echo $services; ?></td>
            </tr>
            <tr>
                <th>Appointment Date</th>
                <td><?php echo $date; ?></td>
            </tr>
            <tr>
                <th>Appointment Time</th>
                <td><?php echo $time; ?></td>
            </tr>
            <tr>
                <th>Status</th>
                <td><?php echo $status; ?></td>
            </tr>
        </table>
    </div>

    <div class="total-price">
        <p><strong>Total Price: $<?php echo $total_price; ?></strong></p>
    </div>

    <div style="text-align: center;">
        <button onclick="window.print()">Print Invoice</button>
    </div>
</div>

</body>
</html>
