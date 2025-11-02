<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/Style.css">
    <title>Oda Bus</title>
</head>
<body>
<?php
include("header.php");
    ?>
<section class="Oda-bus">
    <img src="busGallery/Odaa-bus.jpg" alt="">
    <div class="tabs">
        <div class="tab active" data-target="trips">Trips</div>
        <div class="tab" data-target="ticket-offices">Ticket Offices</div>
        <div class="tab" data-target="about">About</div>
        <div class="tab" data-target="terms">Term & Condition</div>
    </div>

    <section class="content active" id="trips">
    <section class="busHomePage">
        <div class="search-container">
            <h2></h2>
            <form id="search-form">
             <div class="form-group"> <fieldset>
                    <legend for="from">Leaving from *</legend>
                    <div class="origin-and-destination">
                        
                        <select id="from">
                            <option value="mekele">Finfinne</option>
                           </select>
                    </div>
                </fieldset>

                    <fieldset>
                    <legend for="to">Destination *</legend>
                    <div class="origin-and-destination">
                        <select id="to">
                            <option value="addis_ababa">Nekemte</option>
                            <option value="addis_ababa">Jimma</option>
                            <option value="addis_ababa">Asosa</option>
                        </select>
                    </div>
                </fieldset>
                </div>

                <div class="journey-date">
                    <label for="departure-date">Departure date *</label>
                    <div class="date-picker-wrapper">
                        <input type="date" id="departure-date" required>
                        <span class="calendar-icon">&#128197;</span> </div>
                </div>
                <div class="passengers">
                    <label for="passengers">Passengers</label>
                    <div class="passenger-count">
                        <button type="button" id="btn-decrease">-</button>
                        <span id="passenger-count-display">1</span> <button type="button" id="btn-increase">+</button>
                    </div>
                </div>
                <a href="checkBusAvailability.php"><input type="submit" class="btn-search"  value="VIEW AND BOOK"></a>
            </form>
        </div>
</section>
</section>
<script>
    const decreaseBtn = document.getElementById('btn-decrease');
    const increaseBtn = document.getElementById('btn-increase');
    const passengerCountDisplay = document.getElementById('passenger-count-display');
    let passengerCount = 1;


    decreaseBtn.addEventListener('click', () => {
      passengerCount = Math.max(1, passengerCount - 1);
      passengerCountDisplay.textContent = passengerCount;
    });

    increaseBtn.addEventListener('click', () => {
        passengerCount++;
        passengerCountDisplay.textContent = passengerCount;
    });


    document.getElementById('search-form').addEventListener('submit', function(event) {
        event.preventDefault();

        const from = document.getElementById('from').value;
        const to = document.getElementById('to').value;
        const date = document.getElementById('departure-date').value;
        console.log("Searching for buses:", { from, to, date, passengers: passengerCount });

    });
</script>

<section id ="about" class="content">
    <h3>About Oda Bus</h3>
    <p>Your comfort is our priority. We provide the best services for your travels.</p>
    <div class="services">
        <h2>additional services</h2>
        <div class="features-container">
            <div class="feature">
                <img src="busGallery/wifi-icon.jpg" alt="Wifi">
                <p>Wifi</p>
            </div>
            <div class="feature">
                <img src="busGallery/breakfast-icon.png" alt="Breakfast">
                <p>Breakfast</p>
            </div>
            <div class="feature">
                <img src="busGallery/charger-icon.png" alt="USB Charger">
                <p>USB Charger</p>
            </div>
        </div>
    </div>
</section>
</section>
    <section id="ticket-offices" class="content">
        <h2>Here is map location option</h2>
        <iframe src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d3940.9746727799534!2d38.72878007431541!3d8.974477389841473!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sMekenisa%2C%20in%20front%20of%20Mekenisa%20No2%20Condominium%20Association%20Housing%2C%20S.SARA%20Tower%20Building%2C%205th%20Floor%2C%20Addis%20Ababa%2C%20Ethiopia.!5e0!3m2!1sen!2set!4v1738525588652!5m2!1sen!2set" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section>

    <section id="terms" class="content">
       <div class = "condition">
         <h2>Ticket policy</h2>
        <p>
 
You must show the ticket and ID when requested. If the ticket is lost, your ID will be recognized and you will be allowed to travel.
If you miss the departure time or cancel the trip, 50% will be deducted and refunded only on 5 consecutive days including the date of the trip.
25 kg of luggage is free of charge, and if it is more than that, you will be charged according to the company's tariff.
This ticket serves as one receipt.
Children up to 7 years of age travel free without a seat
Make sure you have a tag attached to your luggage, and that you have a matching tag on hand, and that you receive an extra item you've paid for.
Electronics, cameras, jewelry, laptop; The company is not responsible for cash etc. for hand held items.
The company is not responsible for property that is not tied down and loaded in the undercarriage.
</p>
   </div>    
    </section>
   <script>
        const tabs = document.querySelectorAll('.tab');
        const contents = document.querySelectorAll('.content');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active class from all tabs and contents
                tabs.forEach(t => t.classList.remove('active'));
                contents.forEach(content => content.classList.remove('active'));

                // Add active class to the clicked tab and corresponding content
                tab.classList.add('active');
                const targetContent = document.getElementById(tab.getAttribute('data-target'));
                targetContent.classList.add('active');
            });
        });
    </script>
</section>
<?php
include("footer.php");
    ?>
</body>
</html>