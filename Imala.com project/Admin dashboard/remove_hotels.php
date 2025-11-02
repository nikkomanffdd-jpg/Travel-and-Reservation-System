<?php
include 'db_connect.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hotel_id = $_POST['hotel_id'];

    // Input validation
    if (empty($hotel_id) || !is_numeric($hotel_id)) {
        echo "Invalid input.";
        exit();
    }
    $stmt = $conn->prepare("DELETE FROM hotels WHERE id = ?");
    $stmt->bind_param("i", $hotel_id);
    // Execute the statement
    if ($stmt->execute()) {
        echo "successfully removed hotel";
    } else {
        echo "Error deleting hotel: " . $conn->error;
    }
    // Close statement and connection
    $stmt->close();
    $conn->close();
}
