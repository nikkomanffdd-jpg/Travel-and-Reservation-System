<?php
include 'db_connect.php'; 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    // Input validation
    if (empty($user_id) || !is_numeric($user_id)) {
        echo "Invalid input.";
        exit();
    }
    // Prepare and bind
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    // Execute the statement
    if ($stmt->execute()) {
        echo "successfully blocked user";
    } else {
        echo "Error deleting user: " . $conn->error;
    }
    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>
