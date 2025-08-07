<?php
// Include database connection
include('db_connection.php');

if (isset($_GET['id'])) {
    $stylist_id = $_GET['id'];

    // Delete the stylist from the database
    $query = "DELETE FROM stylists WHERE stylist_id = $stylist_id";
    if (mysqli_query($conn, $query)) {
        echo "Stylist deleted successfully.";
        // Redirect to the stylist list page after deletion
        header("Location: manageStylist.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
