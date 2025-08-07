<?php
// Include database connection
include('db_connection.php');

// Fetch all enquiries from the database
$query = "SELECT * FROM enquiries ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

// Mark enquiry as read when the button is clicked
if (isset($_GET['mark_as_read'])) {
    $enquiry_id = $_GET['mark_as_read'];
    $updateQuery = "UPDATE enquiries SET status = 'read' WHERE enquiry_id = $enquiry_id";
    mysqli_query($conn, $updateQuery);
    header('Location: adminEnquiries.php');  // Redirect to refresh the page after action
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - View Enquiries</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f9f9f9; }
        .content { padding: 20px; }
        table { width: 85%; margin: 0 auto; border-collapse: collapse; margin-top: 20px; text-align: left; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 10px; }
        th { background-color: #ff69b4; color: white; }
        td a { color: green; }
        td a:hover { color: darkgreen; }
        .mark-read-btn { background-color: #ff69b4; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; }
        .mark-read-btn:hover { background-color: #ff4f92; }
        .tick { color: green; font-size: 20px; }

        /* Adjust column widths */
        th, td {
            padding: 10px;
        }
        th:nth-child(1), td:nth-child(1) { width: 10%; }  /* Enquiry ID */
        th:nth-child(2), td:nth-child(2) { width: 15%; }  /* Customer Name */
        th:nth-child(3), td:nth-child(3) { width: 20%; }  /* Email */
        th:nth-child(4), td:nth-child(4) { width: 20%; }  /* Message */
        th:nth-child(5), td:nth-child(5) { width: 15%; }  /* Date */
        th:nth-child(6), td:nth-child(6) { width: 15%; }  /* Action */
        th:nth-child(7), td:nth-child(7) { width: 10%; }  /* Status */
        td:nth-child(4) { word-wrap: break-word; max-width: 180px; }  /* Making the Message column a bit smaller */
        td:nth-child(6) { text-align: center; }  /* Center the action buttons */
        
        .table-container {
            margin-top: 20px;
            margin-left: calc(250px + 20px); /* Adjust based on the sidebar width and desired padding, or you can also add just 250px */
        }


        /* Adjust table position */
        .table-container {
            display: flex;
            justify-content: center;
        }
    </style>
</head>
<body>

<?php include('adminNavbar.php'); ?>

    <!-- Main Content Area -->
    <div class="content">
        <h2 style="text-align: center;">Customer Enquiries</h2>

        <div class="table-container">
            <table>
                <tr>
                    <th>Enquiry ID</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Action</th>
                    <th>Status</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['enquiry_id']; ?></td>
                        <td><?php echo $row['customer_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['message']; ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td>
                            <a href="?mark_as_read=<?php echo $row['enquiry_id']; ?>" class="mark-read-btn">Mark as Read</a>
                        </td>
                        <td>
                            <?php if ($row['status'] == 'read') { ?>
                                <span class="tick">✔</span>
                            <?php } else { ?>
                                <span>No action</span>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>

            </table>
        </div>
    </div>

</body>
</html>
