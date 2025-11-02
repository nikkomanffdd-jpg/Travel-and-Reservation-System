<?php
session_start();
$namer = $_SESSION["destination"];
// We check if the session variable is set
if (isset($namer)) {
    include("db_connection.php");
    $room_types = ['single', 'double'];
    // we Prepare the SQL query to fetch hotels in the destination
    $sql = "SELECT h.id AS hotel_id, h.name AS hotel_name, h.location, h.picture
            FROM hotels h
            WHERE h.location = ?";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param("s", $namer);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    echo "No destination selected.";
    exit();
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
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer" />
    <title>Imala.com:Hotels in <?php echo htmlspecialchars($namer); ?></title>
</head>

<body>
    <?php include("header.php"); ?>
    <h2 style="text-align: center;">Properties found in <?php echo htmlspecialchars($namer); ?> are</h2>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Randomly assign either 'single' or 'double' room type from db
            $random_room_type = $room_types[array_rand($room_types)];
            // we Prepare the SQL query to fetch the price for the randomly assigned room type from db
            $room_sql = "SELECT price FROM rooms WHERE hotel_id = ? AND room_type = ?";
            $stmt_room = $connect->prepare($room_sql);
            $stmt_room->bind_param("is", $row['hotel_id'], $random_room_type);
            $stmt_room->execute();
            $room_result = $stmt_room->get_result();
            $room_row = $room_result->fetch_assoc();
            // it displays the hotel information with the randomly assigned room type
            if ($room_row) {
                echo '
                <section class="hotels-for-city">
                    <div class="image-container">
                        <img src="' . htmlspecialchars($row["picture"]) . '" alt="">
                    </div>
                    <div>
                        <h2><a href="hotel_details.php?id=' . $row["hotel_id"] . '">' . htmlspecialchars($row["hotel_name"]) . '</a></h2>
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
                            ' . htmlspecialchars($room_row["price"]) . ' ETB
                        </div>
                        <a href="hotel_details.php?id=' . $row["hotel_id"] . '"><button>See availability</button></a>
                    </div>
                </section>';
            }

            $stmt_room->close();
        }
    } else {
        echo "No hotels found in " . htmlspecialchars($namer) . ".";
    }
    $stmt->close();
    $connect->close();
    ?>
    <?php
    include("footer.php");
    ?>
</body>
</html>