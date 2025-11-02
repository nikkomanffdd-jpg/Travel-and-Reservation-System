<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // It gets the selected destination(location) from homepage  form 
    $destination = $_POST['destination'];
    // Set the session variable
    $_SESSION['destination'] = $destination;
    // Redirect to the display page
    header('Location: Hotels_in-city.php');
    exit();
}
