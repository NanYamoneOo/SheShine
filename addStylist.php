<?php
// Include database connection
include('db_connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect form data
    $name = $_POST['name'];
    $specialization = $_POST['specialization'];

    // Handle file upload
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        // Get file details
        $profile_picture_name = $_FILES['profile_picture']['name'];
        $profile_picture_tmp = $_FILES['profile_picture']['tmp_name'];
        $profile_picture_path = 'images/stylists/' . $profile_picture_name; // Set the directory for uploaded files

        // Move the uploaded file to the desired location
        if (move_uploaded_file($profile_picture_tmp, $profile_picture_path)) {
            // Insert into the database
            $query = "INSERT INTO stylists (name, specialization, profile_picture) VALUES ('$name', '$specialization', '$profile_picture_path')";
            if (mysqli_query($conn, $query)) {
                // Redirect to the same page with a success message
                header("Location: addStylist.php?success=1");
                exit();
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        } else {
            echo "Error uploading file.";
        }
    } else {
        echo "No file uploaded or there was an error with the file.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Stylist</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include('adminNavbar.php'); ?>

    <div class="main-content">
        <h2>Add New Stylist</h2>
        
        <?php
        // Display success message if redirected with success parameter
        if (isset($_GET['success']) && $_GET['success'] == 1) {
            echo "<p style='color: green;'>New stylist added successfully!</p>";
        }
        ?>

        <form method="POST" action="addStylist.php" enctype="multipart/form-data">
            <label for="name">Stylist Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="specialization">Specialization:</label>
            <input type="text" id="specialization" name="specialization" required>

            <label for="profile_picture">Profile Picture:</label>
            <input type="file" id="profile_picture" name="profile_picture">

            <button type="submit">Add Stylist</button>
        </form>
    </div>
</body>
</html>
