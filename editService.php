<?php
// Start session to manage success and error messages
session_start();

// Include database connection
include('db_connection.php');

// Get the service ID from the URL
if (isset($_GET['id'])) {
    $service_id = $_GET['id'];

    // Fetch the current service data from the database
    $query = "SELECT * FROM services WHERE service_id = '$service_id'";
    $result = mysqli_query($conn, $query);
    $service = mysqli_fetch_assoc($result);

    if (!$service) {
        echo "<p>Service not found!</p>";
        exit;
    }

    // Handle form submission to update the service
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Get the updated form data
        $service_name = $_POST['service_name'];
        $service_description = $_POST['service_description'];
        $price = $_POST['price'];
        $duration = $_POST['duration'];

        // Handle image upload (optional)
        $image_path = $service['image_path']; // Keep the existing image if not updated
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $image_name = $_FILES['image']['name'];
            $image_tmp = $_FILES['image']['tmp_name'];
            $image_path = 'images/services/' . basename($image_name);
            move_uploaded_file($image_tmp, $image_path);
        }

        // Update the service in the database
        $update_query = "UPDATE services 
                         SET service_name = '$service_name', 
                             service_description = '$service_description', 
                             price = '$price', 
                             duration = '$duration', 
                             image_path = '$image_path' 
                         WHERE service_id = '$service_id'";

        if (mysqli_query($conn, $update_query)) {
            $_SESSION['success_message'] = "Service updated successfully!";
            header("Location: editService.php?id=$service_id");
            exit();
        } else {
            $_SESSION['error_message'] = "Error: " . mysqli_error($conn);
            header("Location: editService.php?id=$service_id");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Service</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Include Navbar -->
    <?php include('adminNavbar.php'); ?>

    <!-- Main Content -->
    <div class="main-content">
        <h2>Edit Service</h2>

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

        <form method="POST" action="editService.php?id=<?php echo $service['service_id']; ?>" enctype="multipart/form-data">
            <label for="service_name">Service Name:</label>
            <input type="text" id="service_name" name="service_name" value="<?php echo $service['service_name']; ?>" required>

            <label for="service_description">Service Description:</label>
            <textarea id="service_description" name="service_description" required><?php echo $service['service_description']; ?></textarea>

            <label for="price">Price (in Myanmar Kyat):</label>
            <input type="number" id="price" name="price" value="<?php echo $service['price']; ?>" required>

            <label for="duration">Duration (in minutes):</label>
            <input type="number" id="duration" name="duration" value="<?php echo $service['duration']; ?>" required>

            <label for="image">Service Image:</label>
            <input type="file" id="image" name="image">

            <button type="submit">Update Service</button>
        </form>
    </div>
</body>
</html>
