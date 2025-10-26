<?php

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            overflow: hidden;
            font-family: Arial, sans-serif;
            color: #333;
        }

        #home {
            height: 100vh;
            width: 100vw;
            background-color: black;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        #home_img {
            height: 800px;
            width: 1000px;
            margin: 90px;
            background-image: url('images/bb.jpg');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        #hh {
            border: 25px solid red;
            padding-top: 50px;
            color: white;
            width: 500px;
            text-align: center;
            padding-bottom: 10px;
            background-color: rgba(0, 0, 0, 0.6);
        }

        #home_ins {
            height: 200px;
            width: 900px;
            margin: 90px;
            display: flex;
            justify-content: space-around;
            align-items: center;
            opacity: 90%;
        }

        .home_1 {
            width: 200px;
            height: 200px;
            background-color: gainsboro;
            color: grey;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 5px;
            margin: 10px;
            text-align: center;
            padding: 10px;
            transition: all 0.3s ease;
        }

        .home_1:hover {
            background-color: white;
            color: black;
            transform: scale(1.05);
        }

        #com img {
            margin: 10px;
        }

        .section-container {
            height: 400px;
            width: 900px;
            display: flex;
            justify-content: space-evenly;
            align-items: center;
            flex-direction: column;
            margin: 20px 0;
        }

        .info-section {
            height: 400px;
            width: 900px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-direction: row;
        }

        .info-section section {
            height: 400px;
            width: 300px;
            display: flex;
            justify-content: space-around;
            align-items: center;
            flex-direction: column;
            text-align: center;
        }

        .info-section section ul {
            list-style-type: none;
            padding: 0;
        }
    </style>

</head>

<body>
    <?php include('nav.php'); ?>
    <div id="home">
        <div id="home_img">
            <div id="hh">
                <h1 id="hhh">YOUR TRUSTED <br> AUTOMOTIVE SERVICE</h1>
            </div>
            <div id="home_ins">
                <div class="home_1">
                    <h1>Skilled Technicians</h1>
                </div>
                <div class="home_1">
                    <h1>Reliable Solutions</h1>
                </div>
                <div class="home_1">
                    <h1>Fair & Transparent Services</h1>
                </div>
            </div>
        </div>
    </div>
    <div style="height: 100vh; width: 100vw; display: flex; justify-content: space-between; align-items: center; flex-direction: column;">
        <div class="section-container">
            <h1>Efficient and Effective Repairs</h1>
            <p style="text-align: justify;">
                Welcome to My Site! We are dedicated to providing top-notch vehicle repair and maintenance services to our local community. Our team of experts is committed to delivering exceptional results, ensuring your vehicle is back on the road in no time.
            </p>
        </div>
        <div id="com">
            <img src="image1.jpg" alt="Image 1">
            <img src="image2.jpg" alt="Image 2">
            <img src="image3.jpg" alt="Image 3">
            <img src="image4.jpg" alt="Image 4">
            <img src="image5.jpg" alt="Image 5">
        </div>
        <div class="section-container">
            <h1>Request a Service</h1>
            <button onclick="window.location.href='request.php'">Request</button>
        </div>
        <div class="info-section">
            <section>
                <p>OUR SERVICE</p>
                <ul>
                    <li>Breakdown Assistance</li>
                    <li>Fuel Delivery</li>
                    <li>Flat Tires</li>
                    <li>Tow Trucking</li>
                </ul>
            </section>
            <section>
                <p>OPENING HOURS</p>
                <p>Mon - Fri: 7am - 10pm<br>Sun: 7am - 3pm</p>
            </section>
            <section>
                <p>CONTACT US</p>
                <p>
                    500 Terry Francine Street<br>
                    San Francisco, CA 94158<br>
                    Tel: 123-456-7890<br>
                    info@mysite.com
                </p>
                <p>VR</p>
                <p>HUB</p>
            </section>
        </div>
    </div>
</body>

</html>
