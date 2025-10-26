<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - VRR Hub</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f4f4f4;
            color: #333;
        }

        /* Hero Section */
        #home_img {
            height: 500px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            flex-direction: column;
            opacity: 0;
            animation: fadeIn 1.5s forwards ease-in-out;
        }

        #img_home {
            width: 150px;
            height: 150px;
            margin-top: 20px;
        }

        #home_img h1 {
            font-size: 48px;
            color: #e74c3c;
            font-weight: 700;
            background-color: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            animation: zoomIn 1.5s ease-in-out forwards;
        }

        /* Service Cards Animation */
        .card {
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }

        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        /* Buttons Animation */
        .btn-outline-danger {
            transition: background-color 0.3s ease-in-out, color 0.3s ease-in-out;
        }

        .btn-outline-danger:hover {
            background-color: #e74c3c;
            color: #fff;
        }

        /* Modal Animation */
        .modal.fade .modal-dialog {
            transform: translateY(-50px);
            transition: transform 0.3s ease-in-out;
        }

        .modal.show .modal-dialog {
            transform: translateY(0);
        }

        /* Promo Section */
        .promo-section {
            background-color: #333;
            color: #fff;
            padding: 50px 20px;
            text-align: center;
            opacity: 0;
            animation: fadeIn 1.5s forwards ease-in-out;
            animation-delay: 1s;
        }

        .promo-section h1 {
            font-size: 36px;
            color: #e74c3c;
        }

        .promo-section p {
            font-size: 18px;
            color: #ccc;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        /* Brands Section */
        .imgcar {
            width: 120px;
            height: 120px;
            margin: 0 10px;
            opacity: 0;
            animation: slideInFromBottom 1.5s forwards ease-in-out;
        }

        /* Footer */
        footer {
            background-color: #1a1a1a;
            color: #fff;
            padding: 45px 0;
        }

        .footer-bottom p {
            font-size: 20px;
            color: #e5e5e5;
        }

        .footer-bottom span {
            color: #e74c3c;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes zoomIn {
            0% {
                transform: scale(0.5);
            }

            100% {
                transform: scale(1);
            }
        }

        @keyframes slideInFromBottom {
            0% {
                transform: translateY(50px);
                opacity: 0;
            }

            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* FAQ section */
        .faq-section {
            background-color: #f4f4f4;
            padding: 50px 20px;
        }

        .faq-section h2 {
            font-size: 32px;
            font-weight: 700;
            color: #e74c3c;
            margin-bottom: 30px;
        }

        .accordion-button:not(.collapsed) {
            color: #e74c3c;
            background-color: #f8f9fa;
        }

        /* Testimonials */
        .testimonial {
            padding: 30px;
            background-color: #fff;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .testimonial h5 {
            color: #e74c3c;
        }

        .testimonial p {
            color: #777;
        }

        .testimonial img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
        }

        /* Map */
        .map-container {
            width: 100%;
            height: 400px;
            background-color: #f4f4f4;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a href="../phps/userdash.php">
                <img src="../images/go-back.png" style="width: 40px; height: 40px; margin-right: 20px; margin-left: -20px;">
            </a>
            <a class="navbar-brand" href="#">VRR HUB</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="home.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="service.php">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about_us.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home_img">
        <h1>YOUR TRUSTED AUTOMOTIVE SERVICE</h1>
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4">
                    <div class="home_1">
                        <h4>Skilled Technicians</h4>
                        <div style="display: flex;justify-content:center">
                            <img src="../images/abilities.png" id="img_home" alt="Skilled Technicians">
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="home_1">
                        <h4>Reliable Solutions</h4>
                        <div style="display: flex;justify-content:center;">
                            <img src="../images/empowerment.png" id="img_home" alt="Reliable Solutions">
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="home_1">
                        <h4>Fair & Transparent Services</h4>
                        <div style="display: flex;flex-direction: row;">
                            <img src="../images/fair.png" id="img_home" alt="Fair & Transparent Services">
                            <img src="../images/search.png" id="img_home" alt="Fair & Transparent Services">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Service Section -->
    <div class="container my-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm" data-bs-toggle="modal" data-bs-target="#serviceModal" data-service="Breakdown Assistance" data-service-description="Our breakdown service will come to your rescue, anytime, anywhere.">
                    <div class="card-body text-center">
                        <p class="card-title display-6 text-danger">01</p>
                        <h5 class="card-title text-dark">Breakdown Assistance</h5>
                        <p class="card-text">Get reliable help for breakdowns.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm" data-bs-toggle="modal" data-bs-target="#serviceModal" data-service="Fuel Delivery" data-service-description="We deliver fuel to you if you run out. Quick and easy.">
                    <div class="card-body text-center">
                        <p class="card-title display-6 text-danger">02</p>
                        <h5 class="card-title text-dark">Fuel Delivery</h5>
                        <p class="card-text">Never get stranded without fuel again.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm" data-bs-toggle="modal" data-bs-target="#serviceModal" data-service="Tow Truck Service" data-service-description="Our tow trucks will get your vehicle to the nearest safe location.">
                    <div class="card-body text-center">
                        <p class="card-title display-6 text-danger">03</p>
                        <h5 class="card-title text-dark">Tow Truck Service</h5>
                        <p class="card-text">Fast and safe vehicle towing.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- About Us Section -->
<section id="about-us" class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2>About Us</h2>
                <p>
                    At VRR Hub, we are dedicated to providing reliable and affordable automotive services. With a team of experienced professionals, 
                    we aim to ensure your vehicle is always in the best hands. Our commitment to quality and transparency sets us apart from the competition.
                </p>
                <p>
                    Whether you need emergency breakdown assistance, fuel delivery, or towing services, we’ve got you covered 24/7. Your trust is our priority.
                </p>
            </div>
            <div class="col-md-6 text-center">
                <img src="../images/about_us.jpg" alt="About Us" class="img-fluid rounded">
            </div>
        </div>
    </div>
</section>

<!-- Contact Us Section -->
<section id="contact" class="py-5">
    <div class="container">
        <h2 class="text-center mb-4">Contact Us</h2>
        <div class="row">
            <div class="col-md-6">
                <h5>Get in Touch</h5>
                <p>If you have any questions or need assistance, feel free to contact us.</p>
                <p><strong>Email:</strong> support@vrrhub.com</p>
                <p><strong>Phone:</strong> +1 (234) 567-890</p>
                <p><strong>Address:</strong>anywhere you needs</p>
            </div>
        </div>
    </div>
</section>
   

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row text-center">
                <div class="col-md-6 footer-bottom">
                    <p>&copy; 2024 VRR Hub. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 footer-bottom">
                    <p>Developed by <span>Nygil Binoy</span></p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Service Modal -->
    <div class="modal fade" id="serviceModal" tabindex="-1" aria-labelledby="serviceModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="serviceModalLabel">Service Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h3 id="modalServiceTitle"></h3>
                    <p id="modalServiceDescription"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-danger">Request Service</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Script for Modal -->
    <script>
        const serviceModal = document.getElementById('serviceModal');
        serviceModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            const service = button.getAttribute('data-service');
            const serviceDescription = button.getAttribute('data-service-description');
            const modalTitle = serviceModal.querySelector('.modal-title');
            const modalBodyTitle = serviceModal.querySelector('#modalServiceTitle');
            const modalBodyDescription = serviceModal.querySelector('#modalServiceDescription');

            modalBodyTitle.textContent = service;
            modalBodyDescription.textContent = serviceDescription;
        });
    </script>

</body>

</html>
