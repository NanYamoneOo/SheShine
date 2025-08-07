<?php
// Include database connection
include('db_connection.php');

// Fetch services from the database
$serviceQuery = "SELECT * FROM services";
$services = mysqli_query($conn, $serviceQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - She Shine Salon</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color:rgb(119, 94, 106);
            color: white;
            padding: 50px 0;
            text-align: center;
        }
        .header h1 {
            font-size: 36px;
            margin: 0;
        }
        .search-bar {
            text-align: center;
            margin-top: 20px;
        }
        .search-bar input {
            padding: 12px;
            width: 80%;
            border: 1px solid #ff69b4;
            border-radius: 25px;
            font-size: 16px;
        }
        .services-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin: 20px 0;
        }
        .service-card {
            background-color: white;
            padding: 20px;
            margin: 10px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 250px;
            text-align: center;
        }
        .service-card img {
            width: 100%;
            border-radius: 8px;
        }
        .service-card h3 {
            color: #ff69b4;
            font-size: 24px;
            margin: 10px 0;
        }
        .service-card p {
            color: #333;
        }
    </style>
</head>
<body>
<?php include('userNav.php'); ?> 
    <div class="header">
        <h1>Our Services</h1>
    </div>

    <div class="search-bar">
        <input type="text" id="serviceSearch" placeholder="Search for a service..." onkeyup="filterServices()">
    </div>

    <div class="services-container" id="servicesContainer">
        <?php while ($service = mysqli_fetch_assoc($services)) { ?>
            <div class="service-card">
                <img src="<?php echo $service['image_path']; ?>" alt="<?php echo $service['service_name']; ?>">
                <h3><?php echo $service['service_name']; ?></h3>
                <p><?php echo $service['service_description']; ?></p>
                <p><strong>Price:</strong> $<?php echo $service['price']; ?></p>
                <p><strong>Duration:</strong> <?php echo $service['duration']; ?> mins</p>
            </div>
        <?php } ?>
    </div>

    <script>
        function filterServices() {
            const query = document.getElementById("serviceSearch").value.toLowerCase();
            const serviceCards = document.querySelectorAll(".service-card");

            serviceCards.forEach(card => {
                const serviceName = card.querySelector("h3").textContent.toLowerCase();
                if (serviceName.includes(query)) {
                    card.style.display = "block";
                } else {
                    card.style.display = "none";
                }
            });
        }
    </script>

<?php include('footer.php'); ?>

</body>
</html>
