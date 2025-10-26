<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SERVICES</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url("../images/bf.jpg");
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
            color: #333;
        }

        .services-title {
            text-align: center;
            margin: 40px 0;
            font-size: 40px;
            font-weight: bold;
            color: orangered;
        }

        .box {
            background-color: #f8f9fa;
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            cursor: pointer;
        }

        .box:hover {
            transform: scale(1.05);
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.2);
        }

        .dig {
            font-size: 30px;
            color: orangered;
        }

        .request-container {
            background-color: #fff;
            color: #282828;
            padding: 40px;
            margin: 40px auto;
            border-radius: 20px;
            text-align: center;
        }

        .request-container button {
            border-radius: 15px;
            padding: 10px 30px;
            font-size: 18px;
            background-color: orangered;
            border: none;
            color: #fff;
            transition: all 0.3s ease;
        }

        .request-container button:hover {
            background-color: #c0392b;
            box-shadow: 0px 3px 6px rgba(0, 0, 0, 0.3);
        }

        footer {
            background-color: #1a1a1a;
            color: #fff;
            padding: 40px 0;
        }

        footer h3 {
            color: orangered;
        }

        .footer-bottom {
            text-align: center;
            padding: 10px;
            border-top: 1px solid #444;
        }

        /* Modal styles */
        .modal-header h5 {
            font-weight: bold;
            color: orangered;
        }

        .modal-footer button {
            background-color: orangered;
            color: #fff;
            border: none;
        }

        .modal-footer button:hover {
            background-color: #c0392b;
        }

        .back-button {
            position: fixed;
            top: 20px;
            left: 20px;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .back-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <?php include('nav.php'); ?>
    <button class="back-button" onclick="goBack()">go Back</button>
    <!-- Services Title -->
    <div class="container text-center services-title">
        <h1>OUR SERVICES</h1>
    </div>

    <!-- Services Section -->
    <div class="container">
        <div class="row g-4">
            <!-- Service Boxes -->
            <div class="col-md-5">
                <div class="box mb-4" data-bs-toggle="modal" data-bs-target="#serviceModal" data-service="Breakdown Assistance">
                    <p class="dig">01</p>
                    <h2>Breakdown Assistance</h2>
                    <p>Got car trouble? Don't worry! Our breakdown service will come to your rescue.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="box mb-5" data-bs-toggle="modal" data-bs-target="#serviceModal" data-service="Flat Tyres">
                    <p class="dig">02</p>
                    <h2>Flat Tyres</h2>
                    <p>Flat tire? No problem! Our team will fix your flat tire or replace it right away.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="box mb-4" data-bs-toggle="modal" data-bs-target="#serviceModal" data-service="Fuel Delivery">
                    <p class="dig">03</p>
                    <h2>Fuel Delivery</h2>
                    <p>Ran out of gas? Our fuel delivery service will bring gas right to you.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="box mb-4" data-bs-toggle="modal" data-bs-target="#serviceModal" name="Tow_Trucking" data-service="Tow Trucking">
                    <p class="dig">04</p>
                    <h2>Tow Trucking</h2>
                    <p>Accident or breakdown? Don't panic! Our tow truck will arrive fast to help.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="box mb-4" data-bs-toggle="modal" data-bs-target="#serviceModal" name="Taxi_Services" data-service="Taxi Services">
                    <p class="dig">05</p>
                    <h2>Taxi Services</h2>
                    <p>Need a ride? Our taxi service will take you anywhere you want to go.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="box mb-4" data-bs-toggle="modal" data-bs-target="#serviceModal" name="Tow_Trucking" data-service="Engine Repairs">
                    <p class="dig">06</p>
                    <h2>Engine Repairs</h2>
                    <p>Is your car's engine acting up? Our expert team can fix it quickly and efficiently.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container request-container my-5">
        <h1>Need one of these services? Just give us a click to request.</h1>
        <a href="../phps/request2.php" class="btn btn-danger btn-lg mt-3">Request Service</a>
    </div>

    <div class="modal fade" id="serviceModal" tabindex="-1" aria-labelledby="serviceModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="serviceModalLabel">Service Title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Service description goes here.</p>
                </div>
                <div class="modal-footer">
                    <a href="request2.php"><button type="button" class="btn btn-danger" data-bs-dismiss="modal">Request Service</button></a>
                    
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('serviceModal').addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            const service = button.getAttribute('data-service');

            const modalTitle = document.querySelector('.modal-title');
            const modalBody = document.querySelector('.modal-body p');
            const viewShopsLink = document.getElementById('viewShopsLink');

            // Update modal title and body content
            modalTitle.textContent = service;
            modalBody.textContent = `Details for ${service} service will go here.`;

            // Update the "View Shops" link with the selected service as a query parameter
            viewShopsLink.href = `uaushops.php?service=${encodeURIComponent(service)}`;
        });
    </script>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h3>Our Services</h3>
                    <ul class="list-unstyled">
                        <li>Mechanics</li>
                        <li>Car Checks</li>
                        <li>Oil and Brake Checks</li>
                        <li>Breakdown Services</li>
                        <li>Tire Change</li>
                        <li>Battery Change</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h3>Opening Hours</h3>
                    <p>Mon - Fri: 7am - 10pm</p>
                    <p>Sun: 7am - 3pm</p>
                    <p>Emergency service 24/7</p>
                </div>
                <div class="col-md-4">
                    <h3>Contact Us</h3>
                    <p>VRR Hub, San Francisco, CA 94158</p>
                    <p>Tel: 628-234-4286</p>
                    <p>Email: vrrhub@gmail.com</p>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>VRR <span>HUB</span></p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS + Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const service = document.getElementById('service');

        const serviceModal = document.getElementById('serviceModal');
        serviceModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            const service = button.getAttribute('data-service');
            const modalTitle = serviceModal.querySelector('.modal-title');
            const modalBody = serviceModal.querySelector('.modal-body p');

            modalTitle.textContent = service;
            modalBody.textContent = `Details for ${service} service will go here.`;
        });

        function goBack() {
            window.history.back();
        }
    </script>
</body>

</html>