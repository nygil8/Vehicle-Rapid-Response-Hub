<?php
session_start();

// Ensure the user is logged in as a shop owner
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'shop' || !isset($_SESSION['shop_id'])) {
    header("Location: ../index.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "vrrh");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve shop_id and shop_name from session
$shop_id = $_SESSION['shop_id'];
$shop_name = $_SESSION['shop_username'];
$user_name = $_SESSION['shop_username'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = $conn->real_escape_string(trim($_POST['message']));
    $created_at = date('Y-m-d H:i:s');

    if (empty($message)) {
        echo "<p style='color: red; text-align: center;'>Message field is required.</p>";
    } else {
        // Updated SQL to match the inquiries table structure
        $sql = "INSERT INTO inquiries (shop_id, user_name, shop_name, subject, created_at) VALUES (?, ?, ?, ?, ?)";

        // Prepare and execute the statement
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("issss", $shop_id, $user_name, $shop_name, $message, $created_at);

            if ($stmt->execute()) {
                echo "<p style='color: lightgreen; text-align: center;'>Inquiry submitted successfully.</p>";
            } else {
                echo "<p style='color: red; text-align: center;'>Error: " . $stmt->error . "</p>";
            }

            // Close the statement
            $stmt->close();
        } else {
            echo "<p style='color: red; text-align: center;'>Error: Could not prepare statement.</p>";
        }
    }
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Shop Owner</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121212;
            color: #ffffff;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 700px;
            padding: 30px;
            background-color: #1e1e1e;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
            border-radius: 10px;
        }

        .contact_text {
            text-align: center;
            margin-bottom: 20px;
            color: white;
        }

        .form-control {
            background-color: #333333;
            border: none;
            border-radius: 5px;
            color: #ffffff;
        }

        .form-control::placeholder {
            color: #cccccc;
        }

        .send_bt {
            text-align: center;
            margin-top: 20px;
        }

        .send_bt input[type="submit"] {
            padding: 12px 30px;
            background-color: #6200ea;
            color: #ffffff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .send_bt input[type="submit"]:hover {
            background-color: #3700b3;
        }
    </style>
</head>

<body>

    <div>
        <a href="../phps/shopdash.php" aria-label="Go back to Shop Dashboard">
            <img src="../images/left-arrow.png" style="width:40px;height:40px;" alt="Back">
        </a>
    </div>
    <div class="container">
        <h1 class="contact_text">Shop Owner Contact</h1>
        <form method="POST" action="">
            <div class="mb-3">
                <textarea class="form-control" placeholder="Your Message" rows="5" id="message" name="message" required></textarea>
            </div>
            <div class="send_bt">
                <input type="submit" value="SEND">
            </div>
        </form>
    </div>


</body>

</html>