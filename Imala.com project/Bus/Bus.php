<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Search</title>
    <link rel="stylesheet" href="Bus.css">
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
                    <a href="../Hotels/Signup.php" class="register"><i class="fas fa-user-plus"></i> Register</a>
                    <a href="../Hotels/login.php" class="signin"><i class="fas fa-sign-in-alt"></i> Sign In</a>
                </div>
            </div>
            <button class="menu-toggle" id="menu-toggle">☰</button>
            <nav class="nav-bar">
                <a href="../Hotels/Homepage-hotels.php"><i class="fas fa-home"></i> Home</a>
                <a href="../Hotels/Homepage-hotels.php"><i class="fas fa-hotel"></i> Hotels</a>
                <a href="Bus.php"><i class="fas fa-bus"></i> Bus</a>
                <a href="../Hotels/About.php"><i class="fas fa-info-circle"></i> About us</a>
                <a href="#"><i class="fas fa-concierge-bell"></i> Our service</a>
                <a href="../Hotels/customer support.php"><i class="fas fa-envelope"></i> Contact</a>
            </nav>
        </div>
    </header> 
<section class="busHomePage">
        <div class="search-container">
            <h2>Browse search to view avaliable bus options</h2>
            <form id="search-form" method="post">
             <div class="form-group"> <fieldset>
                    <legend for="from">Leaving from *</legend>
                    <div class="origin-and-destination">
                        <select id="from" required>
                            <option value="">Departure</option>
                            <option value="Adama">Adama</option>
                            <option value="Aksum">Aksum</option>
                            <option value="Asosa">Asosa</option>
                            <option value="BahirDar">BahirDar</option>
                            <option value="Dessie">Dessie</option>
                            <option value="Dire_dawa">Dire dawa</option>
                            <option value="Finfinne">Finfinne</option>
                            <option value="gondar">Gondar</option>
                            <option value="harar">Harar</option>
                            <option value="Hawassa">Hawassa</option>
                            <option value="Jigjiga">Jigjiga</option>
                            <option value="Jimma">Jimma</option>
                            <option value="Mekele">Mekele</option>
                            <option value="Nekemte">Nekemte</option>
                           </select>
                    </div>
                </fieldset>

                    <fieldset>
                    <legend for="to">Destination *</legend>
                    <div class="origin-and-destination">
                    <select id="from" required>
                            <option value="">Destination</option>
                            <option value="Adama">Adama</option>
                            <option value="Aksum">Aksum</option>
                            <option value="Asosa">Asosa</option>
                            <option value="BahirDar">BahirDar</option>
                            <option value="Dessie">Dessie</option>
                            <option value="Dire_dawa">Dire dawa</option>
                            <option value="Finfinne">Finfinne</option>
                            <option value="gondar">Gondar</option>
                            <option value="harar">Harar</option>
                            <option value="Hawassa">Hawassa</option>
                            <option value="Jigjiga">Jigjiga</option>
                            <option value="Jimma">Jimma</option>
                            <option value="Mekele">Mekele</option>
                            <option value="Nekemte">Nekemte</option>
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
                <a href="AvailableBusOptions.php"><input type="button" class="btn-search" value="search"></a>
            </form>
        </div>
</section>
<script src="js/script.js"></script>
<script src="js/homepage-hotel.js"></script>
<?php
include("footer.php");
    ?>
</body>
</html>