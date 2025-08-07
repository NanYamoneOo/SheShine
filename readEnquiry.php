<?php
// Include database connection
include('db_connection.php');

// Check if an enquiry ID is passed via GET
if (isset($_GET['enquiry_id'])) {
    $enquiry_id = $_GET['enquiry_id'];

    // Fetch the enquiry details from the database using the provided enquiry_id
    $query = "SELECT * FROM enquiries WHERE enquiry_id = '$enquiry_id'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $enquiry = mysqli_fetch_assoc($result);
    } else {
        $enquiry = null;
    }
} else {
    $enquiry = null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enquiry Details</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: rgb(94, 74, 84);
            color: white;
            padding: 50px 0;
            text-align: center;
        }

        .header h1 {
            font-size: 36px;
            margin: 0;
        }

        .enquiry-details {
            width: 80%;
            margin: 30px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            float: right; /* Align the details to the right */
        }

        .enquiry-details h2 {
            color: #ff69b4;
        }

        .enquiry-details p {
            font-size: 18px;
            color: #333;
            margin: 10px 0;
            line-height: 1.6;
        }

        .button {
            background-color: #ff69b4;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .button:hover {
            background-color: #ff4f92;
        }
    </style>
</head>
<body>
<?php include('adminNavbar.php'); ?>

<div class="header">
    <h1>Enquiry Details</h1>
</div>

<?php if ($enquiry) { ?>
    <div class="enquiry-details">
        <h2>Enquiry from <?php echo htmlspecialchars($enquiry['customer_name']); ?></h2>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($enquiry['email']); ?></p>
        <p><strong>Message:</strong> <?php echo nl2br(htmlspecialchars($enquiry['message'])); ?></p>
        <p><strong>Status:</strong> <?php echo htmlspecialchars($enquiry['status']); ?></p>
        <p><strong>Submitted On:</strong> <?php echo htmlspecialchars($enquiry['created_at']); ?></p>

        <a href="unreadEnquiry.php" class="button">Back to All Enquiries</a>
    </div>
<?php } else { ?>
    <div class="enquiry-details">
        <p>No enquiry ID provided or invalid enquiry ID.</p>
    </div>
<?php } ?>

</body>
</html>
