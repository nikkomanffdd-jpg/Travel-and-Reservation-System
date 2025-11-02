<?php
include("db_connection.php");
$hotel_id = 15;
$images_sql = "SELECT image_url, caption FROM hotel_images WHERE hotel_id = $hotel_id";
$images_result = $connect->query($images_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style hotels deatils.css">
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    />
    <title>Brighton Guest Hotel</title>
</head>
<body>
<header class="header">
    <div class="container">
        <div class="header-top">
            <div class="logo">Imala.com</div>
            <div class="header-search">
                <input type="text" placeholder="Search...">
            </div>
            <div class="header-options">
                <div class="language">
                    <span class="icon"></span>
                    <span></span>
                </div>
                <a href="#" class="register"><i class="fas fa-user-plus"></i> Register</a>
                <a href="../tolaa/log.html" class="signin"><i class="fas fa-sign-in-alt"></i> Sign In</a>
            </div>
        </div>
        <button class="menu-toggle" id="menu-toggle">☰</button>
        <nav class="nav-bar">
            <a href="Homepage-hotels.php"><i class="fas fa-home"></i> Home</a>
            <a href="Homepage-hotels.php"><i class="fas fa-hotel"></i> Hotels</a>
            <a href="bus-php-file/Bus.php"><i class="fas fa-bus"></i> Bus</a>
            <a href="About.php"><i class="fas fa-info-circle"></i> About us</a>
            <a href="#"><i class="fas fa-concierge-bell"></i> Our service</a>
            <a href="customer support.php"><i class="fas fa-envelope"></i> Contact</a>
        </nav>
    </div>
</header>
<section class="All-contanier-of-detail-hotel">
    <div class="under-header-div">
        <ul>
            <li><a href="#overview">Overview</a></li>
            <li><a href="#info-and-price">Info & Prices</a></li>
            <li><a href="#facilities">Facilities</a></li>
            <li><a href="#house-rules">House Rules</a></li>
            <li><a href="#guest-reviews">Guest Reviews</a></li>
        </ul>
    </div>
    <hr>
    <section class="image-info-and-price-contaner">
        <div class="search box-hotel">
            <form action="">
                <h4>search</h4>
                Destination/property name:
                <br><input type="text" placeholder="search"><br>
                Check-in date <br>
                <input type="date" placeholder="Check-in Date" start="01/05/2025" required><br>
                Check-out date <br>
                <input type="date" placeholder="Check-out Date" required><br>
                <input type="checkbox" name="" id="">I'm traveling for work <br>
                <input class="submit" type="submit" value="Search">
            </form>
        </div>
        <div class="hotel-description-image">
            <div class="title-container" id="overview">
                <h1><a href="#">Brighton Guest Hotel</a></h1>
                <button><a href="reserve part.php">Reserve</a></button>
            </div>
            <div class="image-descr">
                <p><i class="fa-thin fa-square-parking"></i>"Located in Hawassa, 171 miles from Addis Ababa, New Sky Airport Hotel offers accommodations with free bikes <br> <a href="#">Excellent location – show map</a></p>
            </div>
            <div class="image-container box-hotel">
                <?php
                if ($images_result->num_rows > 0) {
                    while ($row = $images_result->fetch_assoc()) {
                        echo '<img src="' . $row['image_url'] . '" alt="' . $row['caption'] . '">';
                    }
                } else {
                    echo "No images found.";
                }
                ?>
            </div>
            </div>
        </div>
    </section>
    <!-- Modal Structure -->
    <div id="imageModal" class="modal">
        <span class="close">&times;</span>
        <span class="prev" onclick="changeImage(-1)">&#10094;</span>
        <span class="next" onclick="changeImage(1)">&#10095;</span>
        <img class="modal-content" id="modalImage">
        <div id="caption"></div>
    </div>
    <script>
        var modal = document.getElementById("imageModal");
        var modalImg = document.getElementById("modalImage");
        var captionText = document.getElementById("caption");
        var currentImageIndex = 0; 
        // Get all images in the gallery
        var images = document.querySelectorAll(".image-container img");
        // Loop through images and add click event
        images.forEach(function(img, index) {
            img.onclick = function() {
                modal.style.display = "block";
                modalImg.src = this.src;
                captionText.innerHTML = this.alt;
                currentImageIndex = index; 
            }
        });
        // Function to change image
        function changeImage(direction) {
            currentImageIndex += direction;

            // Wrap around if at the beginning or end
            if (currentImageIndex < 0) {
                currentImageIndex = images.length - 1; 
            } else if (currentImageIndex >= images.length) {
                currentImageIndex = 0; 
            }
            modalImg.src = images[currentImageIndex].src; 
            captionText.innerHTML = images[currentImageIndex].alt; 
        }
        // Close modal functionality
        var span = document.getElementsByClassName("close")[0];
        span.onclick = function() {
            modal.style.display = "none";
        }
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
    <section class="deatiled-description-of-hotel" style="display: flex;">
    
    <div class="decsription">
      <?php
$sql = "SELECT description FROM hotel_descriptions WHERE hotel_id = 2";
$stmt = $connect->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    echo "<p>" . nl2br(htmlspecialchars($row['description'])) . "</p>";
}

      ?>
    </div>
    <div class="property_highlight">
<h4>property highlight </h4>
<div>
  <p><i class="fa-sharp fa-solid fa-location-dot"></i><span>Top Location:</span> Highly rated by recent guests (9.0)</p>
</div>
<div>
  <p><i class="fa-solid fa-square-parking"></i>Free private parking available at the hotel</p>
</div>
<div>
  <h4>Activities:
   </h4>
   <p> Golf course (within 2 miles)
    </p>
    <p>Fishing</p>
    <p>swimming pool</p>
    
   <p>Playground</p>
</div>
<button><a href="reserve part.php">Reserve</a></button>
    </div>
 
</section>
<section class="facilities-conteiner">
    <div class="facilities-div-container">
      <h3>Most Popular Facilities</h3>
      <ul>
        <li><i class="fa-solid fa-wifi"></i> Free Wifi</li>
        <li><i class="fa-solid fa-concierge-bell"></i> 24-hour front desk</li>
        <li><i class="fa-solid fa-smoking-ban"></i> Non-smoking rooms</li>
        <li><i class="fa-solid fa-parking"></i> Free parking</li>
        <li><i class="fa-solid fa-eye"></i> View</li>
        <li><i class="fa-solid fa-concierge-bell"></i> Room service</li>
    </ul>
    </div>
  </section>
  <script>
  document.addEventListener('DOMContentLoaded', function() {
    const checkInDateInput = document.getElementById('check-in-date');
    const checkOutDateInput = document.getElementById('check-out-date');

  
    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

  
    const today = new Date();
    const minDate = formatDate(today);
    checkInDateInput.setAttribute('min', minDate);
    checkInDateInput.addEventListener('change', function() {
        const checkInDate = new Date(checkInDateInput.value);
        checkInDate.setDate(checkInDate.getDate() + 1);
        checkOutDateInput.setAttribute('min', formatDate(checkInDate));
    });
});
</script>
<section class="availability" id="info-and-price">
  <h2>Availability</h2>
  <form action="process_availability.php" method="POST">
      <label for="check-in-date">Check-in date:</label>
      <input type="date" id="check-in-date" name="check-in-date" required>
      <label for="check-out-date">Check-out date:</label>
      <input type="date" id="check-out-date" name="check-out-date" required>
      <button type="submit">Search Availability</button>
  </form>
  <table border="1">
        <thead>
            <tr>
                <th>Apartment Type</th>
                <th>Number of Guests</th>
                <th>Your Choices</th>
                <th>Today's Price</th>
                <th>Availability</th>
                <th>Select Amount</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Check if there are results and output data
            $sql = "SELECT type, max_guests, choices, price, availability FROM apartments WHERE hotel_id=2 ";
$result = $connect->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['type']}</td>
                            <td>{$row['max_guests']}</td>
                            <td>{$row['choices']}</td>
                            <td>{$row['price']}ETB</td>
                            <td>{$row['availability']}</td>
                            <td>
                                <select name='{$row['type']}-quantity' id='{$row['type']}-quantity'>
                                    <option value='0'>0</option>
                                    <option value='1'>1</option>
                                    <option value='2'>2</option>
                                </select>
                            </td>
                            <td><button type='button'>Book Now</button></td>
                        </tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No available apartments</td></tr>";
            }
           
            ?>
        </tbody>
    </table>
</section>
<section class="detil-facilities-container" id="facilities">
    <h2>Facilities of Brighton Guest Hotel </h2>
    <div class="facilities-div-container">
      <h3>Most Popular Facilities</h3>
       <ul>
        <li><i class="fa-solid fa-wifi"></i> Free Wifi</li>
        <li><i class="fa-solid fa-concierge-bell"></i> 24-hour front desk</li>
        <li><i class="fa-solid fa-smoking-ban"></i> Non-smoking rooms</li>
        <li><i class="fa-solid fa-parking"></i> Free parking</li>
        <li><i class="fa-solid fa-eye"></i> View</li>
        <li><i class="fa-solid fa-concierge-bell"></i> Room service</li>
    </ul>
    </div>
    <div class="facility-container-div-detail">
      <div>
      <ul>
        <li><h3><i class="fa-solid fa-restroom"></i>Bathroom</h3></li>
        <li><i class="fa-solid fa-check"></i> Toilet paper</li>
        <li><i class="fa-solid fa-check"></i>Towels</li>
        <li><i class="fa-solid fa-check"></i>Shower</li>
        <li><i class="fa-solid fa-check"></i>Linens</li>
        <li><i class="fa-solid fa-check"></i>Wardrobe or closet</li>
        <li><h3>Outdoors</h3></li>
        <li><i class="fa-solid fa-check"></i>Balcony</li>
        <li><i class="fa-solid fa-check"></i>Garden</li>
        <li><h3>Kitchen</h3></li>
        <li><i class="fa-solid fa-check"></i>Electric kettle</li>
      </ul>
    </div>
    <div>
      <ul>
        <li><h3>Room Amenities</h3></li>
        <li><i class="fa-solid fa-check"></i> Socket near the bed</li>
        <li><i class="fa-solid fa-check"></i>Clothes rack</li>
        <p>Wifi is available in all areas and is free of charge.</p>
        <li><h3><i class="fa-solid fa-square-parking"></i>Parking</h3></li>
        <p>Free public parking is available at a location nearby (reservation is not needed).</p>
        <li><h3>Services</h3></li>
        <li><i class="fa-solid fa-check"></i>Daily housekeeping</li>
        <li><i class="fa-solid fa-check"></i>Ironing service
          <span>Additional charge</span></li>
          <li><i class="fa-solid fa-check"></i>Laundry
            <span>Additional charge</span></li>
      </ul>
    </div>
    <div>
      <ul>
        <li><h3><i class="fa-solid fa-restroom"></i>Front Desk Services</h3></li>
        <li><i class="fa-solid fa-check"></i> Invoice provided</li>
        <li><h3>Safety & security</h3></li>
        <li><i class="fa-solid fa-check"></i>24-hour security</li>
        <li><h3>General</h3></li>
        <li><i class="fa-solid fa-check"></i>Smoke-free property
          
          </li>
        

        <li><i class="fa-solid fa-check"></i>Family rooms</li>
        <li><h3>Accessibility</h3></li>
        <li><i class="fa-solid fa-check"></i>Upper floors accessible by stairs only</li>
        <li><i class="fa-solid fa-check"></i>Garden</li>
        <li><h3>Languages Spoken
          </h3></li>
        <li><i class="fa-solid fa-check"></i>English</li>
      </ul>
    </div>
  </div>
  </section>
  <section class="house-rules" id="house-rules">
    <h2>House Rules</h2>
    <p>Fenet Hawasa Hotel takes special requests – add in the next step!</p>
    <table class="house-rule-table">
        <thead>
            <tr>
                <th>Rule</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $hotel_id = 2; // Change this to the desired hotel ID
            $sql = "SELECT hr.hotel_id, hr.rule_type, hr.description, h.name AS hotel_name 
                    FROM house_rules hr 
                    JOIN hotels h ON hr.hotel_id = h.id 
                    WHERE hr.hotel_id = ?";
            
            // Prepare the statement
            $stmt = $connect->prepare($sql);
            $stmt->bind_param("i", $hotel_id);
            $stmt->execute();
            $result = $stmt->get_result();

            // Check if there are results and output data
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td><i class='fa-solid fa-arrow-right-to-bracket'></i> {$row['rule_type']}</td>
                            <td>{$row['description']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='2'>No house rules available.</td></tr>";
            }
            $stmt->close();
            $connect->close();
            ?>
        </tbody>
    </table>
</section>
</section>
<?php
  include('footer.php');
  ?>

</body>
</html>

