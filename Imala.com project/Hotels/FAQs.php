<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frequently Asked Questions (FAQs) - Reservation System</title>
    <link rel="stylesheet" href="css/style-FAQS.css">
    <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
    integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
  />
</head>
<body>
    <header class="header">
        <a style="float: left; text-decoration: none; font-size: 20px; color: white; padding-left: 30px;" href="#">Imala.com</a>
        <nav class="nav-bar">
        <nav class="nav-bar">
            <a href="Homepage-hotels.php">Home</a>
            <a href="Homepage-hotels.php">Hotels</a>
            <a href="../Bus/Bus.php">Bus</a>
            <a href="About.php">About</a>
        </nav>
    </header>

    <div class="container">
        <h1>Frequently Asked Questions (FAQs)</h1>
        <div class="faq-section">
            <div class="faq">
                <h3>How can I make a reservation?</h3>
                <p class="answer">You can make a reservation online through our website or by calling our customer service at +251-919-630-246.</p>
            </div>
            <div class="faq">
                <h3>What is your cancellation policy?</h3>
                <p class="answer">You can cancel your reservation up to 24 hours before the scheduled time without any charges. For more details, please visit our cancellation policy page.</p>
            </div>
            <div class="faq">
                <h3>How do I change my reservation?</h3>
                <p class="answer">To change your reservation, please contact our customer service at +251-919-630-246 or send us a message through the contact form.</p>
            </div>
            <div class="faq">
                <h3>What payment methods do you accept?</h3>
                <p class="answer">We accept all major credit cards, including Visa, MasterCard, American Express, and Discover.</p>
            </div>
            <div class="faq">
                <h3>Do you offer group discounts?</h3>
                <p class="answer">Yes, we offer discounts for group bookings. Please contact our customer service for more information.</p>
            </div>
            <div class="faq">
                <h3>How can I book a bus ticket?</h3>
                <p class="answer">You can book a bus ticket through our website by selecting the "Bus Tickets" option or by calling our customer service at +251-919-630-246.</p>
            </div>
            <div class="faq">
                <h3>Can I change my bus ticket reservation?</h3>
                <p class="answer">Yes, you can change your bus ticket reservation by contacting our customer service at +251-919-630-246. Changes are subject to availability and may incur additional charges.</p>
            </div>
            <div class="faq">
                <h3>What are the available bus routes?</h3>
                <p class="answer">You can view all available bus routes on our website under the "Bus Routes" section. For more specific inquiries, please contact our customer service.</p>
            </div>
            <div class="faq">
                <h3>What should I do if I miss my bus?</h3>
                <p class="answer">If you miss your bus, please contact our customer service immediately at+251-919-630-246. We will assist you in finding the next available bus or rescheduling your trip.</p>
            </div>
        </div>
    </div>

 <?php
include("footer.php");
 ?>
    <script>
        document.querySelectorAll('.faq h3').forEach(faqQuestion => {
            faqQuestion.addEventListener('click', () => {
                faqQuestion.nextElementSibling.classList.toggle('active');
            });
        });
    </script>
</body>
</html>