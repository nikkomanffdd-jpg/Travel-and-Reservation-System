<?php
include 'db_connect.php';




$sql = "CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(255) NOT NULL,
    last_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) DEFAULT NULL,
    password VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);";

    if ($conn->query($sql) === TRUE) {
        echo "hotels created";
    } else {
        echo  mysqli_error($conn);
    }

    $conn->close();
?>