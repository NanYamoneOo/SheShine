<?php
// Include database connection
include('db_connection.php');

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $service_name = $_POST['service_name'];
    $service_description = $_POST['service_description'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];

    // Handle image upload
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_path = 'images/services/' . basename($image_name);
        move_uploaded_file($image_tmp, $image_path);
    }

    // Insert the data into the database
    $query = "INSERT INTO services (service_name, service_description, price, duration, image_path) 
              VALUES ('$service_name', '$service_description', '$price', '$duration', '$image_path')";
    if (mysqli_query($conn, $query)) {
        $_SESSION['success_message'] = "Service added successfully!";
        header("Location: addService.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Error: " . mysqli_error($conn);
        header("Location: addService.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Service</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <!-- Include Navbar -->
    <?php include('adminNavbar.php'); ?>

    <!-- Main Content -->
    <div class="main-content">
        <h2>Add New Service</h2>

        <!-- Display success or error message from session -->
        <?php
        if (isset($_SESSION['success_message'])) {
            echo "<p style='color: green;'>".$_SESSION['success_message']."</p>";
            unset($_SESSION['success_message']);
        }

        if (isset($_SESSION['error_message'])) {
            echo "<p style='color: red;'>".$_SESSION['error_message']."</p>";
            unset($_SESSION['error_message']);
        }
        ?>

        <form action="addService.php" method="POST" enctype="multipart/form-data">
            <label for="service_name">Service Name:</label>
            <input type="text" name="service_name" required>

            <label for="service_description">Service Description:</label>
            <textarea name="service_description" required></textarea>

            <label for="price">Price (in Myanmar Kyat):</label>
            <input type="number" name="price" required>

            <label for="duration">Duration (in minutes):</label>
            <input type="number" name="duration" required>

            <label for="image">Service Image:</label>
            <input type="file" name="image" required>

            <button type="submit">Add Service</button>
        </form>
    </div>

</body>
</html>
