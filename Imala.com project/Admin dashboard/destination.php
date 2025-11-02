<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $destination = $_POST['destination'];
    $_SESSION['destination'] = $destination;
    // Redirect to the display page
    header('Location: hotels in hawassa.php');
    exit();
}
