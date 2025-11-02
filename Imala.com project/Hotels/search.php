<?php
include ("db_connection.php");
// Retrieve the location from the form submission
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['destination'])) {
    $location = $_GET['destination'];
    // We Prepare the SQL query to select all hotels from the location that comes from search
    $sql = "SELECT * FROM hotels WHERE location = ?";
    $stmt = $connect->prepare($sql);
    if ($stmt === false) {
        die('Error preparing the SQL statement: ' . $connect->error);
    }
    // Bind the parameter and execute the statement
    $stmt->bind_param("s", $location);
    $stmt->execute();
    $result = $stmt->get_result();
    $room_types = ['Single', 'Double', 'Suite']; 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/Style-Hotels in city.css">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Imala.com:Hotels in Bahirdar</title>
</head>
<body>
<?php
    include("header.php");

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $random_room_type = $room_types[array_rand($room_types)];
            $room_sql = "SELECT price_per_night FROM hotels WHERE id = ?";
            $stmt = $connect->prepare($room_sql);
            if ($stmt === false) {
                die('Error preparing the SQL statement for rooms: ' . $connect->error);
            }
            $stmt->bind_param("is", $row['hotel_id'], $random_room_type);
            $stmt->execute();
            $room_result = $stmt->get_result();
            $room_row = $room_result->fetch_assoc();
            if ($room_row) {
                echo '
                <section class="hotels-for-city">
                    <div class="image-container">
                        <img src="' . htmlspecialchars($row["picture"]) . '" alt="">
                    </div>
                    <div>
                        <h2><a href="#">' . htmlspecialchars($row["hotel_name"]) . '</a></h2>
                        <p>
                            <a href="#">' . htmlspecialchars($row["location"]) . '</a>
                            <h4>' . htmlspecialchars($random_room_type) . ' Room</h4>
                            1 full bed
                            <ul>
                                <li><i class="fa-solid fa-check"></i>Free cancellation</li>
                                <li><i class="fa-solid fa-check"></i>No prepayment needed - pay at the property</li>
                            </ul>
                        </p>
                    </div>
                    <div class="availability">
                        <div>
                            1 night with 2 adults
                            <br>
                            ' . htmlspecialchars($room_row["price_per_night"]) . ' ETB
                        </div>
                        <a href="#"><button>See availability</button></a>
                    </div>
                </section>';
            }
            $stmt->close();
        }
    } else {
        echo "No hotels found in " . htmlspecialchars($location) . ".";
    }
?>
</body>
</html>