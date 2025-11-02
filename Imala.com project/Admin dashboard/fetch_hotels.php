<?php
include 'db_connect.php';

$sql = "SELECT id, name, location, description, picture FROM hotels";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<li>";
        echo "<h3>" . htmlspecialchars($row["name"]) . "</h3>";
        echo "<p>" . htmlspecialchars($row["location"]) . "</p>";
        echo "<p>" . htmlspecialchars($row["description"]) . "</p>";
        if (!empty($row["picture"])) {
            echo "<img src='" . htmlspecialchars($row["picture"]) . "' alt='Hotel Image' />";
        }
        echo "<form action='edithotels.php' method='POST' enctype='multipart/form-data'>";
        echo "<input type='hidden' name='hotel_id' value='" . htmlspecialchars($row["id"]) . "' />";
        echo "<label for='hotel_name'>Hotel Name:</label>";
        echo "<input type='text' name='hotel_name' value='" . htmlspecialchars($row["name"]) . "' required />";
        echo "<label for='location'>Location:</label>";
        echo "<input type='text' name='location' value='" . htmlspecialchars($row["location"]) . "' required />";
        echo "<label for='description'>Description:</label>";
        echo "<textarea name='description'>" . htmlspecialchars($row["description"]) . "</textarea>";
        echo "<label for='hotel_image'>Image:</label>";
        echo "<input type='file' name='hotel_image' />";
        echo "<button type='submit'>Edit Hotel</button>";
        echo "</form>";
        echo "</li>";
    }
} else {
    echo "0 results";
}
$conn->close();
?>