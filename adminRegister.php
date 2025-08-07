<?php
include('db_connection.php');

if (isset($_POST['register'])) {
    // Get form data
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $address = $_POST['address'];

    // Check if email already exists
    $checkEmailQuery = "SELECT * FROM admin WHERE adminEmail = '$email'";
    $result = mysqli_query($conn, $checkEmailQuery);
    
    if (mysqli_num_rows($result) > 0) {
        // Email exists
        $error_message = "Oops! The email '$email' is already registered. Please choose a different one.";
    } elseif (empty($name) || empty($phone) || empty($email) || empty($password) || empty($address)) {
        // Validation for empty fields
        $error_message = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Email validation
        $error_message = "Please enter a valid email address!";
    } else {
        // Hash password for security
        $password = password_hash($password, PASSWORD_DEFAULT);

        // Insert into the database
        $query = "INSERT INTO admin (adminName, adminPhone, adminEmail, adminPassword, adminAddress)
                  VALUES ('$name', '$phone', '$email', '$password', '$address')";

        if (mysqli_query($conn, $query)) {
            $success_message = "Admin registered successfully!";
        } else {
            $error_message = "Error: " . mysqli_error($con);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Register - She Shine Salon</title>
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
        input[type="text"], input[type="email"], input[type="password"], input[type="tel"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ff69b4;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 16px;
            box-sizing: border-box;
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
        .error-message {
            color: red;
            text-align: center;
            font-size: 14px;
            background-color: #ffe6e6;
            border: 1px solid #ff0000;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .success-message {
            color: green;
            text-align: center;
            font-size: 14px;
            background-color: #e6ffe6;
            border: 1px solid #00cc00;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .password-error {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }
        .password-valid {
            color: green;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Admin Registration</h2>
        
        <?php if (isset($error_message)) { echo "<div class='error-message'>$error_message</div>"; } ?>
        <?php if (isset($success_message)) { echo "<div class='success-message'>$success_message</div>"; } ?>

        <form method="POST" action="">
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone" name="phone" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required oninput="validatePassword()">

            <span id="passwordError" class="password-error"></span>

            <label for="address">Address:</label>
            <input type="text" id="address" name="address" required>

            <button type="submit" name="register">Register</button>
        </form>
        <p>Already have an account? <a href="adminLogin.php" style="color: #ff69b4;">Login here</a></p>
    </div>

    <script>
        function validatePassword() {
            const password = document.getElementById("password").value;
            const passwordError = document.getElementById("passwordError");

            const lengthValid = password.length >= 8;
            const upperValid = /[A-Z]/.test(password);
            const lowerValid = /[a-z]/.test(password);
            const specialValid = /[\W_]/.test(password); // checks for special characters

            // Password Validation Messages
            if (!lengthValid) {
                passwordError.textContent = "Password must be at least 8 characters.";
            } else if (!upperValid || !lowerValid || !specialValid) {
                passwordError.textContent = "Password must include uppercase, lowercase, and a special character.";
            } else {
                passwordError.textContent = "";
            }
        }
    </script>

</body>
</html>
