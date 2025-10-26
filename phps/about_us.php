<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>feedback</title>
    <style>
        body {
            margin: 0px;
            padding: 0px;
            overflow: auto;
        }

        footer {
            background-color: #1a1a1a;
            color: #fff;
            padding: 20px 0;
            text-align: left;
            width: 100%;
            margin-bottom: -210px;
            margin-top: 5px;

        }

        .footer-container {
            display: flex;
            justify-content: space-around;
            width: 100%;
            margin: 0 auto;
            padding: 20px;
        }

        .footer-section {
            flex: 1;
            margin: 10px;
            padding-left: 60px;
        }

        .footer-section h3 {
            font-size: 18px;
            margin-bottom: 15px;
            color: orangered;
        }

        .footer-section ul {
            list-style-type: none;
            padding: 0;
        }

        .footer-section ul li {
            margin-bottom: 10px;
        }

        .footer-section p {
            margin: 5px 0;
        }

        .footer-section .social-icons {
            margin-top: 10px;
        }

        .footer-section .social-icons a {
            margin-right: 10px;
        }

        .footer-section .social-icons img {
            width: 24px;
            height: 24px;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #444;
        }

        .footer-bottom p {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
            color: #e5e5e5;
        }

        .footer-bottom span {
            color: #e74c3c;
        }
    </style>
</head>

<body>
    <?php include('nav.php'); ?>
    <div style="margin-top:60px;background-color: whitesmoke; padding-left: 100px;padding-right: 100px; border-radius: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); width: 100%; padding:60px;">
        <h1 style="color: orangered; text-align: justify; margin-bottom: 30px;">ABOUT US</h1>



        <p>
            The Vehicle Rapid Response Hub is your one-stop solution for all vehicle-related emergencies. We understand the stress and inconvenience of unexpected breakdowns and accidents. That's why we've created a platform that connects you with reliable service providers, offering swift breakdown assistance, crane services, and even taxi bookings. Our commitment to transparency and user empowerment is reflected in our comprehensive shop listings, featuring both authorized and unauthorized providers, complete with user reviews and ratings. Whether you're facing a flat tire, need fuel delivery, or require vehicle recovery after an accident, we're here to ensure you get the help you need, when you need it. With our user-friendly interface and dedicated admin oversight, we strive to make every service experience seamless and efficient. Trust the Vehicle Rapid Response Hub to be your reliable partner on the road, providing peace of mind and ensuring your safety and convenience at all times.
        </p>



    </div>
    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h3>Our Services</h3>
                <ul>
                    <li>Mechanics</li>
                    <li>Car Checks</li>
                    <li>Oil and Brake Checks</li>
                    <li>Breakdown Services</li>
                    <li>Tire Change</li>
                    <li>Battery Change</li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Opening Hours</h3>
                <p>Mon - Fri: 7am - 10pm</p>
                <p>Sun: 7am - 3pm</p>
                <p>emergency service 24*7</p>

            </div>
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p>500 Terry Francine Street<br>San Francisco, CA 94158</p>
                <p>Tel: 123-456-7890</p>
                <p>info@mysite.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>VRR <span>HUB</span></p>
        </div>
    </footer>
    </div>
</body>

</html>