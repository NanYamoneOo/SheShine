<?php
session_start();
include('db_connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query to check if the user exists
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);

    // If user exists and password matches
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['name'] = $user['name'];
        header('Location: index.php'); // Redirect to user dashboard
        exit();
    } else {
        $_SESSION['message'] = "Invalid email or password!";
        $_SESSION['message_type'] = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login</title>
    <style>
       body {
    font-family: Arial, sans-serif;
    background-color: #f8f0f6;
    color: #5f4b8b;
    margin: 0;
    padding: 0;
}

h2 {
    color:rgb(251, 118, 176);
    margin-top: 20px;
}

.container {
    width: 100%;
    max-width: 500px;  /* Increased width for a wider form */
    margin: 50px auto;  /* Added margin-top to move form down */
    background-color: #fff;
    padding: 30px;  /* Added more padding for a spacious feel */
    border-radius: 10px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
}

label {
    font-weight: bold;
    display: block;
    margin-bottom: 5px;
}

input {
    width: 100%;  /* Full width of the container */
    padding: 12px;  /* Increased padding for inputs */
    margin: 10px 0;
    border-radius: 5px;
    border: 1px solid #ddd;
    box-sizing: border-box;  /* Ensures padding doesn't exceed width */
}

button {
    width: 100%;  /* Full width of the container */
    padding: 12px;
    background-color:rgb(207, 104, 149);
    color: #fff;
    border: none;
    border-radius: 5px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background-color:rgb(233, 172, 195);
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

p {
    font-size: 14px;
}

a {
    color: #d91e70;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

    </style>
</head>
<body>
<?php include('userNav.php'); ?> <br><br>

<div class="container">
    <h2>Customer Login</h2>

    <?php
    if (isset($_SESSION['message'])) {
        echo "<div class='message {$_SESSION['message_type']}'> {$_SESSION['message']} </div>";
        unset($_SESSION['message']);
    }
    ?>

    <form method="POST">
        <label for="email">Email:</label>
        <input type="email" name="email" required><br>
        
        <label for="password">Password:</label>
        <input type="password" name="password" required><br>
        
        <button type="submit">Login</button>
    </form>

    <p>Don't have an account? <a href="register.php" style="color: #d91e70;">Register here</a></p>
</div>

<?php include('footer.php'); ?>

</body>
</html>
