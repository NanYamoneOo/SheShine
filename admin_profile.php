<?php
session_start();
include('db_connection.php');

// Check if admin is logged in
if (!isset($_SESSION['adminID'])) {
    header('Location: adminLogin.php');
    exit();
}

$admin_id = $_SESSION['adminID']; // Assuming you store admin ID in the session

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
    <title>Admin Profile</title>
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
            color: #d91e70;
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
        .profile-info {
            padding: 20px;
            border-bottom: 1px solid #ddd;
        }
        .profile-info label {
            font-weight: bold;
        }
        .profile-info span {
            display: block;
            margin-bottom: 10px;
            color: #333;
        }
        .edit-btn {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #d91e70;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            cursor: pointer;
            margin-top: 20px;
        }
        .edit-btn:hover {
            background-color: #c71a5c;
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
    <h2>Admin Profile</h2>

    <?php
    if (isset($_SESSION['message'])) {
        echo "<div class='message {$_SESSION['message_type']}'> {$_SESSION['message']} </div>";
        unset($_SESSION['message']);
    }
    ?>

    <div class="profile-info">
        <label for="name">Admin Name:</label>
        <span><?php echo $admin['adminName']; ?></span>

        <label for="email">Email:</label>
        <span><?php echo $admin['adminEmail']; ?></span>

        <label for="phone">Phone:</label>
        <span><?php echo $admin['adminPhone']; ?></span>

        <label for="address">Address:</label>
        <span><?php echo $admin['adminAddress']; ?></span>
    </div>

    <form action="admin_settings.php" method="GET">
        <button type="submit" class="edit-btn">Edit Profile</button>
    </form>
</div>

</body>
</html>
