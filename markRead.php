<?php
// Include database connection
include('db_connection.php');

// Check if ID is passed in the URL
if (isset($_GET['id'])) {
    $enquiry_id = $_GET['id'];

    // Update the enquiry status to "read"
    $query = "UPDATE enquiries SET status = 'read' WHERE enquiry_id = $enquiry_id";
    if (mysqli_query($conn, $query)) {
        header("Location: unreadEnquiry.php"); // Redirect back to the unread enquiries page
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
