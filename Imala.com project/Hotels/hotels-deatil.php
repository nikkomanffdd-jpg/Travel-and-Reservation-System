<?php
include("db_connection.php");
// Get hotel ID from query parameters
$hotel_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($hotel_id > 0) {
    // Fetch hotel details
    $sql = "SELECT h.name AS hotel_name, h.location, h.picture, r.room_type, r.price
            FROM hotels h
            JOIN rooms r ON h.id = r.hotel_id
            WHERE h.id = 10";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param("i", $hotel_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $hotel = $result->fetch_assoc();
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?php echo htmlspecialchars($hotel["hotel_name"]); ?> Details</title>
            <link rel="stylesheet" href="styles.css">
        </head>
        <body>
            <section>
                <div class="image-container">
                    <img src="<?php echo htmlspecialchars($hotel["picture"]); ?>" alt="">
                </div>
                <div>
                    <h2><?php echo htmlspecialchars($hotel["hotel_name"]); ?></h2>
                    <p>
                        <a href="#"><?php echo htmlspecialchars($hotel["location"]); ?></a>
                        <h4><?php echo htmlspecialchars($hotel["room_type"]); ?> Room</h4>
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
                        <?php echo htmlspecialchars($hotel["price"]); ?> ETB
                    </div>
                </div>
            </section>
        </body>
        </html>
        <?php
    } else {
        echo "Hotel not found.";
    }
    $stmt->close();
} else {
    echo "Invalid hotel ID.";
}
$connect->close();
?>