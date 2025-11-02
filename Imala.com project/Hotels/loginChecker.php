<?php
include("db_connection.php");
session_start();

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required.";
    }

    if (empty($errors)) {
        $sql = "SELECT id, password FROM users WHERE email = ?";
        $stmt = mysqli_prepare($connect, $sql);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) > 0) {
                mysqli_stmt_bind_result($stmt, $id, $hashed_password);
                mysqli_stmt_fetch($stmt);

                if (password_verify($password, $hashed_password)) {
                    $_SESSION['loggedin'] = true;
                    $_SESSION['user_id'] = $id;
                    header("Location: homepage-hotels.php");
                    exit();
                } else {
                    $errors['general'] = "Incorrect email or password.";
                }
            } else {
                $errors['general'] = "Incorrect email or password.";
            }

            mysqli_stmt_close($stmt);
        } else {
            $errors['general'] = "Database error. Please try again later.";
        }
    }

    mysqli_close($connect);
}

if (!empty($errors)) {
    foreach ($errors as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
}
?>