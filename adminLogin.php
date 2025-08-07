<?php
session_start();
include('db_connection.php');

if (isset($_POST['login'])) {
    // Sanitize inputs
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Query to check the admin email
    $query = "SELECT * FROM admin WHERE adminEmail = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $admin['adminPassword'])) {
            $_SESSION['adminID'] = $admin['adminID'];
            $_SESSION['adminEmail'] = $admin['adminEmail'];
            header('Location: adminDashboard.php'); // Redirect to the admin dashboard
            exit;
        } else {
            echo "<p style='color: red;'>Invalid email or password.</p>";
        }
    } else {
        echo "<p style='color: red;'>Invalid email or password.</p>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - She Shine Salon</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #ffebf2;
            margin: 0;
            padding: 0;
        }
        .form-container {
            width: 100%;
            max-width: 400px;
            margin: 50px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #ff69b4;
            font-size: 28px;
            margin-bottom: 20px;
        }
        label {
            font-size: 16px;
            color: #333;
            margin-bottom: 5px;
            display: block;
        }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ff69b4;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 16px;
        }
        button {
            width: 100%;
            background-color: #ff69b4;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
        }
        button:hover {
            background-color: #ff4f92;
        }
        p {
            text-align: center;
        }
    </style>
</head>
<body>
<?php include('userNav.php'); ?>

    <div class="form-container">
        <h2>Admin Login</h2>
        <form method="POST" action="">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" name="login">Login</button>
        </form>
        <p>Don't have an account? <a href="adminRegister.php" style="color: #ff69b4;">Register here</a></p>
    </div>

    <?php include('footer.php'); ?>

</body>
</html>
