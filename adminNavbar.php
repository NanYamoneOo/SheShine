<?php
// Include your database connection file
include('db_connection.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Sidebar dropdown toggle
            const dropdownToggles = document.querySelectorAll(".has-dropdown > a");
            dropdownToggles.forEach(toggle => {
                toggle.addEventListener("click", (e) => {
                    e.preventDefault();
                    const dropdown = toggle.nextElementSibling;
                    dropdown.classList.toggle("active");
                });
            });

            // Profile dropdown toggle
            const profile = document.querySelector(".profile");
            const profileDropdown = document.querySelector(".profile-dropdown");
            profile.addEventListener("click", () => {
                profileDropdown.classList.toggle("active");
            });

            // Close profile dropdown when clicking outside
            document.addEventListener("click", (e) => {
                if (!profile.contains(e.target)) {
                    profileDropdown.classList.remove("active");
                }
            });
        });
    </script>
</head>

<body>

    <!-- Navigation Bar -->
    <nav>
        <div class="logo">
            <h1>She Shine</h1>
        </div>
        <div class="nav-right">
            <span class="material-icons notification">notifications</span>
            <div class="profile">
                <span class="material-icons">account_circle</span>
                <span class="profile-name">Admin</span>
                <div class="profile-dropdown">
                    <ul>
                        <li><a href="admin_profile.php">Profile</a></li>
                        <li><a href="admin_settings.php">Settings</a></li>
                        <li><a href="admin_logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside>
    <ul>
        <li><a href="adminDashboard.php"><span class="material-icons">dashboard</span> Dashboard</a></li>
        <li>
            <a href="#"><span class="material-icons">build</span> Services</a>
            <ul class="dropdown">
                <li><a href="addService.php">Add Service</a></li>
                <li><a href="manageService.php">Manage Service</a></li>
            </ul>
        </li>
        <li>
            <a href="#"><span class="material-icons">people</span> Stylists</a>
            <ul class="dropdown">
                <li><a href="addStylist.php">Add Stylist</a></li>
                <li><a href="manageStylist.php">Manage Stylists</a></li>
            </ul>
        </li>

        <li>
            <a href="#"><span class="material-icons">event</span> Appointments</a>
            <ul class="dropdown">
                <li><a href="allAppt.php">All Appointments</a></li>
                <li><a href="newAppt.php">New Appointments</a></li>
                <li><a href="acceptedAppt.php">Accepted Appointments</a></li>
                <li><a href="rejectedAppt.php">Rejected Appointments</a></li>
            </ul>
        </li>
        <li>
            <a href="enquiry.php"><span class="material-icons">mail</span> Enquiry</a>
            <!-- <ul class="dropdown">
                <li><a href="unreadEnquiry.php">Unread Enquiry</a></li>
                <li><a href="readEnquiry.php">Read Enquiry</a></li>
            </ul> -->
        </li>
        <li><a href="customerList.php"><span class="material-icons">people</span> Customer List</a></li>
        <li><a href="reports.php"><span class="material-icons">assessment</span> Reports</a></li>
        <li><a href="invoices.php"><span class="material-icons">receipt</span> Invoices</a></li>
    </ul>
</aside>

   <!-- Footer -->
   <footer>
        <p>&copy; 2025 She Shine. All Rights Reserved.</p>
    </footer>

</body>
