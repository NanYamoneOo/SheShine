<?php
// Include database connection
include('db_connection.php');

// Get the service ID from the URL
$service_id = $_GET['id'];

// Delete the service from the database
$delete_query = "DELETE FROM services WHERE service_id = '$service_id'";

if (mysqli_query($conn, $delete_query)) {
    echo "<p>Service deleted successfully!</p>";
    // Redirect to the service list page after deletion
    header("Location: servicesList.php"); // Adjust the redirect to your services listing page
    exit;
} else {
    echo "<p>Error: " . mysqli_error($conn) . "</p>";
}
?>
