<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imala.com:Hotels</title>
    <link rel="stylesheet" href="css/homepage-hotels-style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <style>
        button a {
            text-decoration: none;
            color: white;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-top">
                <div class="logo">Imala.com</div>
                <div class="header-search">
                    <input type="text" placeholder="Search..." readonly>
                </div>
                <div class="header-options">
                    <div class="language">
                        <span class="icon"></span>
                        <span></span>
                    </div>
                    <a href="Signup.php" class="register"><i class="fas fa-user-plus"></i> Register</a>
                    <a href="login.php" class="signin"><i class="fas fa-sign-in-alt"></i> Sign In</a>
                </div>
            </div>
            <button class="menu-toggle" id="menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
            <nav class="nav-bar">
                <a href="#"><i class="fas fa-home"></i> Home</a>
                <a href="Homepage-hotels.php"><i class="fas fa-hotel"></i> Hotels</a>
                <a href="../Bus/Bus.php"><i class="fas fa-bus"></i> Bus</a>
                <a href="About.php"><i class="fas fa-info-circle"></i> About us</a>
                <a href="#"><i class="fas fa-concierge-bell"></i> Our service</a>
                <a href="customer support.php"><i class="fas fa-envelope"></i> Support</a>
            </nav>
        </div>
    </header>
    <div class="hero-section">
        <div class="hero-image">
            <div class="hero-content">
                <div class="main-topic">
                    <h1>Rest and Recharge: </h1>
                    <h1>Comfortable Hotels for Every Traveler</h1>
                </div>
                <div class="searchbox-wrap">
                    <div class="out-wrap-V8">
                        <div class="compose-search-V8">
                            <ul class="block">
                                <li class="li-item">
                                    <div class="search-box">
                                        <label for="hotels-destinationV8">Destination</label>
                                    </div>
                                    <form action="destination.php" method="POST">
                                        <select id="from" name="destination">
                                            <option value="" aria-readonly="">Where are you going?</option>
                                            <option value="Addis Ababa">Addis Ababa</option>
                                            <option value="Bahirdar">Bahirdar</option>
                                            <option value="Adama">Adama</option>
                                            <option value="Hawassa">Hawassa</option>
                                            <option value="gondar">Gondar</option>
                                            <option value="harar">Harar</option>
                                        </select>
                                <li class="li-item search-btn">
                                    <button type="submit" id="searchButton">Search</button>
                                </li>
                                </form>
                                <div id="roomGuestModal" class="modal">
                                    <div class="modal-content">
                                        <span class="close" onclick="closeModal()">&times;</span>
                                        <h2>Select Rooms and Guests</h2>
                                        <label for="numRooms">Rooms:</label>
                                        <select id="numRooms">
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                        </select>
                                        <label for="numAdults">Adults:</label>
                                        <select id="numAdults">
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                        </select>
                                        <label for="numChildren">Children:</label>
                                        <select id="numChildren">
                                            <option value="0">0</option>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                        </select>
                                        <button id="applyRoomGuestSelection" onclick="applySelection()">Apply</button>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </div>
    </div>
    <div class="boundCities">
        <h3 class="boundCities_title">Popular Hotels in Ethiopia</h3>
        <div class="recommendHotels_swipper">
            <div class="m-swiper_container">
                <div class="m-swiper_view">
                    <div class="m-swiper_content">
                        <!-- Hotel 1 -->
                        <li class="m-swiper_itemWrap-slide">
                            <div class="hotelcard_wrapper">
                                <div class="recommend-hotelcard_container">
                                    <div class="recommend-hotelcard_box">
                                        <div class="recommend-hotelcard_pic">
                                            <div class="m-lazyImg pic_border">
                                                <img class="m-lazyImg__img" src="./images/eliana hotel.jpg"
                                                    alt="Mado Hotel">
                                            </div>
                                            <div class="recommend-hotelcard_score">
                                                <div class="score-box">
                                                    <span class="score-card minNoiseScoreCard">
                                                        <b class="grade">4.5</b><b class="total">/5</b>
                                                    </span>
                                                    <span class="review"><i>15reviews</i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="recommend-hotelcard_content">
                                            <h4 class="recommend-hotelcard_title">
                                                <div class="title_container">
                                                    <a href="Fenet Hawasa Hotel.php"
                                                        class="recommend-hotelcard_name">Fenet Hawassa Hotel</a>
                                                </div>
                                            </h4>
                                            <h1 class="recommend-hotelcard_position"><strong>location</strong>Hawasa</h1>
                                            <p class="recommend-hotelcard_position">Namibia Avenue. Bole Sub-City,
                                                Woreda 03
                                                | 0.69KM from city center</p>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="recommend-hotelcard_price">
                                            <span class="from">From</span><span class="price">2000 Birr</span>
                                        </div>
                                        <div class="recommend-hotelcard_review">
                                            <div class="review">" <strong>Yes, the service is very good</strong>"</div>
                                        </div>
                                    </div>
                                    <div class="hotel-cta">
                                        <button class="cta-button"> <a
                                                href="./Fenet Hawasa Hotel.php">Book
                                                now</a></button>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <!-- Hotel 2 -->
                        <li class="m-swiper_itemWrap-slide">
                            <div class="hotelcard_wrapper">
                                <div class="recommend-hotelcard_container">
                                    <div class="recommend-hotelcard_box">
                                        <div class="recommend-hotelcard_pic">
                                            <div class="m-lazyImg pic_border">
                                                <img class="m-lazyImg__img" src="./images/monika hotel.jpg"
                                                    alt="Hotel 2">
                                            </div>
                                            <div class="recommend-hotelcard_score">
                                                <div class="score-box">
                                                    <span class="score-card minNoiseScoreCard">
                                                        <b class="grade">4.5</b><b class="total">/5</b>
                                                    </span>
                                                    <span class="review"><i>120 reviews</i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="recommend-hotelcard_content">
                                            <h4 class="recommend-hotelcard_title">
                                                <div class="title_container">
                                                    <a href="#"
                                                        class="recommend-hotelcard_name">Messay Hotel</a>
                                                </div>
                                            </h4>
                                            <h1 class="recommend-hotelcard_position"><strong>location</strong>ADDIS ABABA</h1>
                                            <p class="recommend-hotelcard_position">Bole Road, Addis Ababa | 1.5KM from
                                                city
                                                center</p>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="recommend-hotelcard_price">
                                            <span class="from">From</span><span class="price">2500 Birr</span>
                                        </div>
                                        <div class="recommend-hotelcard_review">
                                            <div class="review">"Great location and service!"</div>
                                        </div>
                                    </div>
                                    <div class="hotel-cta">
                                        <button class="cta-button"><a href="Messay Hotel.php">Book now</a></button>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <!-- Hotel 3 -->
                        <li class="m-swiper_itemWrap-slide">
                            <div class="hotelcard_wrapper">
                                <div class="recommend-hotelcard_container">
                                    <div class="recommend-hotelcard_box">
                                        <div class="recommend-hotelcard_pic">
                                            <div class="m-lazyImg pic_border">
                                                <img class="m-lazyImg__img" src="./images/sherathon addis hotel.jpg"
                                                    alt="Hotel 3">
                                            </div>
                                            <div class="recommend-hotelcard_score">
                                                <div class="score-box">
                                                    <span class="score-card minNoiseScoreCard">
                                                        <b class="grade">4.2</b><b class="total">/5</b>
                                                    </span>
                                                    <span class="review"><i>99 reviews</i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="recommend-hotelcard_content">
                                            <h4 class="recommend-hotelcard_title">
                                                <div class="title_container">
                                                    <a href="#"
                                                        class="recommend-hotelcard_name">Haile Resort Hotel Adama</a>
                                                </div>
                                            </h4>
                                            <h1 class="recommend-hotelcard_position"><strong>location</strong>Adama</h1>
                                            <p class="recommend-hotelcard_position">Adama City Center | 0.5KM from
                                                city center</p>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="recommend-hotelcard_price">
                                            <span class="from">From</span><span class="price">2600 Birr</span>
                                        </div>
                                        <div class="recommend-hotelcard_review">
                                            <div class="review">"Excellent service and amenities!"</div>
                                        </div>
                                    </div>
                                    <div class="hotel-cta">
                                        <button class="cta-button"><a href="haile resort hotel adama.php">Book now</a></button>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <!-- Hotel 4 -->
                        <li class="m-swiper_itemWrap-slide">
                            <div class="hotelcard_wrapper">
                                <div class="recommend-hotelcard_container">
                                    <div class="recommend-hotelcard_box">
                                        <div class="recommend-hotelcard_pic">
                                            <div class="m-lazyImg pic_border">
                                                <img class="m-lazyImg__img" src="./images/sirre hotel.jpg" alt="Hotel 4">
                                            </div>
                                            <div class="recommend-hotelcard_score">
                                                <div class="score-box">
                                                    <span class="score-card minNoiseScoreCard">
                                                        <b class="grade">4.3</b><b class="total">/5</b>
                                                    </span>
                                                    <span class="review"><i>85 reviews</i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="recommend-hotelcard_content">
                                            <h4 class="recommend-hotelcard_title">
                                                <div class="title_container">
                                                    <a href="/hotels/addis-ababa-hotel-detail-74125894/elite-hotel/?checkin=2025-01-14&amp;city=635&amp;module=list&amp;link=button&amp;from_page=list&amp;adult=1&amp;checkout=2025-01-15"
                                                        class="recommend-hotelcard_name">Mekonnen Hotel</a>
                                                </div>
                                            </h4>
                                            <p class="hotel-location"> <strong>location</strong>Addis Ababa</p>
                                            <p class="recommend-hotelcard_position">Bole Medhanialem | 1.2KM from city
                                                center</p>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="recommend-hotelcard_price">
                                            <span class="from">From</span><span class="price">2500 Birr</span>
                                        </div>
                                        <div class="recommend-hotelcard_review">
                                            <div class="review">"Good value for money."</div>
                                        </div>
                                    </div>
                                    <div class="hotel-cta">
                                        <button class="cta-button">Book now</button>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <!-- Hotel 5 -->
                        <li class="m-swiper_itemWrap-slide">
                            <div class="hotelcard_wrapper">
                                <div class="recommend-hotelcard_container">
                                    <div class="recommend-hotelcard_box">
                                        <div class="recommend-hotelcard_pic">
                                            <div class="m-lazyImg pic_border">
                                                <img class="m-lazyImg__img" src="./images/ramadan hotel.jpg"
                                                    alt="Hotel 5">
                                            </div>
                                            <div class="recommend-hotelcard_score">
                                                <div class="score-box">
                                                    <span class="score-card minNoiseScoreCard">
                                                        <b class="grade">4.1</b><b class="total">/5</b>
                                                    </span>
                                                    <span class="review"><i>60 reviews</i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="recommend-hotelcard_content">
                                            <h4 class="recommend-hotelcard_title">
                                                <div class="title_container">
                                                    <a href="#"
                                                        class="recommend-hotelcard_name">Kereyu Hotel</a>
                                                </div>
                                            </h4>
                                            <p class="hotel-location"> <strong>location</strong>Adama</p>
                                                <p class="recommend-hotelcard_position">Piazza Area | 2KM from city center
                                            </p>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="recommend-hotelcard_price">
                                            <span class="from">From</span><span class="price">Birr 2600</span>
                                        </div>
                                        <div class="recommend-hotelcard_review">
                                            <div class="review">"Simple but comfortable stay."</div>
                                        </div>
                                    </div>
                                    <div class="hotel-cta">
                                        <button class="cta-button">Read Reviews</button>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <section class="top-luxury-hotels">
        <h3 class="top-luxury-hotels-title">Top Luxury 5-star Hotels</h3>
        <div class="hotel-cards-container">
            <div class="hotel-cards-wrapper">
                <!-- Hotel Card 1 -->
                <div class="hotel-card">
                    <div class="hotel-image">
                        <img src="./images/saphimare addis hotel.jpg" alt="Luxury Hotel 1">
                    </div>
                    <div class="hotel-info">
                        <h4 class="hotel-name">Mad Verter Backpackers Hotel</h4>
                        <div class="hotel-rating">
                            <span class="rating">4.2/5</span>
                            <span class="reviews">5,655 reviews</span>
                        </div>
                        <p class="hotel-location"> <strong>location</strong>ADDIS Ababa</p>
                        <p class="hotel-location">123 Luxury Avenue, menraya | 0.5 km from city center</p>
                        <p class="hotel-price">From 2500 Birr</p>
                    </div>
                    <div class="hotel-cta">
                        <button class="cta-button">Book now</button>
                    </div>
                </div>
                <!-- Hotel Card 2 -->
                <div class="hotel-card">
                    <div class="hotel-image">
                        <img src="./images/sheraton.jpg" alt="Luxury Hotel 2">
                    </div>
                    <div class="hotel-info">
                        <h4 class="hotel-name">Bahir Dar Backpackers</h4>
                        <div class="hotel-rating">
                            <span class="rating">4.5/5</span>
                            <span class="reviews">21 reviews</span>
                        </div>
                        <p class="hotel-location"> <strong>location</strong>Bahirdar</p>
                        <p class="hotel-location">456 Royal Street, City Center | 1.2 km from city center</p>
                        <p class="hotel-price">From 2500 Birr</p>
                    </div>
                    <div class="hotel-cta">
                        <button class="cta-button">Book now</button>
                    </div>
                </div>
                <!-- Hotel Card 3 -->
                <div class="hotel-card">
                    <div class="hotel-image">
                        <img src="./images/saphimare addis hotel.jpg"
                            alt="Luxury Hotel 3">
                    </div>
                    <div class="hotel-info">
                        <h4 class="hotel-name"> Haribuguset House</h4>
                        <div class="hotel-rating">
                            <span class="rating">4.8/5</span>
                            <span class="reviews">8 reviews</span>
                        </div>
                        <p class="hotel-location"> <strong>location</strong>Bahirdar</p>
                        <p class="hotel-location">789 Elite Road, Uptown | 2.5 km from city center</p>
                        <p class="hotel-price">From 2100 Birr</p>
                    </div>
                    <div class="hotel-cta">
                        <button class="cta-button">Book now</button>
                    </div>
                </div>
                <!-- Hotel Card 4 -->
                <div class="hotel-card">
                    <div class="hotel-image">
                        <img src="./images/saphimare addis hotel.jpg"
                            alt="Luxury Hotel 4">
                    </div>
                    <div class="hotel-info">
                        <h4 class="hotel-name">Lakemark Hotel and Tour Service Bahir Da</h4>
                        <div class="hotel-rating">
                            <span class="rating">4.7/5</span>
                            <span class="reviews">6,980 reviews</span>
                        </div>
                        <p class="hotel-location"> <strong>location</strong> BAHIRDAR</p>
                        <p class="hotel-location">101 Grand Avenue, Central Park | 0.9 km from city center</p>
                        <p class="hotel-price">From 1500 Birr</p>
                    </div>
                    <div class="hotel-cta">
                        <button class="cta-button">Book now</button>
                    </div>
                </div>
            </div>
        </div>
        </div>
        </div>
    </section>
    <!-- Budget-friendly Hotels Section -->
    <section class="top-budget-hotels">
        <h3 class="top-budget-hotels-title">Budget-friendly Hotels In Ethiopia</h3>
        <div class="hotel-cards-container">
            <div class="hotel-cards-wrapper">
                <!-- Hotel Cards for Budget-friendly Hotels -->
                <div class="hotel-card">
                    <div class="hotel-image">
                        <img src="./images/sherathon addis hotel.jpg" alt="">
                    </div>
                    <div class="hotel-info">
                        <h4 class="hotel-name">Winn Hotel - Bahir Dar</h4>
                        <div class="hotel-rating">
                            <span class="rating">4.1/5</span>
                            <span class="reviews">1,500 reviews</span>
                        </div>
                        <p class="hotel-location"><strong> Location</strong> Bahirdar</p>
                        <p class="hotel-location"> <strong>21 MENERAYA, MERK | 2.0 km from city center</strong></p>
                        <p class="hotel-price">From 1000 Birr</p>
                    </div>
                    <div class="hotel-cta">
                        <button class="cta-button">Book now</button>
                    </div>
                </div>
                <!-- Add more budget-friendly hotel cards here -->
                <div class="hotel-card">
                    <div class="hotel-image">
                        <img src="./images/golden.jpg" alt="Budget Hotel 1">
                    </div>
                    <div class="hotel-info">
                        <h4 class="hotel-name">Ephis place</h4>
                        <div class="hotel-rating">
                            <span class="rating">4.1/5</span>
                            <span class="reviews">1,500 reviews</span>
                        </div>
                        <p class="hotel-location"><strong>location</strong>HAwassa</p>
                        <p class="hotel-location">01, AWetu | 2.0 km from city center</p>
                        <p class="hotel-price">From 600 Birr</p>
                    </div>
                    <div class="hotel-cta">
                        <button class="cta-button">Book now</button>
                    </div>
                </div>
                <div class="hotel-card">
                    <div class="hotel-image">
                        <img src="./images/ethio hotel.jpg" alt="Budget Hotel 1">
                    </div>
                    <div class="hotel-info">
                        <h4 class="hotel-name">Yiganda Hotel - Bahir Dar</h4>
                        <div class="hotel-rating">
                            <span class="rating">4.1/5</span>
                            <span class="reviews">1,500 reviews</span>
                        </div>
                        <p class="hotel-location"><STrong>Location</STrong> BAHIRDARA</p>
                        <p class="hotel-location">321 O3,Abbaa Gadaa | 2.0 km from city center</p>
                        <p class="hotel-price">From 700</p>
                    </div>
                    <div class="hotel-cta">
                        <button class="cta-button">Book now</button>
                    </div>
                </div>
                <div class="hotel-card">
                    <div class="hotel-image">
                        <img src="./images/ethio hotel.jpg" alt="Budget Hotel 1">
                    </div>
                    <div class="hotel-info">
                        <h4 class="hotel-name">Fenet Hawassa Hotel</h4>
                        <div class="hotel-rating">
                            <span class="rating">4.1/5</span>
                            <span class="reviews">1,500 reviews</span>
                        </div>
                        <p class="hotel-location"> <strong>location</strong> Hawasaa</p>
                        <p class="hotel-location">321 O1, | 2.0 km from city center</p>
                        <p class="hotel-price">From 3500 Birr</p>
                    </div>
                    <div class="hotel-cta">
                        <button class="cta-button">Book now</button>
                    </div>
                </div>
                <div class="hotel-card">
                    <div class="hotel-image">
                        <img src="./images/for cover.jpg" alt="Budget Hotel 1">
                    </div>
                    <div class="hotel-info">
                        <h4 class="hotel-name">Haile Resort Hawassa</h4>
                        <div class="hotel-rating">
                            <span class="rating">4.1/5</span>
                            <span class="reviews">1,500 reviews</span>
                        </div>
                        <p class="hotel-location"> <strong>location</strong> Hawasaa</p>
                        <p class="hotel-location">321 Economy Lane, Suburbs | 2.0 km from city center</p>
                        <p class="hotel-price">From US$45</p>
                    </div>
                    <div class="hotel-cta">
                        <button class="cta-button">Book now</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="faq-section">
        <h3 class="faq-title">Frequently Asked Questions</h3>
        <div class="faq-item">
            <div class="faq-question" id="faq-1">
                <span class="question-text">How do I book a hotel on Imala.com?</span>
                <span class="toggle-arrow">&#9660;</span> <!-- Downward Arrow -->
            </div>
            <div class="faq-answer">
                <p>Here is a step-by-step guide on how to book a hotel...</p>
            </div>
        </div>
        <div class="faq-item">
            <div class="faq-question" id="faq-2">
                <span class="question-text">How to get cheap hotels on Imala.com?</span>
                <span class="toggle-arrow">&#9660;</span> <!-- Downward Arrow -->
            </div>
            <div class="faq-answer">
                <p>Tips on getting the best hotel deals...</p>
            </div>
        </div>
        <!-- Question 3 -->
        <div class="faq-item">
            <div class="faq-question">
                <span>Where can I find hotel deals on imala.com?</span>
                <button class="faq-toggle">&#10095;</button>
            </div>
            <div class="faq-answer">
                <p>Hotel deals are available on the "Deals" page on imala.com. You can also get exclusive discounts if
                    you're a
                    member of the loyalty program.</p>
            </div>
        </div>
        <!-- Question 4 -->
        <div class="faq-item">
            <div class="faq-question">
                <span>What is the way to get lower prices at hotels?</span>
                <button class="faq-toggle">&#10095;</button>
            </div>
            <div class="faq-answer">
                <p>Sign up for imala.com’s loyalty program to receive exclusive discounts and track seasonal sales and
                    promotions.</p>
            </div>
        </div>
        <!-- Question 5 -->
        <div class="faq-item">
            <div class="faq-question">
                <span>How many hotels are listed on imala.com?</span>
                <button class="faq-toggle">&#10095;</button>
            </div>
            <div class="faq-answer">
                <p>imala.com lists thousands of hotels across the globe, from budget-friendly options to luxurious
                    five-star
                    resorts.</p>
            </div>
        </div>
        <!-- Question 6 -->
        <div class="faq-item">
            <div class="faq-question">
                <span>Can I cancel or change my hotel reservation on imala.com?</span>
                <button class="faq-toggle">&#10095;</button>
            </div>
            <div class="faq-answer">
                <p>Yes, you can cancel or modify most reservations through the Imala.com website or app. However,
                    cancellation
                    policies vary by hotel.</p>
            </div>
        </div>
    </section>
    <?php
    include("footer.php");
    ?>
    <script src="JS/homepage-hotel.js"></script>
</body>
</html>