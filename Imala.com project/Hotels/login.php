<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Imala.com</title>
    <link rel="stylesheet" href="css/style_login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .error-message {
            color: red;
            font-size: 0.9em;
            margin-top: 5px;
        }
        .toggle-password {
            cursor: pointer;
            font-size: 1.2em;
        }
    </style>
</head>
<body>
    <section class="container-login">
    <header class="header">
        <nav class="nav-bar">
            <a href="Homepage-hotels.php">Imala.com</a>
        </nav>
    </header>
    <div class="container">
        <div class="about-section">
            <h1>Welcome To <span>IMALA Travel Agency</span></h1>
            <p>Whether you're a seasoned traveler or a first-time adventurer, IMALA Travel Agency is here to guide you on your next journey.</p>
            <p>From booking flights and accommodations to planning customized itineraries, our team of experienced travel experts is dedicated to providing exceptional service.</p>
            <a href="Signup.php" class="create-account-btn">Create a New Account</a>
        </div>
        <div class="login-section">
            <h2>Login to your account</h2>
            <form class="login-form" id="login-form" action="loginChecker.php" method="POST">
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i>Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    <div class="error-message" id="email-error"></div>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    <span class="toggle-password" onclick="togglePassword()">👁️</span>
                    <div class="error-message" id="password-error"></div>
                </div>
                <div class="form-links">
                    <a href="#" class="forgot-password">Forgot password?</a>
                </div>
                <button type="submit" class="login-btn">Login</button>
                <div class="error-message"><?php echo $errors['general'] ?? ''; ?></div>
            </form>
            <p class="create-account">Don't have an account? <a href="Signup.php">Create a new account</a></p>
        </div>
    </div>
 <!-- javascript for form validation -->
    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const passwordToggle = document.querySelector('.toggle-password');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                passwordToggle.textContent = '🙈';
            } else {
                passwordField.type = 'password';
                passwordToggle.textContent = '👁️';
            }
        }
        document.getElementById('login-form').addEventListener('submit', function(event) {
            document.getElementById('email-error').textContent = '';
            document.getElementById('password-error').textContent = '';
            document.getElementById('general-error').textContent = '';
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value.trim();         
            let valid = true;
            const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
            if (email === '') {
                document.getElementById('email-error').textContent = 'Email is required.';
                valid = false;
            } else if (!emailPattern.test(email)) {
                document.getElementById('email-error').textContent = 'Invalid email format.';
                valid = false;
            }
            // Validate password
            if (password === '') {
                document.getElementById('password-error').textContent = 'Password is required.';
                valid = false;
            }
            if (!valid) {
                event.preventDefault();
            }
        });
    </script>
    </section>
    <?php
include("footer.php");
    ?>
</body>
</html>