<?php
session_start();
include('db_connection.php');

// Check if admin is logged in
if (!isset($_SESSION['adminID'])) {
    header('Location: adminLogin.php');
    exit();
}

$admin_id = $_SESSION['adminID']; // Assuming you store admin ID in the session

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_email = $_POST['email'];
    $new_phone = $_POST['phone'];
    $new_address = $_POST['address'];
    $new_password = $_POST['password'];

    // Validate password
    if (strlen($new_password) < 8 || !preg_match("/[a-z]/", $new_password) || !preg_match("/[A-Z]/", $new_password) || !preg_match("/\W/", $new_password)) {
        $_SESSION['message'] = "Password must be at least 8 characters long and include lowercase, uppercase, and special characters.";
        $_SESSION['message_type'] = "error";
    } else {
        // Hash the password before storing
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Update admin information
        $query = "UPDATE admin SET adminPhone = '$new_phone', adminEmail = '$new_email', adminPassword = '$hashed_password', adminAddress = '$new_address' WHERE adminID = '$admin_id'";
        if (mysqli_query($conn, $query)) {
            $_SESSION['message'] = "Settings updated successfully!";
            $_SESSION['message_type'] = "success";
            header('Location: admin_settings.php');
            exit();
        } else {
            $_SESSION['message'] = "Failed to update settings.";
            $_SESSION['message_type'] = "error";
        }
    }
}

// Fetch admin details
$query = "SELECT * FROM admin WHERE adminID = '$admin_id'";
$result = mysqli_query($conn, $query);
$admin = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Admin Settings</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f0f6;
            color: #5f4b8b;
            margin: 0;
            padding: 0;
        }
        h2 {
            text-align: center;
            color:rgb(225, 108, 159);
            margin-top: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }
        input[type="email"],
        input[type="text"],
        input[type="password"],
        button {
            width: 100%;
            padding: 10px;
            margin: 2px 0;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        button {
            background-color:rgb(232, 86, 149);
            color: #fff;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background-color:rgb(244, 169, 198);
        }
        .message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }
        .success {
            background-color: #e0f7e0;
            color: #3a8e3a;
        }
        .error {
            background-color: #f8d7da;
            color: #c7254e;
        }
    </style>
</head>
<body>
<?php include('adminNavbar.php'); ?>

<div class="container">
    <h2>Update Admin Settings</h2>

    <?php
    if (isset($_SESSION['message'])) {
        echo "<div class='message {$_SESSION['message_type']}'> {$_SESSION['message']} </div>";
        unset($_SESSION['message']);
    }
    ?>

    <form method="POST">
        <label for="email">Email:</label>
        <input type="email" name="email" value="<?php echo $admin['adminEmail']; ?>" required>
        
        <label for="phone">Phone:</label>
        <input type="text" name="phone" value="<?php echo $admin['adminPhone']; ?>" required>
        
        <label for="address">Address:</label>
        <input type="text" name="address" value="<?php echo $admin['adminAddress']; ?>" required>
        
        <label for="password">Password:</label>
        <input type="password" name="password" required>
        
        <button type="submit">Update</button>
    </form>
</div>

</body>
</html>
