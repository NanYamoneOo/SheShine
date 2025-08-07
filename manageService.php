<?php
// Include database connection
include('db_connection.php');

// Fetch all services from the database
$query = "SELECT * FROM services";
$result = mysqli_query($conn, $query);

if (isset($_GET['delete'])) {
    // Delete service
    $service_id = $_GET['delete'];
    $deleteQuery = "DELETE FROM services WHERE service_id = $service_id";
    mysqli_query($conn, $deleteQuery);
    header('Location: manageService.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services</title>
    <link rel="stylesheet" href="styles.css">

    <style>

        /* Table styles for the Manage Service page */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table th, table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ccc;
}

table th {
    background-color: #ff66b2;
    color: white;
}

table tr:hover {
    background-color: #f9f9f9;
}

table td img {
    max-width: 100px;
    height: auto;
}

table td a {
    color: #ff66b2;
    text-decoration: none;
}

table td a:hover {
    text-decoration: underline;
}

    </style>
</head>
<body>

    <!-- Include Sidebar and Navbar -->
    <?php include('adminNavbar.php'); ?>

    <div class="main-content">
        <h2>Manage Services</h2>
        <table>
            <thead>
                <tr>
                    <th>Service ID</th>
                    <th>Service Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Duration</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['service_id']; ?></td>
                    <td><?php echo $row['service_name']; ?></td>
                    <td><?php echo $row['service_description']; ?></td>
                    <td><?php echo $row['price']; ?></td>
                    <td><?php echo $row['duration']; ?> mins</td>
                    <td><img src="<?php echo $row['image_path']; ?>" alt="Service Image" style="width: 100px;"></td>
                    <td>
                        <a href="editService.php?id=<?php echo $row['service_id']; ?>">Edit</a> | 
                        <a href="manageService.php?delete=<?php echo $row['service_id']; ?>" onclick="return confirm('Are you sure you want to delete this service?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>


</body>
</html>
