<?php
session_start();
include('db_connection.php');

$user_id = $_SESSION['user_id']; // Assuming you store user ID in the session after login

// Fetch user details
$query = "SELECT * FROM users WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Fetch the user's latest appointment
$appointmentQuery = "SELECT * FROM bookings WHERE user_id = '$user_id' ORDER BY date DESC LIMIT 1";
$appointmentResult = mysqli_query($conn, $appointmentQuery);
$appointment = mysqli_fetch_assoc($appointmentResult);

// Check if the appointment is confirmed
$appointmentStatus = ($appointment['status'] == 'confirmed') ? 'Confirmed' : 'Pending';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - She Shine Salon</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: rgb(94, 74, 84);
            color: white;
            padding: 30px 0;
            text-align: center;
        }

        .header h1 {
            font-size: 36px;
            margin: 0;
        }

        .profile-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .profile-container h2 {
            text-align: center;
            color: #ff69b4;
            margin-bottom: 20px;
        }

        .profile-details p, .appointment-list p {
            font-size: 18px;
            color: #333;
            margin: 10px 0;
            line-height: 1.6;
        }

        .profile-details p strong, .appointment-list p strong {
            color: #ff69b4;
        }

        .appointment-list {
            margin-top: 30px;
        }

        .appointment-list h3 {
            color: #ff69b4;
            margin-bottom: 15px;
        }

        .btn {
            display: block;
            margin: 20px auto;
            padding: 12px 20px;
            background-color: #ff69b4;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            width: 200px;
        }

        .btn:hover {
            background-color: #ff4f92;
        }
    </style>
</head>
<body>
<?php include('userNav.php'); ?> 

    <div class="header">
        <h1>Your Profile</h1>
    </div>

    <div class="profile-container">
        <h2>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h2>
        <div class="profile-details">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone_number']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        </div>

        <div class="appointment-list">
            <h3>Your Latest Appointment</h3>
            <?php
            if ($appointment) {
                echo "<p><strong>Appointment ID:</strong> {$appointment['booking_id']} | <strong>Service:</strong> {$appointment['service_id']} | <strong>Date:</strong> {$appointment['date']} | <strong>Time:</strong> {$appointment['time']}</p>";
                echo "<p><strong>Status:</strong> $appointmentStatus</p>";
            } else {
                echo "<p>No appointments found.</p>";
            }
            ?>
        </div>

        <a href="customer_invoices.php" class="btn">View Invoices</a>

        <a href="settings.php" class="btn">Edit Profile</a>
    </div>

    <?php include('footer.php'); ?> 

</body>
</html>
