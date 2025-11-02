<?php
include("db_connection.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first-name']);
    $last_name = trim($_POST['last-name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm-password']);
    $valid = true;
    $errors = [];
    if (strlen($first_name) < 3 || strlen($first_name) > 20 || !preg_match("/^[A-Za-z]+$/", $first_name)) {
        $valid = false;
        $errors['first-name'] = "First name must be between 3 and 20 characters and contain only letters.";
    }
    if (strlen($last_name) < 3 || strlen($last_name) > 20 || !preg_match("/^[A-Za-z]+$/", $last_name)) {
        $valid = false;
        $errors['last-name'] = "Last name must be between 3 and 20 characters and contain only letters.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $valid = false;
        $errors['email'] = "Invalid email format.";
    }
    if (strlen($password) < 6) {
        $valid = false;
        $errors['password'] = "Password must be at least 6 characters.";
    }
    if ($password !== $confirm_password) {
        $valid = false;
        $errors['confirm-password'] = "Passwords do not match.";
    }
    if ($valid) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($connect, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $first_name, $last_name, $email, $hashed_password);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: login.php");
            exit();
        } else {
            echo "Error: " . mysqli_error($connect);
        }
        mysqli_stmt_close($stmt);
    } else {
        foreach ($errors as $key => $error) {
            echo "<p class='error-message' id='{$key}-error'>{$error}</p>";
        }
    }
}
mysqli_close($connect);
?>