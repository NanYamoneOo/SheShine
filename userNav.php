<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        nav {
            background-color: #ff69b4; /* Pink background */
            padding: 20px 40px; /* Increased padding for a larger appearance */
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 6px 8px rgba(0, 0, 0, 0.1); /* Slightly larger shadow */
        }
        nav .logo {
            font-size: 28px; /* Larger font size for the logo */
            font-weight: bold;
            color: white;
            text-decoration: none;
        }
        nav ul {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
        }
        nav ul li {
            margin: 0 15px; /* Increased spacing between links */
        }
        nav ul li a {
            text-decoration: none;
            color: white;
            font-size: 16px; /* Larger font size for navigation links */
            padding: 10px 15px; /* Added padding for a button-like feel */
            border-radius: 5px; /* Rounded corners for links */
            transition: all 0.3s ease;
        }
        nav ul li a:hover {
            background-color: #fff0f5; /* Light pink hover effect */
            color: #ff69b4; /* Pink text when hovered */
            transform: scale(1.1); /* Slight zoom effect */
        }
    </style>
</head>
<body>

<nav>
    <a href="#" class="logo">She Shine</a> <!-- Updated salon name -->
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="aboutus.php">About Us</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="adminLogin.php">Admin</a></li>
        <li><a href="gallery.php">Gallery</a></li>
        <li><a href="bookAppointment.php">Booking</a></li>
        <li><a href="contactus.php">Contact Us</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="settings.php">Setting</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

</body>
</html>
