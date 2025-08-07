<?php
// Include database connection
include('db_connection.php');

// Fetch unread enquiries from the database
$query = "SELECT * FROM enquiries WHERE status = 'Pending' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unread Enquiries - Admin</title>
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

    .enquiries-table {
        width: 80%;
        margin: 30px auto;
        border-collapse: collapse;
        background-color: white;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        float: right; /* Align the table to the right */
    }

    .enquiries-table th, .enquiries-table td {
        padding: 12px;
        text-align: left;
        border: 1px solid #ddd;
    }

    .enquiries-table th {
        background-color: #ff69b4;
        color: white;
    }

    .enquiries-table tr:nth-child(even) {
        background-color: #f2f2f2;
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
    <h1>Unread Enquiries</h1>
</div>

<div class="container">
    <table class="enquiries-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Submitted At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['enquiry_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo substr(htmlspecialchars($row['message']), 0, 50) . '...'; ?></td>
                    <td><?php echo date('Y-m-d H:i', strtotime($row['created_at'])); ?></td>
                    <td>
                        <a href="readEnquiry.php?id=<?php echo $row['enquiry_id']; ?>" class="button">View</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>


</body>
</html>
