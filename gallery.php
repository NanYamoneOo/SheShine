<?php
// Include database connection
include('db_connection.php');

// Fetch images from the gallery
$galleryQuery = "SELECT * FROM gallery";
$galleryImages = mysqli_query($conn, $galleryQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - She Shine Salon</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color:rgb(109, 85, 97);
            color: white;
            padding: 50px 0;
            text-align: center;
        }
        .header h1 {
            font-size: 36px;
            margin: 0;
        }
        .gallery-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin: 20px 0;
        }
        .gallery-item {
            background-color: white;
            padding: 20px;
            margin: 10px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }
        .gallery-item img {
            width: 100%;
            border-radius: 8px;
        }
        .gallery-item p {
            color: #333;
            margin-top: 10px;
        }
    </style>
</head>
<body>
<?php include('userNav.php'); ?>

    <div class="header">
        <h1>Our Gallery</h1>
    </div>

    <div class="gallery-container">
        <?php while ($image = mysqli_fetch_assoc($galleryImages)) { ?>
            <div class="gallery-item">
                <img src="<?php echo $image['image_path']; ?>" alt="Gallery Image">
                <p><?php echo $image['description']; ?></p>
            </div>
        <?php } ?>
    </div>

    <?php include('footer.php'); ?>

</body>
</html>
