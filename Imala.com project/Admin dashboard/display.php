<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selected Destination</title>
</head>

<body>
    <h1>Your Selected Destination</h1>
    <?php
    if (isset($_SESSION['destination'])) {
        echo '<p>' . htmlspecialchars($_SESSION['destination']) . '</p>';
    } else {
        echo '<p>No destination selected</p>';
    }
    ?>
</body>

</html>