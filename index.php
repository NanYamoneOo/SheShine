<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>She Shine Salon - Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        /* Hero Section */
        .hero {
            background: url('images/hero.jpg') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
        }
        .hero h1 {
            font-size: 60px;
            font-weight: bold;
            margin: 0;
            letter-spacing: 2px;
        }
        .hero p {
            font-size: 20px;
            margin-top: 10px;
        }

        /* Got a Question Section */
        .contact-section {
            background-color: #f7b6d2;
            color: white;
            padding: 40px;
            text-align: center;
            margin-top: 20px;
        }
        .contact-section h2 {
            font-size: 28px;
            margin-bottom: 20px;
        }
        .contact-section a {
            font-size: 18px;
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        .contact-section a:hover {
            text-decoration: underline;
        }

        /* About Hair Importance Section */
        .importance-section {
            background-color: #fff;
            padding: 60px;
            text-align: center;
        }
        .importance-section h2 {
            font-size: 32px;
            color: #ff69b4;
            margin-bottom: 20px;
        }
        .importance-section p {
            font-size: 18px;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
        }

        /* Slideshow */
        .slideshow-container {
            max-width: 100%;
            position: relative;
            margin-top: 0;
        }
        .mySlides {
            display: none;
            width: 100%;
            height: 400px;
        }
        .mySlides img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .prev, .next {
            cursor: pointer;
            position: absolute;
            top: 50%;
            padding: 16px;
            color: white;
            font-weight: bold;
            font-size: 18px;
            transition: background-color 0.3s ease;
        }
        .prev {
            left: 0;
            background-color: rgba(0, 0, 0, 0.5);
        }
        .next {
            right: 0;
            background-color: rgba(0, 0, 0, 0.5);
        }
        .prev:hover, .next:hover {
            background-color: rgba(0, 0, 0, 0.8);
        }

        /* Paragraph and Button Section */
        .intro-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 30px;
    background-color: #f8f8f8;
}
.intro-section .text {
    width: 70%;
}
.intro-section .text p {
    font-size: 18px;
    color: #333;
    line-height: 1.6;
    padding-left: 50px;
}
.intro-section .button-container {
    width: auto; /* Remove the width restriction */
    text-align: left; /* Align to the left */
    padding-right: 30px; /* Reduce the right padding */
}
.intro-section button {
    background-color: #ff69b4;
    border: none;
    color: white;
    padding: 12px 40px;
    font-size: 18px;
    cursor: pointer;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}
.intro-section button:hover {
    background-color: #ff1493; /* Darker pink on hover */
}

    </style>
</head>
<body>
<?php include 'userNav.php'; ?>

<!-- Slideshow Section -->
<div class="slideshow-container">
    <div class="mySlides fade">
        <img src="images/home.jpg" alt="Salon Image 1">
    </div>
    <div class="mySlides fade">
        <img src="images/home2.jpg" alt="Salon Image 2">
    </div>
    <div class="mySlides fade">
        <img src="images/home3.jpg" alt="Salon Image 3">
    </div>

    <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
    <a class="next" onclick="plusSlides(1)">&#10095;</a>
</div>

<!-- paragraph and button session --> 
<div class="intro-section">
    <div class="text">
        <p>At She Shine Salon, we believe your hair is more than just hair. It's an expression of who you are. Our professional stylists are dedicated to enhancing your beauty and boosting your confidence with every cut, color, and style. Come and experience the magic we create with every strand!</p>
    </div>
    <div class="button-container">
        <button onclick="window.location.href='bookAppointment.php'">Book an Appointment</button>
    </div>
</div>

<!-- Got a Question Section -->
<div class="contact-section">
    <h2>Got a Question?</h2>
    <p><a href="contactus.php">Contact Us</a></p>
</div>

<!-- Importance of Hair Section -->
<div class="importance-section">
    <h2>The Importance of Hair</h2>
    <p>Your hair is your crown; it's one of the first things people notice about you. A beautiful hairstyle boosts your confidence and enhances your personality. At She Shine, we understand the power of hair and help you achieve your desired look with professional care and expertise.</p>
</div>

<script>
    let slideIndex = 0;

    function showSlides() {
        let slides = document.getElementsByClassName("mySlides");
        for (let i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }
        slideIndex++;
        if (slideIndex > slides.length) {
            slideIndex = 1;
        }
        slides[slideIndex - 1].style.display = "block";
        setTimeout(showSlides, 3000); // Change image every 3 seconds
    }

    showSlides();
</script>
<?php include 'footer.php'; ?>

</body>
</html>
