<?php
include("db_connection.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    // in tthis place it Sanitizes input
    $name = $connect->real_escape_string($name);
    $email = $connect->real_escape_string($email);
    $subject = $connect->real_escape_string($subject);
    $message = $connect->real_escape_string($message);
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format");
    }
    $sql = "INSERT INTO contact_submissions (name, email, subject, message) 
            VALUES ('$name', '$email', '$subject', '$message')";
    if ($connect->query($sql) === TRUE) {
        // It displays JavaScript alert after accept the data from customer 
        echo '<script type="text/javascript">
                alert("Your message has been successfully submitted. You will receive a response soon.");
                window.location.href = "Homepage-hotels.php";
              </script>';
    } else {
        echo "Error: " . $sql . "<br>" . $connect->error;
    }
    $connect->close();
}
?>