<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("location: index.php");
    exit();
}
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: ../index.php");
    exit();
}
$conn = new mysqli("localhost", "root", "", "vrrh");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve available shops from the database
$shopResult = $conn->query("SELECT shop_id, shop_name FROM shopowners");

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    list($shop_id, $shop_name) = explode('|', $_POST['shop_id']);  
    $user_id = $_POST['username'];
    $rating_value = $_POST['rating'];
    $email = $_POST['email'];
    $comments = $_POST['feedback'];

    if ($rating_value && $email && $comments) {
        $sql = "INSERT INTO feedback (Username, shop_id, shop_name, rating_value, email, comments) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ssssss", $user_id, $shop_id, $shop_name, $rating_value, $email, $comments);
            $stmt->execute();
            echo "Feedback submitted successfully!";
            $stmt->close();
        } else {
            die("Statement preparation failed: " . $conn->error);
        }
    } else {
        echo "Please fill out all fields.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        .star {
            font-size: 2em;
            cursor: pointer;
        }

        .star.selected {
            color: gold;
        }

        .feedback-container {
            margin-top: 60px;
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            width: 100%;
        }

        .feedback-container h1 {
            color: #76abae;
            text-align: center;
            margin-bottom: 30px;
        }

        .star {
            color: #ccc;
        }

        .star.selected {
            color: gold;
        }

        footer {
            margin-top: 50px;
            background-color: #f8f9fa;
            padding: 40px 0;
            text-align: center;
        }

        .footer-bottom p {
            margin-top: 20px;
            color: #333;
        }

        .footer-bottom span {
            color: #76abae;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .feedback-container {
                padding: 30px;
                width: 90%;
            }

            footer .col-md-4 {
                text-align: center;
            }
        }

        @media (max-width: 576px) {
            .feedback-container {
                padding: 20px;
            }

            footer .col-md-4 {
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body>
    <?php include('nav.php'); ?>
    <div>
        <a href="../phps/userdash.php"> <img src="../images/left.png" style="width: 40px;height:40px;margin-left: 30px;margin-top: 30px;"></a>
    </div>
    <div class="container feedback-container">
        <h1>Feedback</h1>
        <form id="feedbackForm" method="POST" action="feedback.php">
            <div class="mb-3">
                <label for="shop" class="form-label">Select a Shop</label>
                <select name="shop_id" class="form-select" required>
                    <option value="" disabled selected>Select a shop</option>
                    <?php
                    if ($shopResult->num_rows > 0) {
                        while ($shop = $shopResult->fetch_assoc()) {
                            echo "<option value='" . $shop['shop_id'] . "|" . $shop['shop_name'] . "'>" . $shop['shop_name'] . "</option>";
                        }
                    } else {
                        echo "<option value=''>No shops available</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="feedback" class="form-label">Feedback</label>
                <textarea name="feedback" class="form-control" rows="5" placeholder="Enter your feedback" required></textarea>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <div class="mb-3">
                <label for="username" class="form-label">Username (optional)</label>
                <input type="text" name="username" class="form-control" placeholder="Enter your username">
            </div>

            <div class="mb-3">
                <label for="rating" class="form-label">Rating</label>
                <div class="rating">
                    <span class="star" data-value="1">&#9734;</span>
                    <span class="star" data-value="2">&#9734;</span>
                    <span class="star" data-value="3">&#9734;</span>
                    <span class="star" data-value="4">&#9734;</span>
                    <span class="star" data-value="5">&#9734;</span>
                </div>
                <input type="hidden" name="rating" id="ratingValue">
            </div>

            <button type="submit" class="btn btn-primary w-100">Submit Feedback</button>
        </form>
    </div>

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
                    <p>500 Terry Francine Street<br>San Francisco, CA 94158</p>
                    <p>Tel: 123-456-7890</p>
                    <p>info@mysite.com</p>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>VRR <span>HUB</span></p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS + Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

    <script>
        const stars = document.querySelectorAll('.star');
        const ratingInput = document.getElementById('ratingValue');

        stars.forEach(star => {
            star.addEventListener('click', () => {
                const rating = star.dataset.value;
                ratingInput.value = rating;  // Set the hidden input value

                stars.forEach(s => s.classList.remove('selected'));
                for (let i = 0; i < rating; i++) {
                    stars[i].classList.add('selected');
                }
            });
        });
    </script>
</body>

</html>
