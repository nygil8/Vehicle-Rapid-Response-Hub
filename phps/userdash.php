<?php
session_start();
$conn = new mysqli("localhost", "root", "", "vrrh");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user' || !isset($_SESSION['user_id'])) {
    header("location: index.php");
    exit();
}
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        /* Sidebar Styling */
        .sidebar {
            background-color: #03131A;
            min-height: 100vh;
            padding-top: 20px;
        }

        .sidebar .nav-link {
            color: #ffffff;
            font-weight: 500;
            transition: color 0.3s, background-color 0.3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #1c6e8c;
            color: #ffffff;
        }

        .sidebar .sidebar-heading {
            padding: 1rem;
            font-size: 1.2rem;
            font-weight: bold;
            color: #ffcc80;
        }

        /* Main Content Styling */
        .main-content {
            padding: 30px;
            background-color: #ffffff;
        }

        .main-content h1 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #333;
        }

        .main-content .card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .main-content .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        /* Logout Button */
        #logout-btn {
            background-color: #ff4d4d;
            color: #fff;
            font-weight: 600;
            transition: background-color 0.3s, transform 0.3s, box-shadow 0.3s;
        }

        #logout-btn:hover {
            background-color: #e60000;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
            transform: scale(1.05);
        }
    </style>
</head>

<body>

    <!-- Header -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand mx-auto text-uppercase" href="#">VRR Hub</a>
            <span class="text-white">#1 Automotive Online Service</span>
        </div>
    </nav>

    <!-- Layout -->
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
                <div class="position-sticky">
                    <div class="sidebar-heading">User Dashboard</div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" data-target="home" href="home.php">
                                <i class="fas fa-home"></i> Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-target="service" href="service.php">
                                <i class="fas fa-car"></i> Our Service
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-target="taxi_service" href="taxi_service.php">
                                <i class="fas fa-taxi"></i> Taxi Service
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-target="request2" href="request2.php">
                                <i class="fas fa-clipboard-list"></i> Service Request
                            </a>

                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-target="profile" href="profile.php">
                                <i class="fas fa-user"></i> Profile
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-target="feedback" href="feedback.php">
                                <i class="fas fa-comment-dots"></i> Service Feedback
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-target="contact" href="contact.php">
                                <i class="fas fa-phone"></i> Contact Us
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="logout-btn" href="logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main id="content-container" class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <h1>Welcome to VRR Hub!</h1>
                <p>Explore our services and track your service requests here.</p>
                <!-- Cards for content (example of future dynamic content) -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Service Status</h5>
                                <p class="card-text">Track the status of your service requests here.</p>
                                <a href="../request/request_Status.php" class="btn btn-primary load-content-btn" data-target="request_status">Check Status</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Pending Requests</h5>
                                <p class="card-text">View your pending requests that are awaiting confirmation.</p>
                                <a href="../request/pending.php" class="btn btn-primary load-content-btn" data-target="pending">View Pending</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Completed Services</h5>
                                <p class="card-text">Check services that have been successfully completed.</p>
                                <a href="../request/completed.php" class="btn btn-primary load-content-btn" data-target="completed">View Completed</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Cancelled Services</h5>
                                <p class="card-text">Check services that have been Cancelled.</p>
                                <a href="../request/cancelled.php" class="btn btn-primary load-content-btn" data-target="completed">View Cancelled</a>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap 5 JS + Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function() {
            const contentContainer = $('#content-container');
            const cache = {};
            let isLoading = false;

            // Function to load content dynamically
            function loadContent(target) {
                if (isLoading) return;

                isLoading = true;
                let url;

                // Determine the URL to load based on the target
                url = `${target}.php`;

                // Check if the content is already cached
                if (cache[target]) {
                    contentContainer.fadeOut(200, function() {
                        contentContainer.html(cache[target]).fadeIn(200);
                        isLoading = false;
                    });
                } else {
                    $.ajax({
                        url: url,
                        method: 'GET',
                        beforeSend: function() {
                            contentContainer.fadeOut(200);
                        },
                        success: function(data) {
                            cache[target] = data;
                            contentContainer.html(data).fadeIn(200);
                        },
                        error: function(xhr, status, error) {
                            console.error('Error loading content:', error);
                            contentContainer.html('<p>Sorry, an error occurred while loading the content.</p>').fadeIn(200);
                        },
                        complete: function() {
                            isLoading = false;
                        }
                    });
                }
            }

            // Handle sidebar and main content button clicks
            $('.nav-link, .load-content-btn').on('click', function(e) {
                e.preventDefault();
                const target = $(this).data('target');

                // Remove active class from all nav links
                $('.nav-link').removeClass('active');
                $(this).addClass('active');

                // Load the content for the clicked link
                loadContent(target);
            });

            // Load the home page by default
            loadContent('home');
        });
    </script>

</body>

</html>