<?php
include 'db_connect.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hotel_name = $_POST['hotel_name'];
    $location = $_POST['location'];
    $description = $_POST['description'];
    // Handling file upload
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $target_file = $target_dir . basename($_FILES["hotel_image"]["name"]);
    if (move_uploaded_file($_FILES["hotel_image"]["tmp_name"], $target_file)) {
        $picture = $target_file;
    } else {
        $picture = null;
    }
    // Corrected SQL query to match the table schema
    $sql = "INSERT INTO hotels (name, location, description, picture) VALUES ('$hotel_name', '$location', '$description', '$picture')";
    if ($conn->query($sql) === TRUE) {
        echo "successfully added hotel";
        
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    $conn->close();
}
?>