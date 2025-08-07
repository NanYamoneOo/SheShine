<?php
session_start();
include('db_connection.php');

$user_id = $_SESSION['user_id']; // Get the logged-in user's ID from the session

// Fetch all invoices for the logged-in user
$query = "SELECT * FROM invoices WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Invoices - She Shine Salon</title>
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
        .invoice-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .invoice-container h2 {
            text-align: center;
            color: #ff69b4;
            margin-bottom: 20px;
        }
        .invoice-details {
            margin-bottom: 20px;
        }
        .invoice-details p {
            font-size: 18px;
            color: #333;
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
        <h1>Your Invoices</h1>
    </div>

    <div class="invoice-container">
        <h2>Your Invoices</h2>
        
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($invoice = mysqli_fetch_assoc($result)) {
                echo "<div class='invoice-details'>
                        <p><strong>Invoice ID:</strong> {$invoice['invoice_id']}</p>
                        <p><strong>Amount:</strong> {$invoice['amount']}</p>
                        <p><strong>Date:</strong> {$invoice['date']}</p>
                        <a href='view_invoice.php?invoice_id={$invoice['invoice_id']}' class='btn'>View Invoice</a>
                    </div>";
            }
        } else {
            echo "<p>No invoices found.</p>";
        }
        ?>

        <a href="profile.php" class="btn">Back to Profile</a>
    </div>

    <?php include('footer.php'); ?> 

</body>
</html>
