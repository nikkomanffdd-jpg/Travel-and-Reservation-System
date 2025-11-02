<?php
// admin dashboard db connection
include 'db_connect.php';
$sql_hotels = "SELECT COUNT(*) as hotel_count FROM hotels";
$result_hotels = $conn->query($sql_hotels);
if ($result_hotels->num_rows > 0) {
    // Fetch the result as an associative array
    $row_hotels = $result_hotels->fetch_assoc();
    $hotel_count = $row_hotels['hotel_count'];
} else {
    $hotel_count = 0;
}
$sql_rooms = "SELECT COUNT(*) as available_room_count FROM hotels WHERE availability = 'available'";
$result_rooms = $conn->query($sql_rooms);

if ($result_rooms->num_rows > 0) {
    $row_rooms = $result_rooms->fetch_assoc();
    $available_room_count = $row_rooms['available_room_count'];
} else {
    $available_room_count = 0;
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style_admin.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <!-- Link to Font Awesome for icons -->
</head>
<body>
    <div class="sidebar">
        <div class="logo">
        </div>
        <nav>
            <h1 id="imala">Imala.com</h1>
            <ul>
                <li><a href="#manage-hotels"><i class="fas fa-hotel"></i> Manage Hotels</a></li>
                <li><a href="#manage-rooms"><i class="fas fa-door-open"></i> Manage Rooms</a></li>
                <li><a href="#manage-bookings"><i class="fas fa-book"></i> Manage Bookings</a></li>
                <li><a href="#manage-users"><i class="fas fa-users"></i> Manage Users</a></li>
                <li><a href="#manage_admin"><i class="fas fa-chart-line"></i> Manage Admin</li>
                <li><a href="#logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </div>
    <!-- Main content area -->
    <div class="main-content">
        <header>
            <h1>Welcome to Admin Dashboard</h1>
            <div class="user-icon">
                <i class="fas fa-user"></i>
            </div>
        </header>
        <main>
            <!-- Summary Dashboard section -->
            <section id="admin-summary">
                <h2>Summary Dashboard</h2>
                <div class="summary-grid">
                    <div class="summary-item">
                        <h3>Total Bookings</h3>
                        <p id="total-bookings">0</p>
                    </div>
                    <div class="summary-item">
                        <h3>Total hotels</h3>
                        <p id="total-revenue"><?php echo $hotel_count; ?></p>
                    </div>
                    <div class="summary-item">
                        <h3>Available Rooms</h3>
                        <p id="available-rooms"><?php echo $available_room_count; ?></p>
                    </div>
                </div>
            </section>
            <!-- Manage Hotels section -->
            <section id="manage-hotels">
                <h2>Manage Hotels</h2>
                <form action="./addhotels.php" method="POST" enctype="multipart/form-data">
                    <label for="name">Hotel Name:</label>
                    <input type="text" name="hotel_name" required>
                    <label for="location">Location:</label>
                    <input type="text" name="location" required>
                    <label for="description">Description:</label>
                    <textarea name="description"></textarea>
                    <label for="hotel_image">Image:</label>
                    <input type="file" name="hotel_image">
                    <button type="submit">Add Hotel</button>
                </form>
                <h3>Existing Hotels</h3>
                <ul id="hotel-list">
                    <?php //include 'fetch_hotels.php'; 
                    ?>
                </ul>
            </section>
            <!-- Manage Rooms section -->
            <section id="manage-rooms">
                <h2>Manage Rooms</h2>
                <form action="update_price.php" method="post">
                    <label for="room_id">Hotel ID:</label>
                    <input type="text" name="room_id" required>
                    <label for="new_price">New Price:</label>
                    <input type="number" name="new_price" required>
                    <button type="submit">Update Price-per-night</button>
                </form>
                <!-- Room availability management -->
                <h3>Update Room Availability</h3>
                <form action="update_availability.php" method="post">
                    <label for="room_id">Room ID:</label>
                    <input type="text" name="room_id" required>
                    <label for="room_avail">Room Availability:</label>
                    <select name="room_avail" required>
                        <option value="available">Available</option>
                        <option value="unavailable">Unavailable</option>
                    </select>
                    <button type="submit">Update Availability</button>
                </form>
            </section>
            <!-- Manage Users section -->
            <section id="manage-users">
                <h2>Manage Users</h2>
                <!-- User list example -->
                <table id="user-list">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                <!-- Block/Unblock user form -->
                <form action="block_user.php" method="post">
                    <label for="user_id">User ID:</label>
                    <input type="text" name="user_id" required>
                    <button type="submit">Block</button>
                </form>
            </section>
            <!-- Manage Admin section -->
            <section id="manage-admin">
                <h2>Manage Admin</h2>
                <!-- Admin list example -->
                <table id="admin-list">
                    <thead>
                        <tr>
                            <th>Admin ID</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Admin entries will be populated here -->
                    </tbody>
                </table>
                <!-- Block/Unblock admin form -->
                <form action="block_admin.php" method="post">
                    <label for="admin_id">Admin ID:</label>
                    <input type="text" name="admin_id" required>
                    <button type="submit">Block</button>
                </form>
            </section>
            <!-- Remove Hotel section -->
            <section id="remove-hotel">
                <h2>Remove Hotel</h2>
                <form action="remove_hotels.php" method="post">
                    <label for="hotel_id">Hotel ID:</label>
                    <input type="text" name="hotel_id" required>
                    <button type="submit">Remove Hotel</button>
                </form>
            </section>
        </main>
        <!-- Footer section -->
        <footer>
            &copy; 2025 Imala.com<sup>TM</sup>. All rights reserved.
        </footer>
        <script src="./add.js"></script>
    </div>
</body>
</html>