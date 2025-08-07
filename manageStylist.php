<?php
// Include database connection
include('db_connection.php');

// Fetch all stylists
$query = "SELECT * FROM stylists";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stylist List</title>
    <link rel="stylesheet" href="styles.css">

    <style>
        .add-btn {
        background-color: #FF6F61; /* A soft, warm color */
        color: white;              /* Text color */
        font-size: 16px;           /* Font size */
        font-weight: bold;         /* Bold text */
        padding: 10px 20px;        /* Padding inside the button */
        border-radius: 30px;       /* Rounded corners */
        border: none;              /* Remove border */
        text-align: center;        /* Center the text */
        text-decoration: none;     /* Remove underline */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Soft shadow for depth */
        transition: all 0.3s ease; /* Smooth transition for hover effect */
        display: inline-block;     /* Make the button inline */
    }

    .add-btn:hover {
        background-color: #FF4A39; /* Darker shade on hover */
        transform: scale(1.05);     /* Slightly enlarge on hover */
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3); /* Enhanced shadow on hover */
    }

    .add-btn:active {
        background-color: #D24D41; /* Even darker shade when clicked */
        transform: scale(1);        /* Return to normal size */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Reset shadow */
    }

    </style>

</head>
<body>
    <?php include('adminNavbar.php'); ?>

    <div class="main-content">
        <h2>Stylist List</h2>
        <table>
            <thead>
                <tr>
                    <th>Stylist ID</th>
                    <th>Name</th>
                    <th>Specialization</th>
                    <th>Profile Picture</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['stylist_id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['specialization']; ?></td>
                        <td><img src="<?php echo $row['profile_picture']; ?>" alt="Profile Picture" width="50"></td>
                        <td>
                            <!-- <a href="viewStylist.php?id=<?php echo $row['stylist_id']; ?>">View</a> -->
                            <a href="editStylist.php?id=<?php echo $row['stylist_id']; ?>">Edit</a>
                            <a href="deleteStylist.php?id=<?php echo $row['stylist_id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this stylist?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <br>
        <a href="addStylist.php" class="add-btn">Add New Stylist</a>

    </div>
</body>
</html>
