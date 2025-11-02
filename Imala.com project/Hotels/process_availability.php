<?php
include("db_connection.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $check_in_date = $_POST['check-in-date'];
    $check_out_date = $_POST['check-out-date'];
    $single_room_quantity = $_POST['single-room-quantity'];
    $double_room_quantity = $_POST['double-room-quantity'];
    $suite_quantity = $_POST['suite-quantity'];
    // Check if the dates are already booked
    $checkAvailabilitySql = "SELECT * FROM booking_details 
                             JOIN availability_search ON booking_details.search_id = availability_search.search_id 
                             WHERE (check_in_date <= ? AND check_out_date >= ?)";
    $stmt = $connect->prepare($checkAvailabilitySql);
    $stmt->bind_param("ss", $check_out_date, $check_in_date);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        echo "The selected dates are unavailable. Please choose another day.<br>";
    } else {
        $insertSearchSql = "INSERT INTO availability_search (check_in_date, check_out_date)
                            VALUES (?, ?)";
        $stmt = $connect->prepare($insertSearchSql);
        $stmt->bind_param("ss", $check_in_date, $check_out_date);
        if ($stmt->execute()) {
            $search_id = $stmt->insert_id;  
            // Inserteing booking details for Single Room
            if ($single_room_quantity > 0) {
                $insertBookingSql = "INSERT INTO booking_details (search_id, apartment_type, number_of_guests, choices, price, availability, quantity)
                                     VALUES (?, 'Single Room', 1, 'Breakfast Included', 50.00, 'Available', ?)";
                $stmt = $connect->prepare($insertBookingSql);
                $stmt->bind_param("ii", $search_id, $single_room_quantity);
                $stmt->execute();
            }
            // double rooms inserting 
            if ($double_room_quantity > 0) {
                $insertBookingSql = "INSERT INTO booking_details (search_id, apartment_type, number_of_guests, choices, price, availability, quantity)
                                     VALUES (?, 'Double Room', 2, 'Breakfast Included', 80.00, 'Available', ?)";
                $stmt = $connect->prepare($insertBookingSql);
                $stmt->bind_param("ii", $search_id, $double_room_quantity);
                $stmt->execute();
            }
            // Inserting booking details for Suite
            if ($suite_quantity > 0) {
                $insertBookingSql = "INSERT INTO booking_details (search_id, apartment_type, number_of_guests, choices, price, availability, quantity)
                                     VALUES (?, 'Suite', 4, 'Breakfast and Dinner Included', 150.00, 'Available', ?)";
                $stmt = $connect->prepare($insertBookingSql);
                $stmt->bind_param("ii", $search_id, $suite_quantity);
                $stmt->execute();
            }
            echo "Availability and booking details stored successfully.<br>";
        } else {
            echo "Error storing search data: " . $stmt->error . "<br>";
        }
    }
    $stmt->close();
    $connect->close();
}
?>