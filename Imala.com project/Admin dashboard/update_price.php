<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $room_id = $_POST['room_id'];
    $new_price = $_POST['new_price'];

    // Input validation
    if (empty($room_id) || empty($new_price) || !is_numeric($new_price) || $new_price <= 0) {
        echo "Invalid input.";
        exit();
    }

    // Prepare and bind
    $stmt = $conn->prepare("UPDATE hotels SET price_per_night = ? WHERE id = ?");
    $stmt->bind_param("di", $new_price, $room_id);

    // Execute the statement
    if ($stmt->execute()) {
        echo "successfully updated price";
       
    } else {
        echo "Error updating record: " . $conn->error;
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>