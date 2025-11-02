<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/style-reserve.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
      integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <title>Imala.com:Your details</title>
    <style>
        .error { 
          color: red;
          font-size: 13px;
         }
    </style>
  </head>
  <body>
    <?php
include("header.php");
    ?>
  <div class="hotel-name"><h1>Hotel Name</h1></div>
    
    <section class="all-container">
      <section>
    <section class="booking-detail">
      <h3>Your booking details</h3>
      <div class="check-container">
      <div class="check-in"><h4>check-in</h4></div>
      <div class="check-out"><h4>check-out</h4></div>
    </div>
    <div class="tolal-length-stay">
      <span class="total">Total length of stay:</span>
      <p>1night</p>
    </div>
    <div class="selection-change-">
    <h4>You selected </h4>
    <div class="change-link-in-your-selection">
    <a href="#">Change your selection</a>
  </div>
  </div>
    </section>
    <section class="price-summary">
      <h3>Your price summary</h3>
      <div class="price-and-total">
        <div class="total-container">
        <h1>Total</h1>
      </div>
        <div class="amount-in-number">
          price from DB 
        </div>
      </div>
      <div class="price-information">
        <h4>Price information</h4>
        <p>Includes taxes and price</p>
        <ul>
          <li>15% VAT</li>
          <li>10% City Tax</li>
        </ul>

      </div>
    </section>
  </section>
    <section class="information-acceptor">
      <div class=" you-are-signed">
      <div class="profile-and-email">
        <div class="pp">
          <img src="#" alt="" />
        </div>
        <div class="note">
        <p>You are signed in</p>
        Email fro DB
      </div>
      </div>
    </div>
    <div class="detail-info">
        <h2>Enter your details</h2>
        <form action="review.php" id="registrationForm" method="POST" novalidate>
            <table>
                <tr class="name">
                    <td>
                        <label for="first_name">First Name:</label><br>
                        <input type="text" name="first_name" id="first_name" required pattern="^[A-Za-z]{3,20}$">
                        <div class="error" id="first_name_error"></div>
                    </td>
                    <td>
                        <label for="last_name">Second Name:</label><br>
                        <input type="text" name="last_name" id="last_name" required pattern="^[A-Za-z]{3,20}$">
                        <div class="error" id="last_name_error"></div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="email">Email Address:</label><br>
                        <input type="email" name="email" id="email" required>
                        <div class="error" id="email_error"></div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="region">Region:</label><br>
                        <select name="region" id="region" required>
                            <option value=""></option>
                            <option value="oromia">Oromia</option>
                            <option value="amara">Amara</option>
                            <option value="harar">Harar</option>
                            <option value="afar">Afar</option>
                            <option value="somali">Somali</option>
                            <option value="gumuz">Gumuz</option>
                            <option value="sidama">Sidama</option>
                            <option value="tigray">Tigray</option>
                            <option value="SNNP">SNNP</option>
                            <option value="gambela">Gambela</option>
                        </select>
                        <div class="error" id="region_error"></div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="phone_number">Phone Number:</label><br>
                        <input type="tel" name="phone_number" id="phone_number" required pattern="^(09|07)\d{8}$">
                        <div class="error" id="phone_number_error"></div>
                    </td>
                </tr>
                <tr>
                    <td style="padding-right: 10px;">
                        <label for="check_in_date">Check-in:</label><br>
                        <input type="date" name="check_in_date" id="check_in_date" required>
                        <div class="error" id="check_in_date_error"></div>
                    </td>
                    <td>
                        <label for="check_out_date">Check-out:</label><br>
                        <input type="date" name="check_out_date" id="check_out_date" required>
                        <div class="error" id="check_out_date_error"></div>
                    </td>
                </tr>
            </table>
            
    </div>
<!-- form validation for reservation part information that come from customers -->
    <script>
    document.getElementById('registrationForm').addEventListener('submit', function(event) {
        document.querySelectorAll('.error').forEach(function(errorDiv) {
            errorDiv.textContent = '';
        });
        let valid = true;
        const firstName = document.getElementById('first_name').value.trim();
        const namePattern = /^[A-Za-z]{3,20}$/;
        if (!namePattern.test(firstName)) {
            valid = false;
            document.getElementById('first_name_error').textContent = 'First name must contain only letters and be between 3 and 20 characters long.';
        }
        const lastName = document.getElementById('last_name').value.trim();
        if (!namePattern.test(lastName)) {
            valid = false;
            document.getElementById('last_name_error').textContent = 'Second name must contain only letters and be between 3 and 20 characters long.';
        }
        const email = document.getElementById('email').value.trim();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            valid = false;
            document.getElementById('email_error').textContent = 'Invalid email address.';
        }
        const region = document.getElementById('region').value;
        if (region === '') {
            valid = false;
            document.getElementById('region_error').textContent = 'Region is required.';
        }
        const phoneNumber = document.getElementById('phone_number').value.trim();
        const phonePattern = /^(09|07)\d{8}$/;
        if (!phonePattern.test(phoneNumber)) {
            valid = false;
            document.getElementById('phone_number_error').textContent = 'Invalid phone number. Must start with 09 or 07 and be 10 digits long.';
        }
        const checkInDate = document.getElementById('check_in_date').value;
        const currentDate = new Date().toISOString().split('T')[0];
        if (checkInDate < currentDate) {
            valid = false;
            document.getElementById('check_in_date_error').textContent = 'Check-in date cannot be in the past.';
        }
        const checkOutDate = document.getElementById('check_out_date').value;
        if (checkOutDate <= checkInDate) {
            valid = false;
            document.getElementById('check_out_date_error').textContent = 'Check-out date must be after the check-in date.';
        }
        if (!valid) {
            event.preventDefault();
        }
    });
</script>
        <hr>
        <div class="optional-info">
          <h4>Who are you booking for?<span>(optional)</span></h4>
          <input type="radio" name="main" value=" main guest" checked>I'm the main guest<br>
          <input type="radio" name="not main" value="someone else" >
          I'm booking for someone else<br>
  <h4>Are you traveling for work?<span>(optional)</span></h4>
  <input type="radio" name="Yes" value="Yes">Yes
  <input type="radio" name="No" value="No" checked>No
        </div>
      </div>
      <div class="good-to-know">
        <h4>Good to Know:</h4>
        <ul>
          <li><i class="fa-solid fa-check"></i>No payment needed today. You'll pay when you stay.</li>
          <li><i class="fa-solid fa-check"></i>Stay flexible: You can cancel for free before February 9, 2025 – lock in this great price today</li>
          <li>Review House Rules
            <ol>
              <li><i class="fa-solid fa-check"></i>No smoking</li>
              <li><i class="fa-solid fa-check"></i>No parties/events</li>
            </ol>
            <p style="font-weight: bold;">By continuing to the next step, you agree to these house rules</p>
          </li>
        </ul>
      </div>
      <section class="next-step-to-final">
        <button>Next to final detail</button><a href="#"></a>
      </section>
      </form>
    </section>
  </section>
  <?php
include('footer.php');
 ?>
  </body>
</html>
