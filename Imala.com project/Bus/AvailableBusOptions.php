<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>options</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .bus-container{
            padding: 10px;
            display: flex;
            margin: 0 auto;
            flex-direction: column;
            width: 95%;
            background-color: #f8f8ff;
        }
        .bus-options{
            display: flex;
            column-gap: 20px;
            margin: 0;
            padding: 0;
        }
        .bus-card{
            margin-top: 40px;
            width: 30%;
        }
        .bus-card img {
        transition: 0.4s ease-in-out;
        border-radius: 10px;
    }
    .bus-card img:hover {
    transform: translateY(-10px) scale(1.1);
    }
    .about-bus{
        font-size: 20px;
        color: #1e3a5f;
        text-transform: capitalize;
        font-family: Verdana, Geneva, Tahoma, sans-serif;
        width: 35%;
        padding: 0;
        margin-top: 20px;
    }
    .about-bus h1{
        color: blue;
        font-size: 20px;
    }
    .about-bus p{
        font-size: 13px;
    }
    .about-bus span{
        color: blue;
    }
    .book-now{
        width: 30%;
        margin-top: 40px;
    }
    .book-now span{
        color: blue;
    }
    .book-now input{
        padding: 10px;
        font-size: 20px;
        background-color: #1e3a5f;
        color: white;
        border-radius: 10px;
        cursor: pointer;
        transition: 0.4s ease-in-out;
         &:hover{
            transition: 0.3s;
            background-color: orange;
        } 
    }
        /* Media Queries */
        @media (max-width: 992px) { /* Adjust breakpoint as needed */
            .bus-card {
                width: calc(50% - 20px);/* Two cards per row on medium screens */
            }
        }

        @media (max-width: 768px) { /* Adjust breakpoint as needed */
            .bus-card {
                width: 100%; /* One card per row on small screens */
                margin-top: 15px;
            }

            .bus-options {
                flex-direction: column; /* Stack cards vertically */
            }

            .bus-card img:hover {
                transform: translateY(-5px) scale(1.02); /* Reduced hover effect */
            }
            .book-now{
                width: 100%;
                margin-top: -20px;
                margin-bottom: 50px;
            }
            .book-now input {
                padding: 12px 20px; /* Adjusted padding */
                font-size: 0.9rem; /* Use relative units */
            }
            .about-bus{
                width: 100%;
                margin-top: 0;
            }
        }
    </style>
</head>
<body>
<?php
include("header.php");
    ?>
<section class="bus-container">
    <div class="bus-options">
        <div class="bus-card">
            <img src="busGallery/AbayBus.jpg" alt="">
        </div>
        <div class="about-bus">
            <h1>abay bus</h1>
            <p>Abay bus provide various bus trips, allowing passengers to compare prices and check schedules for their travel needs.</p>
            <p>Browse an abay bus to travel from*</p>
            <p><span>Adama </span><i class="fas fa-exchange-alt"></i><span> Finfinne</span></p>
            <p><span>Adama </span><i class="fas fa-exchange-alt"></i><span> Hawassa</span></p>
        </div>
        <div class="book-now">
            <h2>Enjoy <span>best journey</span>with Abay bus</h2>
            <a href="AbayBus.php"><input type="button" value="check availability"></a>
        </div>
    </div><hr>

    <div class="bus-options">
        <div class="bus-card">
            <img src="busGallery/Africa-bus.jpg" alt="">
        </div>
        <div class="about-bus">
            <h1>Africa bus</h1>
            <p>Africa bus provide various bus trips, allowing passengers to compare prices and check schedules for their travel needs.</p>
            <p>Browse an abay bus to travel from*</p>
            <p><span>Adama </span><i class="fas fa-exchange-alt"></i><span> Finfinne</span></p>
            <p><span>Adama </span><i class="fas fa-exchange-alt"></i><span> Dire Dawa</span></p>
            <p><span>Adama </span><i class="fas fa-exchange-alt"></i><span> Jigjiga</span></p>
        </div>
        <div class="book-now">
            <h2>Enjoy easy trip with <span>Africa bus</span></h2>
            <a href="AfricaBus.php"><input type="button" value="check availability"></a>
        </div>
    </div><hr>

    <div class="bus-options">
        <div class="bus-card">
            <img src="busGallery/Bunna-bus.jpg" alt="">
        </div>
        <div class="about-bus">
            <h1>Bunna bus</h1>
            <p>Bunna bus provide various bus trips, allowing passengers to compare prices and check schedules for their travel needs.</p>
            <p>Browse an abay bus to travel from*</p>
            <p><span>Finfinne </span><i class="fas fa-exchange-alt"></i><span> Adama</span></p>
        </div>
        <div class="book-now">
            <h2>Easy trip by <span>Bunna</span> bus</h2>
            <a href="BunnaBus.php"><input type="button" value="check availability"></a>
        </div>
    </div><hr>

    <div class="bus-options">
        <div class="bus-card">
            <img src="busGallery/Ethio-bus.jpg" alt="">
        </div>
        <div class="about-bus">
            <h1>ethio bus</h1>
            <p>Ethio bus provide various bus trips, allowing passengers to compare prices and check schedules for their travel needs.</p>
            <p>Browse an ethio bus to travel from*</p>
            <p><span>Finfinne </span><i class="fas fa-exchange-alt"></i><span> Adama</span></p>
            <p><span>Finfinne </span><i class="fas fa-exchange-alt"></i><span> Dessie</span></p>
        </div>
        <div class="book-now">
            <h2>Easy trip by <span>Ethio bus</span></h2>
            <a href="EthioBus.php"><input type="button" value="check availability"></a>
        </div>
    </div><hr>

    <div class="bus-options">
        <div class="bus-card">
            <img src="busGallery/Golden-bus.jpg" alt="">
        </div>
        <div class="about-bus">
            <h1>golden bus</h1>
            <p>Golden bus provide various bus trips, allowing passengers to compare prices and check schedules for their travel needs.</p>
            <p>Browse an Golden bus to travel from*</p>
            <p><span>Jigjiga </span><i class="fas fa-exchange-alt"></i><span> Harar</span></p>
            <p><span>Adama </span><i class="fas fa-exchange-alt"></i><span> Dire Dawa</span></p>
            <p><span>Adama </span><i class="fas fa-exchange-alt"></i><span> Jigjiga</span></p>
        </div>
        <div class="book-now">
            <h2>enjoy Easy trip with <span>Golden bus</span></h2>
            <a href="GoldenBus.php"><input type="button" value="check availability"></a>
        </div>
    </div><hr>

    <div class="bus-options">
        <div class="bus-card">
            <img src="busGallery/Habesha-bus.jpg" alt="">
        </div>
        <div class="about-bus">
            <h1>habesha bus</h1>
            <p>Habesha bus provide various bus trips, allowing passengers to compare prices and check schedules for their travel needs.</p>
            <p>Browse habesha bus to travel from*</p>
            <p><span>Finfinne </span><i class="fas fa-exchange-alt"></i><span> Aksum</span></p>
            <p><span>Finfinne </span><i class="fas fa-exchange-alt"></i><span> Gondar</span></p>
        </div>
        <div class="book-now">
            <h2>Enjoy best journey with <span>Habesha bus</span></h2>
            <a href="HabeshaBus.php"><input type="button" value="check availability"></a>
        </div>
    </div><hr>

    <div class="bus-options">
        <div class="bus-card">
            <img src="busGallery/Odaa-bus.jpg" alt="">
        </div>
        <div class="about-bus">
            <h1>oda bus</h1>
            <p>browse an oda bus to travel from*</p>
            <p><span>Finfinne </span><i class="fas fa-exchange-alt"></i><span> Nekemte</span>
            <p><span>Finfinne </span><i class="fas fa-exchange-alt"></i><span> Jimma</span>
            <p><span>Finfinne </span><i class="fas fa-exchange-alt"></i><span> Asosa</span>
        </div>
        <div class="book-now">
            <h2>Enjoy easy and best journey with <span>Oda bus</span></h2>
            <a href="OdaBus.php"><input type="button" value="check availability"></a>
        </div>
    </div><hr>

    <div class="bus-options">
        <div class="bus-card">
            <img src="busGallery/Selam-bus.jpg" alt="">
        </div>
        <div class="about-bus">
            <h1>Selam bus</h1>
            <p>Selam bus provide various bus trips, allowing passengers to compare prices and check schedules for their travel needs.</p>
            <p>Browse selam bus to travel from*</p>
            <p><span>Finfinne </span><i class="fas fa-exchange-alt"></i><span> Mekele</span></p>
            <p><span>Finfinne </span><i class="fas fa-exchange-alt"></i><span> Bahirdar</span></p>
        </div>
        <div class="book-now">
            <h2>Enjoy easy trip with <span>selam bus</span></h2>
            <a href="SelamBus.php"><input type="button" value="check availability"></a>
        </div>
    </div><hr>

    <div class="bus-options">
        <div class="bus-card">
            <img src="busGallery/Zemen-bus.jpg" alt="">
        </div>
        <div class="about-bus">
            <h1>Zemen bus</h1>
            <p>Zemen bus provide various bus trips, allowing passengers to compare prices and check schedules for their travel needs.</p>
            <p>Browse Zemen bus to travel from*</p>
            <p><span>Finfinne </span><i class="fas fa-exchange-alt"></i><span> Hawassa</span></p>
            <p><span>Finfinne </span><i class="fas fa-exchange-alt"></i><span> Bahirdar</span></p>
        </div>
        <div class="book-now">
            <h2>Enjoy best journey with <span>Zemen bus</span></h2>
            <a href="ZemenBus.php"><input type="button" value="check availability"></a>
        </div>
    </div><hr>
    </section>
    <?php
include("footer.php");
    ?>
</body>
</html>