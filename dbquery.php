<?php
include("db_connection.php"); // Include your database connection

// Query to create 'users' table
// $users = "CREATE TABLE users (
//     user_id INT AUTO_INCREMENT PRIMARY KEY,
//     name VARCHAR(255),
//     phone_number VARCHAR(15),
//     email VARCHAR(255) UNIQUE,
//     registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
//     password VARCHAR(255)
// )";

// $users_result = mysqli_query($conn, $users);

// if ($users_result) {
//     echo "<p>Users Table Created Successfully!</p>";
// } else {
//     echo "<p>Failed to Create Users Table!</p>";
// }

// Query to create 'stylists' table
// $stylists = "CREATE TABLE stylists (
//     stylist_id INT AUTO_INCREMENT PRIMARY KEY,
//     name VARCHAR(255),
//     specialization VARCHAR(255),
//     profile_picture VARCHAR(255)
// )";

// $stylists_result = mysqli_query($conn, $stylists);

// if ($stylists_result) {
//     echo "<p>Stylists Table Created Successfully!</p>";
// } else {
//     echo "<p>Failed to Create Stylists Table!</p>";
// }

// // Query to create 'services' table
// $services = "CREATE TABLE services (
//     service_id INT AUTO_INCREMENT PRIMARY KEY,
//     name VARCHAR(255),
//     description TEXT,
//     price INT,
//     duration INT -- duration in minutes
// )";

// $services_result = mysqli_query($conn, $services);

// if ($services_result) {
//     echo "<p>Services Table Created Successfully!</p>";
// } else {
//     echo "<p>Failed to Create Services Table!</p>";
// }

// // // Query to create 'bookings' table
// $bookings = "CREATE TABLE bookings (
//     booking_id INT AUTO_INCREMENT PRIMARY KEY,
//     user_id INT,
//     service_id INT,
//     stylist_id INT,
//     date DATE,
//     time TIME,
//     status ENUM('pending', 'confirmed', 'canceled') DEFAULT 'pending',
//     FOREIGN KEY (user_id) REFERENCES users(user_id),
//     FOREIGN KEY (service_id) REFERENCES services(service_id),
//     FOREIGN KEY (stylist_id) REFERENCES stylists(stylist_id)
// )";

// $bookings_result = mysqli_query($conn, $bookings);

// if ($bookings_result) {
//     echo "<p>Bookings Table Created Successfully!</p>";
// } else {
//     echo "<p>Failed to Create Bookings Table!</p>";
// }

// Query to create 'gallery' table
// $gallery = "CREATE TABLE gallery (
//     image_id INT AUTO_INCREMENT PRIMARY KEY,
//     image_path VARCHAR(255),
//     description TEXT
// )";

// $gallery_result = mysqli_query($conn, $gallery);

// if ($gallery_result) {
//     echo "<p>Gallery Table Created Successfully!</p>";
// } else {
//     echo "<p>Failed to Create Gallery Table!</p>";
// }

// Query to create 'contact' table
// $contact = "CREATE TABLE contact (
//     contact_id INT AUTO_INCREMENT PRIMARY KEY,
//     phone VARCHAR(15),
//     email VARCHAR(255),
//     address TEXT,
//     Time Varchar(30)
// )";

// $contact_result = mysqli_query($conn, $contact);

// if ($contact_result) {
//     echo "<p>Contact Table Created Successfully!</p>";
// } else {
//     echo "<p>Failed to Create Contact Table!</p>";
// }


?>
