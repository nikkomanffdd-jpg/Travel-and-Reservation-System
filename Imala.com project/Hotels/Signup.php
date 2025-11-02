<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Imala.com</title>
    <link rel="stylesheet" href="css/style-signup.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .error-message {
            color: red;
            font-size: 0.9em;
            margin-top: 5px;
        }
    </style> 
</head>
<body>
    <header class="header">
        <nav class="nav-bar">
            <a href="Homepage-hotels.php">Imala.com</a>
        </nav>
    </header>
    <div class="container">
        <div class="about-section">
            <h1>Welcome To <span>Imala.com Travel Agency</span></h1>
            <p>
                Whether you're a seasoned traveler or a first-time adventurer, Imala.com Travel Agency is here to guide you
                on your next journey.
            </p>
            <p>
                From booking flights and accommodations to planning customized itineraries, our team of experienced
                travel experts is dedicated to providing exceptional service.
            </p>
        </div>
        <div class="registration-section">
            <h2>Create Your Account</h2>
            <form class="registration-form" id="registration-form" action="register.php" method="POST">
                <div class="form-group">
                    <label for="first-name">First Name</label>
                    <input type="text" id="first-name" name="first-name" placeholder="Enter your first name" required>
                    <div class="error-message" id="first-name-error"></div>
                </div>
                <div class="form-group">
                    <label for="last-name">Last Name</label>
                    <input type="text" id="last-name" name="last-name" placeholder="Enter your last name" required>
                    <div class="error-message" id="last-name-error"></div>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    <div class="error-message" id="email-error"></div>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    <div class="error-message" id="password-error"></div>
                </div>
                <div class="form-group">
                    <label for="confirm-password">Confirm Password</label>
                    <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm your password" required>
                    <div class="error-message" id="confirm-password-error"></div>
                </div>
                <button type="submit" class="register-btn">Register</button>
            </form>
            <p class="create-account">
                Already have an account? <a href="login.php">Login</a>
            </p>
        </div>
    </div>
    <!-- <script src="koo.js"></script> -->
    <script>
        document.getElementById('registration-form').addEventListener('submit', function(event) {
            document.getElementById('first-name-error').textContent = '';
            document.getElementById('last-name-error').textContent = '';
            document.getElementById('email-error').textContent = '';
            document.getElementById('password-error').textContent = '';
            document.getElementById('confirm-password-error').textContent = '';

            // Get form values
            const firstName = document.getElementById('first-name').value.trim();
            const lastName = document.getElementById('last-name').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value.trim();
            const confirmPassword = document.getElementById('confirm-password').value.trim();
            let valid = true;
            const lettersOnly = /^[A-Za-z]+$/;
            if (firstName.length < 3 || firstName.length > 20) {
                document.getElementById('first-name-error').textContent = 'First name must be between 3 and 20 characters.';
                valid = false;
            } else if (!lettersOnly.test(firstName)) {
                document.getElementById('first-name-error').textContent = 'First name must contain only letters.';
                valid = false;
            }
            if (lastName.length < 3 || lastName.length > 20) {
                document.getElementById('last-name-error').textContent = 'Last name must be between 3 and 20 characters.';
                valid = false;
            } else if (!lettersOnly.test(lastName)) {
                document.getElementById('last-name-error').textContent = 'Last name must contain only letters.';
                valid = false;
            }
            const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
            if (email === '') {
                document.getElementById('email-error').textContent = 'Email is required.';
                valid = false;
            } else if (!emailPattern.test(email)) {
                document.getElementById('email-error').textContent = 'Invalid email format.';
                valid = false;
            }
            if (password === '') {
                document.getElementById('password-error').textContent = 'Password is required.';
                valid = false;
            } else if (password.length < 6) {
                document.getElementById('password-error').textContent = 'Password must be at least 6 characters.';
                valid = false;
            }
            if (confirmPassword === '') {
                document.getElementById('confirm-password-error').textContent = 'Confirm password is required.';
                valid = false;
            } else if (confirmPassword !== password) {
                document.getElementById('confirm-password-error').textContent = 'Passwords do not match.';
                valid = false;
            }
            if (!valid) {
                event.preventDefault();
            }
        });
    </script>
    <?php
    include("footer.php");
    ?>
</body>

</html>