<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Customer Service - Reservation System</title>
    <link rel="stylesheet" href="css/customer_sup-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer" />
</head>
<body>
    <header class="header">
        <a style="float: left; text-decoration: none; font-size: 20px; color: white; padding-left: 30px;" href="Homepage-hotels.php">Imala.com</a>
        <nav class="nav-bar">
            <a href="Homepage-hotels.php">Home</a>
            <a href="Homepage-hotels.php">Hotels</a>
            <a href="../Bus/Bus.php">Bus</a>
            <a href="About.php">About</a>
        </nav>
    </header>
    <div class="container">
        <h1>Contact Customer Service</h1>
        <p>If you have any questions or need assistance, please fill out the form below or give us a call. Our customer service team will get back to you as soon as possible.</p>

        <div class="contact-options">
            <div class="call-option">
                <h2>Call Us</h2>
                <p>You can reach our customer service at:</p>
                <p><strong>+251-919-630-246</strong></p>
                <a href="tel:+251-919-630-246" class="call-btn">Call Now</a>
            </div>
            <div class="form-option">
        <h2>Send Us a Message</h2>
        <form action="contact.php" method="POST" class="contact-form" id="contactForm" novalidate>
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required pattern="^[A-Za-z\s]{3,50}$">
                <div class="error" id="name_error"></div>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                <div class="error" id="email_error"></div>
            </div>
            <div class="form-group">
                <label for="subject">Subject:</label>
                <input type="text" id="subject" name="subject" required pattern=".{3,100}">
                <div class="error" id="subject_error"></div>
            </div>
            <div class="form-group">
                <label for="message">Message:</label>
                <textarea id="message" name="message" rows="5" required></textarea>
                <div class="error" id="message_error"></div>
            </div>
            <button type="submit" class="submit-btn">Submit</button>
        </form>
    </div>
    <script>
    document.getElementById('contactForm').addEventListener('submit', function(event) {
        document.querySelectorAll('.error').forEach(function(errorDiv) {
            errorDiv.textContent = '';
        });
        let valid = true;
        const name = document.getElementById('name').value.trim();
        const namePattern = /^[A-Za-z\s]{3,50}$/;
        if (!namePattern.test(name)) {
            valid = false;
            document.getElementById('name_error').textContent = 'Name must contain only letters and spaces, and be between 3 and 50 characters long.';
        }
        const email = document.getElementById('email').value.trim();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            valid = false;
            document.getElementById('email_error').textContent = 'Invalid email address.';
        }
        const subject = document.getElementById('subject').value.trim();
        if (subject.length < 3 || subject.length > 100) {
            valid = false;
            document.getElementById('subject_error').textContent = 'Subject must be between 3 and 100 characters long.';
        }
        const message = document.getElementById('message').value.trim();
        if (message === '') {
            valid = false;
            document.getElementById('message_error').textContent = 'Message is required.';
        }
        if (!valid) {
            event.preventDefault();
        }
    });
</script>
        </div>
    </div>
    <?php
    include("footer.php");
    ?>
</body>
</html>