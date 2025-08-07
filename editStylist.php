<?php
// Start session to manage success and error messages
session_start();

// Include database connection
include('db_connection.php');

if (isset($_GET['id'])) {
    $stylist_id = $_GET['id'];

    // Fetch stylist data
    $query = "SELECT * FROM stylists WHERE stylist_id = $stylist_id";
    $result = mysqli_query($conn, $query);
    $stylist = mysqli_fetch_assoc($result);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Collect updated data
        $name = $_POST['name'];
        $specialization = $_POST['specialization'];

        // Initialize $profile_picture to keep the current profile picture if not uploaded
        $profile_picture = $stylist['profile_picture'];  // Default to the current picture

        // Handle file upload if a new file is selected
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
            // Get file details
            $profile_picture_name = $_FILES['profile_picture']['name'];
            $profile_picture_tmp = $_FILES['profile_picture']['tmp_name'];
            $profile_picture_path = 'images/stylists/' . $profile_picture_name; // Set the directory for uploaded files

            // Move the uploaded file to the desired location
            if (move_uploaded_file($profile_picture_tmp, $profile_picture_path)) {
                $profile_picture = $profile_picture_path; // Update the file path if the upload is successful
            } else {
                $_SESSION['error_message'] = "Error uploading file.";
                header("Location: editStylist.php?id=$stylist_id");
                exit();
            }
        }

        // Update the database with the new data
        $update_query = "UPDATE stylists SET name = '$name', specialization = '$specialization', profile_picture = '$profile_picture' WHERE stylist_id = $stylist_id";
        if (mysqli_query($conn, $update_query)) {
            $_SESSION['success_message'] = "Stylist information updated successfully.";
            header("Location: editStylist.php?id=$stylist_id");
            exit();
        } else {
            $_SESSION['error_message'] = "Error: " . mysqli_error($conn);
            header("Location: editStylist.php?id=$stylist_id");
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
    <title>Edit Stylist</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include('adminNavbar.php'); ?>

    <div class="main-content">
        <h2>Edit Stylist</h2>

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
        ?><br>

        <form method="POST" action="editStylist.php?id=<?php echo $stylist['stylist_id']; ?>" enctype="multipart/form-data">
            <label for="name">Stylist Name:</label>
            <input type="text" id="name" name="name" value="<?php echo $stylist['name']; ?>" required>

            <label for="specialization">Specialization:</label>
            <input type="text" id="specialization" name="specialization" value="<?php echo $stylist['specialization']; ?>" required>

            <label for="profile_picture">Profile Picture:</label>
            <input type="file" id="profile_picture" name="profile_picture">

            <button type="submit">Update Stylist</button>
        </form>
    </div>
</body>
</html>
