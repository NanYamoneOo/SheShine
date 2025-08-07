<?php
session_start();
include('db_connection.php');

if (isset($_GET['booking_id'])) {
    $booking_id = $_GET['booking_id'];
    $user_id = $_SESSION['user_id']; // Assuming the user ID is stored in the session after login

    // Check if the booking exists, is confirmed, and belongs to the current user
    $query = "SELECT * FROM bookings WHERE booking_id = '$booking_id' AND user_id = '$user_id' AND status = 'confirmed'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $booking = mysqli_fetch_assoc($result);
        $service_id = $booking['service_id'];
        $date = $booking['date'];
        $time = $booking['time'];

        // Fetch service details to calculate the invoice amount
        $service_query = "SELECT * FROM services WHERE service_id = '$service_id'";
        $service_result = mysqli_query($conn, $service_query);
        $service = mysqli_fetch_assoc($service_result);
        $amount = $service['price'];

        // Insert invoice into the invoices table
        $invoice_query = "INSERT INTO invoices (user_id, booking_id, amount, date) VALUES ('$user_id', '$booking_id', '$amount', CURDATE())";
        $invoice_result = mysqli_query($conn, $invoice_query);

        if ($invoice_result) {
            echo "Invoice generated successfully!<br>";
            echo "Booking ID: " . $booking_id . "<br>";
            echo "Service: " . $service['service_name'] . "<br>";
            echo "Amount: $" . $amount . "<br>";
            echo "Date: " . date("Y-m-d") . "<br>";
        } else {
            echo "Error generating invoice: " . mysqli_error($conn);
        }
    } else {
        echo "Booking is not confirmed or not found.";
    }
} else {
    echo "No booking ID provided.";
}
?>
