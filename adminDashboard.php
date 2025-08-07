<?php
// Include your database connection file
include('db_connection.php');

// Count total bookings (appointments)
$bookingCountQuery = "SELECT COUNT(*) FROM bookings";
$bookingCountResult = mysqli_query($conn, $bookingCountQuery);
$bookingCount = mysqli_fetch_array($bookingCountResult)[0];

// Count total customers (assuming there's a 'users' table)
$customerCountQuery = "SELECT COUNT(*) FROM users";
$customerCountResult = mysqli_query($conn, $customerCountQuery);
$customerCount = mysqli_fetch_array($customerCountResult)[0];

// Count total services (assuming there's a 'services' table)
$serviceCountQuery = "SELECT COUNT(*) FROM services";
$serviceCountResult = mysqli_query($conn, $serviceCountQuery);
$serviceCount = mysqli_fetch_array($serviceCountResult)[0];

// Query for upcoming bookings until next Sunday
$upcomingBookingsQuery = "SELECT 
                            bookings.booking_id, 
                            users.name AS customerName, 
                            services.service_name AS service, 
                            bookings.date, 
                            bookings.time, 
                            bookings.status 
                          FROM bookings
                          JOIN users ON bookings.user_id = users.user_id
                          JOIN services ON bookings.service_id = services.service_id
                          WHERE bookings.date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
$upcomingBookingsResult = mysqli_query($conn, $upcomingBookingsQuery);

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
                <a href="#"><span class="material-icons">mail</span> Enquiry</a>
                <ul class="dropdown">
                    <li><a href="unreadEnquiry.php">Unread Enquiry</a></li>
                    <li><a href="readEnquiry.php">Read Enquiry</a></li>
                </ul>
            </li>
            <li><a href="customerList.php"><span class="material-icons">people</span> Customer List</a></li>
            <li><a href="reports.php"><span class="material-icons">assessment</span> Reports</a></li>
            <li><a href="invoices.php"><span class="material-icons">receipt</span> Invoices</a></li>
        </ul>
    </aside>

    <!-- Dashboard Content -->
    <main>
        <section class="stats">
            <div class="stat-item">
                <h3>Total Bookings</h3>
                <p><?php echo $bookingCount; ?></p>
            </div>
            <div class="stat-item">
                <h3>Total Customers</h3>
                <p><?php echo $customerCount; ?></p>
            </div>
            <div class="stat-item">
                <h3>Total Services</h3>
                <p><?php echo $serviceCount; ?></p>
            </div>
        </section>

        <section class="upcoming-appointments">
            <h2>Upcoming Appointments Until Next Sunday</h2>
            <table>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Customer Name</th>
                        <th>Service</th>
                        <th>Appointment Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($row = mysqli_fetch_assoc($upcomingBookingsResult)) {
                        echo "<tr>
                                <td>" . $row['booking_id'] . "</td>
                                <td>" . $row['customerName'] . "</td>
                                <td>" . $row['service'] . "</td>
                                <td>" . $row['date'] . " " . $row['time'] . "</td>
                                <td>" . $row['status'] . "</td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 She Shine. All Rights Reserved.</p>
    </footer>

</body>

</html>
