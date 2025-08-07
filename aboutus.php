<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>She Shine Salon - About Us</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        /* About Us Section */
        .about-us {
            background-color: #ff69b4;
            color: white;
            padding: 60px;
            text-align: center;
        }
        .about-us h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }
        .about-us p {
            font-size: 18px;
            color: #fff;
            line-height: 1.8;
            max-width: 800px;
            margin: 0 auto;
        }

        /* Stylist Section */
        .stylists {
    padding: 40px;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    background-color: #f8f8f8;
}
.stylist {
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    margin: 20px;
    text-align: center;
    width: 26%; /* This will ensure 3 items per row */
    padding: 20px;
}
.stylist img {
    width: 100%;
    height: 500px; /* Increased height to show the full image */
    object-fit: cover; /* Ensures the image covers the box while keeping the aspect ratio */
}
.stylist h3 {
    font-size: 22px;
    color: #ff69b4;
    margin-top: 10px;
}
.stylist p {
    font-size: 16px;
    color: #555;
}


        /* Why Choose Us Section */
        .choose-us {
            padding: 60px;
            background-color: #fff;
            text-align: center;
        }
        .choose-us h2 {
            font-size: 32px;
            color: #ff69b4;
            margin-bottom: 20px;
        }
        .choose-us p {
            font-size: 18px;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
        }

        /* Customer Feedback Section */
        .feedback {
            padding: 40px;
            background-color: #f8f8f8;
            text-align: center;
        }
        .feedback h3 {
            font-size: 28px;
            color: #ff69b4;
            margin-bottom: 20px;
        }
        .testimonial-container {
            display: flex;
            justify-content: flex-start;
            gap: 30px;
            overflow-x: auto;
            padding: 10px 0;
        }
        .testimonial {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
            padding: 20px;
            text-align: center;
            flex-shrink: 0; /* Prevent shrinking */
        }
        .testimonial p {
            font-size: 16px;
            color: #555;
        }
        .testimonial .customer {
            font-weight: bold;
            color: #ff69b4;
        }

        /* Make sure the scroll area doesn't show ugly scrollbars */
        .testimonial-container::-webkit-scrollbar {
            display: none;
        }
        .testimonial-container {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</head>
<body>

<?php include 'userNav.php'; ?>

<!-- About Us Section -->
<div class="about-us">
    <h1>About She Shine Salon</h1>
    <p>We are passionate about helping you look and feel your best with our expert styling services. Our team is dedicated to providing personalized experiences that cater to each individual's unique style. Whether you're preparing for a special event or just treating yourself to a new look, we ensure that every visit leaves you feeling refreshed and confident.</p>
</div>

<!-- Stylist Section -->
<div class="stylists">
    <div class="stylist">
        <img src="images/stylist1.jpg" alt="Stylist 1">
        <h3>May Kabyar</h3>
        <p>Haircuts & Styling</p>
    </div>
    <div class="stylist">
        <img src="images/stylist2.jpg" alt="Stylist 2">
        <h3>Thin Thu</h3>
        <p>Color Specialist</p>
    </div>
    <div class="stylist">
        <img src="images/stylist3.jpg" alt="Stylist 3">
        <h3>Ei Thazin Ko</h3>
        <p>Updos & Bridal Styles</p>
    </div>
    <div class="stylist">
        <img src="images/stylist4.jpg" alt="Stylist 4">
        <h3>Su Shoon Lei</h3>
        <p>Elegant Cuts & Trendy Styles</p>
    </div>
    <div class="stylist">
        <img src="images/stylist5.jpg" alt="Stylist 5">
        <h3>Hnin Thant</h3>
        <p>Blowouts & Styling</p>
    </div>
    <div class="stylist">
        <img src="images/stylist6.jpg" alt="Stylist 6">
        <h3>Saung Akari</h3>
        <p>Hair Extensions</p>
    </div>
</div>

<!-- Why Choose Us Section -->
<div class="choose-us">
    <h2>Why Choose Us</h2>
    <p>At She Shine Salon, we believe in delivering personalized care to each of our clients. Our skilled stylists are dedicated to bringing your vision to life, and our welcoming atmosphere makes every visit feel like a luxurious experience. We use top-of-the-line products and techniques to ensure your hair not only looks fabulous but stays healthy too.</p>
</div>

<!-- Customer Feedback Section -->
<div class="feedback">
    <h3>What Our Clients Say</h3>
    <div class="testimonial-container">
        <div class="testimonial">
            <p>"I love my new look! The team at She Shine made me feel so pampered. Highly recommend!" <span class="customer">- Sarah K.</span></p>
        </div>
        <div class="testimonial">
            <p>"Best salon experience ever! The stylists are so talented and friendly. I'll definitely be back!" <span class="customer">- Amanda R.</span></p>
        </div>
        <div class="testimonial">
            <p>"She Shine Salon has changed my hair game! I feel so confident with my new hairstyle!" <span class="customer">- Rachel P.</span></p>
        </div>
        <div class="testimonial">
            <p>"The best color I've ever had! They really listen to what I want and deliver every time." <span class="customer">- Emily F.</span></p>
        </div>
        <div class="testimonial">
            <p>"A fantastic experience! From the moment I walked in, I felt relaxed and well taken care of." <span class="customer">- David M.</span></p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
