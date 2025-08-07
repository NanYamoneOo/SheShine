<?php
// Include database connection
include('db_connection.php');

// Initialize a variable for any success or error messages
$message = "";

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and capture form data
    $customerName = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $messageContent = mysqli_real_escape_string($conn, $_POST['message']);
    $status = 'Pending'; // Default status for new enquiries
    $createdAt = date('Y-m-d H:i:s'); // Current date and time

    // Query to insert the data into the enquiries table
    $query = "INSERT INTO enquiries (customer_name, email, message, status, created_at) 
              VALUES ('$customerName', '$email', '$messageContent', '$status', '$createdAt')";

    // Execute the query
    if (mysqli_query($conn, $query)) {
        $message = "Your message has been sent successfully!";
    } else {
        $message = "There was an error sending your message. Please try again later.";
    }
}

// Fetch contact information from the database
$contactQuery = "SELECT * FROM contact";
$contactDetails = mysqli_query($conn, $contactQuery);
$contact = mysqli_fetch_assoc($contactDetails);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - She Shine Salon</title>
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
            padding: 50px 0;
            text-align: center;
        }

        .header h1 {
            font-size: 36px;
            margin: 0;
        }

        .contact-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin: 50px auto;
            padding: 0 5%;
            gap: 20px;
        }

        .contact-details, .contact-form {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            flex: 1;
            max-width: 600px;
        }

        .contact-details {
            margin-right: 20px;
        }

        .contact-details h2, .contact-details h3, .contact-form h2 {
            color: #ff69b4;
            margin-bottom: 15px;
        }

        .contact-details p {
            font-size: 18px;
            color: #333;
            margin: 10px 0;
            line-height: 1.6;
        }

        .contact-details iframe {
            width: 100%;
            height: 300px;
            border: 2px solid #ff69b4;
            border-radius: 10px;
            margin-top: 20px;
        }

        .contact-form label {
            font-size: 16px;
            margin-bottom: 5px;
            color: #333;
        }

        .contact-form input, .contact-form textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ff69b4;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 16px;
            box-sizing: border-box;
            background-color: #f9f9f9;
        }

        .contact-form button {
            width: 100%;
            background-color: #ff69b4;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .contact-form button:hover {
            background-color: #ff4f92;
        }

        .message {
            text-align: center;
            margin-top: 20px;
            font-size: 18px;
            padding: 15px;
            border-radius: 8px;
            background-color: #d4edda; /* Green background */
            color: #155724; /* Green text */
            border: 1px solid #c3e6cb; /* Light green border */
        }

        .error-message {
            text-align: center;
            margin-top: 20px;
            font-size: 18px;
            padding: 15px;
            border-radius: 8px;
            background-color: #f8d7da; /* Red background */
            color: #721c24; /* Red text */
            border: 1px solid #f5c6cb; /* Light red border */
        }

    </style>
</head>
<body>
<?php include('userNav.php'); ?>

<div class="header">
    <h1>Contact Us</h1>
</div>

<div class="contact-container">
    <div class="contact-details">
        <h2>Our Contact Information</h2>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($contact['phone']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($contact['email']); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($contact['address']); ?></p>
        <p><strong>Working Hours:</strong> <?php echo htmlspecialchars($contact['Time']); ?></p>

        <!-- Embed Google Map -->
        <h3>Find Us Here</h3>
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d757.8676638751908!2d96.12867577033855!3d16.805823636571844!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1eb54ae87e87b%3A0x3927dd25bbb01991!2sShe%20shine%20beauty%20center!5e0!3m2!1sen!2smm!4v1737734274699!5m2!1sen!2smm" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>

    <div class="contact-form">
        <h2>Send Us Your Enquiry</h2>

        <?php if ($message) { ?>
            <div class="message"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST" action="contactus.php">
            <label for="name">Your Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Your Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="message">Your Message:</label>
            <textarea id="message" name="message" rows="5" required></textarea>

            <button type="submit">Send Message</button>
        </form>
    </div>
</div>

<?php include('footer.php'); ?> 

</body>
</html>
