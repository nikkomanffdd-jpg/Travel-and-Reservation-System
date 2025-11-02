<?php
// Database connection (assuming you have dbconnection.php)
include('dbconnection.php');

// Example 1: Inserting a single row (using variables)
$BusId = "Abay-123";
$RoutesId = "Finfinne-to-Hawassa";
$TotalSeats = 60;
$date = "10/12/2025";

$sql = "INSERT INTO bus (BusId, RoutesId, TotalSeats, Date)
        VALUES ('$BusId', $RoutesId, '$TotalSeats', '$date')";

if ($connect->query($sql) === TRUE) {
    echo "New record created successfully<br>";
    $last_inserted_id = $connect->insert_id;  // Get the ID of the last inserted row (if auto-incrementing)
    echo "Last inserted ID: " . $last_inserted_id . "<br>";
} else {
    echo "Error: " . $sql . "<br>" . $connect->error;
}