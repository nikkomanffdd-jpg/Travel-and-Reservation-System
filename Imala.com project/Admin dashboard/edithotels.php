<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hotel_id = $_POST['hotel_id'];
    $hotel_name = $_POST['hotel_name'];
    $location = $_POST['location'];
    $description = $_POST['description'];
    // Handling file upload
    $target_file = null;
    if (!empty($_FILES["hotel_image"]["name"])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true); 
        }
        $target_file = $target_dir . basename($_FILES["hotel_image"]["name"]);
        if (!move_uploaded_file($_FILES["hotel_image"]["tmp_name"], $target_file)) {
            echo "Error uploading the file.";
            exit();
        }
    }
    $sql = "UPDATE hotels SET name='$hotel_name', location='$location', description='$description'";
    if ($target_file) {
        $sql .= ", picture='$target_file'"; 
    }
    $sql .= " WHERE id='$hotel_id'";
    if ($conn->query($sql) === TRUE) {
        echo "successfully edited hotel";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
    $conn->close();
}
?>