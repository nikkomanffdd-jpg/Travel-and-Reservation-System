<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $room_id = $_POST['room_id'];
    $room_avail = $_POST['room_avail'];
    if (empty($room_id) || empty($room_avail) || !in_array($room_avail, ['available', 'unavailable'])) {
        echo "Invalid input.";
        exit();
    }
    // Prepare and bind
    $stmt = $conn->prepare("UPDATE hotels SET availability = ? WHERE id = ?");
    $stmt->bind_param("si", $room_avail, $room_id);
    if ($stmt->execute()) {
        echo "successfully updated";
    } else {
        echo "Error updating record: " . $conn->error;
    }
    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>