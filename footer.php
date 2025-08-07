<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer Example</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* Ensure footer stays at the bottom */
        }
        .content {
            flex: 1; /* Pushes footer to the bottom when content is short */
            padding: 20px;
            text-align: center;
        }
        footer {
            background-color: #000; /* Black background */
            color: #fff; /* White text */
            padding: 40px 20px; /* Larger padding for breathing room */
            text-align: center;
        }
        .footer-container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .footer-section {
            flex: 1;
            min-width: 250px;
        }
        .footer-section h3 {
            color: #ff69b4; /* Pink section titles */
            margin-bottom: 10px;
            font-size: 18px; /* Adjusted font size for better readability */
            text-transform: uppercase; /* All caps for emphasis */
            font-weight: bold; /* Bold section titles */
        }
        .footer-section p, .footer-section a {
            font-size: 14px;
            color: #fff; /* White text */
            margin: 5px 0;
            text-decoration: none;
        }
        .footer-section a:hover {
            color: #ff69b4; /* Pink hover effect for links */
        }
        .social-icons {
            display: flex;
            justify-content: center;
            gap: 15px;
        }
        .social-icons a {
            width: 40px;
            height: 40px;
            display: inline-block;
            background-color: #ff69b4; /* Pink background */
            border-radius: 50%;
            color: #fff; /* White icon color */
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 18px;
            transition: background-color 0.3s ease;
        }
        .social-icons a:hover {
            background-color: #fff; /* White background on hover */
            color: #ff69b4; /* Pink icon on hover */
        }
        .footer-bottom {
            margin-top: 20px;
            font-size: 12px;
            color: #ccc;
        }
    </style>
</head>
<body>

<div class="content">
    <p></p>
</div>

<footer>
    <div class="footer-container">
        <!-- Section 1: About Us, Contact Us, Booking -->
        <div class="footer-section">
            <h3>About Us</h3>
            <p>She Shine Salon provides the best hair care services in town. Our expert stylists ensure you leave feeling refreshed and confident.</p>
<br>
            <h3>Booking</h3>
            <a href="booking.php">Book your appointment</a>
        </div>

        <!-- Section 2: Contact Details -->
        <div class="footer-section">
            <h3>Contact Details</h3><br>
            <p><strong>Phone:</strong> +95 9798278615</p><br>
            <p><strong>Email:</strong> sheshinesalon@gmail.com</p><br>
            <p><strong>Location:</strong> 123 Shine Street, Beauty City</p><br>
            <p><strong>Hours:</strong> Mon-Sun (-Wed): 9 AM - 7 PM</p><br>
        </div>

        <!-- Section 3: Social Media -->
        <div class="footer-section">
            <h3>Follow Us</h3><br><br>
            <div class="social-icons">
                <a href="https://www.facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                <a href="https://www.instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="https://www.youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2025 She Shine Salon. All Rights Reserved.</p>
    </div>
</footer>

</body>
</html>
