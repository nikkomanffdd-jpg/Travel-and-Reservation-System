<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available bus</title>
    <link rel="stylesheet" href="css/checkBusAvailability.css">
</head>

<body>
    <?php
    include("header.php");
    ?>
    <section class="busavailability-and-userinfo">
        <section class="bus-availability">
            <h1 class="bus-avaliable-head">The available bus option you get is here!</h1>
            <div class="busInfo">
                <div><span>Bus Name:</span></div>
                <div><span>Abay Bus</div>
            </div>
            <div class="busInfo">
                <div><span>Bus Id:</span></div>
                <div><span>1232</span></div>
            </div>
            <div class="busInfo">
                <div><span>Available Seat:</span></div>
                <div><span>22/60</span></div>
            </div>
            <div class="busInfo">
                <div><span>Arrival Time:</span></div>
                <div><span>2:00am</span></div>
            </div>
            <div class="busInfo">
                <div><span>Price:</span></div>
                <div><span>2:00am</span></div>
            </div>
            <button class="book-bttn">Book Now</button>
        </section>

        <section class="user-info">
            <form action="">
                <h1 class="passenger-info-description">Enter your information here!</h1>
                <table class="passenger-book-info">
                    <tr>
                        <td><span>Passenger Name: </span></td>
                        <td><input type="text" id="passenger-name" placeholder="your name"></td>
                    </tr>
                    <tr>
                        <td><span>Passenger Username: </span></td>
                        <td><input type="text" id="passenger-username" placeholder="username"></td>
                    </tr>
                    <tr>
                        <td><span>Passenger Email: </span></td>
                        <td><input type="email" id="passenger-email" placeholder="Email Address"></td>
                    </tr>
                    <tr>
                        <td><span>Password:</span></td>
                        <td><input type="password" id="passenger-password" placeholder="password"></td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: center;"><button class="confirm-bttn" id="book-now">Confirm</button></td>
                    </tr>
                </table>
            </form>
        </section>
    </section>
    <?php
    include("footer.php");
    ?>
</body>

</html>