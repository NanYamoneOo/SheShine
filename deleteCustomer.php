<?php
// Include database connection
include('db_connection.php');

// Start session to manage success and error messages
session_start();

// Check if the 'id' parameter is provided in the URL
if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    // Prepare and execute the query to delete the user from the database
    $query = "DELETE FROM users WHERE user_id = $user_id";
    if (mysqli_query($conn, $query)) {
        $_SESSION['success_message'] = "Customer deleted successfully.";
    } else {
        $_SESSION['error_message'] = "Error deleting customer: " . mysqli_error($conn);
    }
} else {
    $_SESSION['error_message'] = "No customer selected for deletion.";
}

// Redirect to the customer list page (or any page where you want to show the result)
header("Location: customerList.php");
exit();
?>

