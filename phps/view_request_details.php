<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("location: ../index.php");
    exit();
}
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../index.php");
    exit();
}
$host = 'localhost';
$db = 'vrrh';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$requestId = $_POST['request_id'];

// Fetch request details including shop name and location
$requestDetails = $conn->query("
    SELECT 
        service_requests.request_id AS request_id, 
        shopowners.service_type, 
        service_requests.created_at, 
        service_requests.status, 
        users.Username, 
        users.email, 
        feedback.comments, 
        shopowners.shop_name, 
        service_requests.response_time
    FROM service_requests 
    JOIN users ON service_requests.user_id = users.User_id
    LEFT JOIN feedback ON feedback.shop_id = service_requests.shop_id
    LEFT JOIN shopowners ON service_requests.shop_id = shopowners.shop_id
    WHERE service_requests.request_id = $requestId
");

// Fetch the result as an associative array
$request = $requestDetails->fetch_assoc();

// Define status details
$statusDetails = [
    'Pending' => 'The request has been submitted and is waiting to be processed.',
    'In Progress' => 'The service request is currently being worked on.',
    'Completed' => 'The service request has been completed successfully.',
    'Cancelled' => 'The service request has been cancelled.',
    'Rejected' => 'The service request has been rejected by the shop.',
];

// Check for the specific status and retrieve its details
$status = $request['status'];
$statusDescription = isset($statusDetails[$status]) ? $statusDetails[$status] : 'Status information not available.';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Details</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 20px;
            padding: 20px;
            background-color: #f7f9fc;
            color: #333;
            line-height: 1.6;
        }

        h1 {
            color: #34495e;
            text-align: center;
            font-size: 2.5em;
        }

        h2 {
            color: #2c3e50;
            font-size: 1.5em;
            margin-top: 30px;
        }

        p {
            font-size: 1.1em;
            margin: 15px 0;
        }

        .details-container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            margin: 30px auto;
            text-align: left;
        }

        .status {
            padding: 8px;
            border-radius: 5px;
            display: inline-block;
            font-weight: bold;
        }

        .status.Pending {
            background-color: #ffeb3b;
            color: #333;
        }

        .status.InProgress {
            background-color: #03a9f4;
            color: white;
        }

        .status.Completed {
            background-color: #4caf50;
            color: white;
        }

        .status.Cancelled {
            background-color: #f44336;
            color: white;
        }

        .status.Rejected {
            background-color: #9e9e9e;
            color: white;
        }

        button {
            padding: 12px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #45a049;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th,
        table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-transform: uppercase;
        }

        .shop-info {
            font-size: 1.2em;
            margin: 20px 0;
            display: flex;
            justify-content: space-between;
        }

        .shop-info div {
            padding: 10px;
            background-color: #ecf0f1;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            width: 48%;
        }

        .comments {
            margin-top: 30px;
            padding: 20px;
            background-color: #f2f2f2;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .shop-info {
                flex-direction: column;
            }

            .shop-info div {
                width: 100%;
                margin-bottom: 15px;
            }
        }

        .back-button {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-align: center;
        }

        .back-button:hover {
            background-color: #2980b9;
        }
    </style>
</head>

<body>

    <div class="details-container">
        <div style="display: flex;justify-content:flex-start;align-items:flex-start;flex-direction:row;margin-right:1000px;margin-top:10px;">
            <button class="back-button" onclick="goBack()">Go Back</button>
        </div>
        
        <h1>Request Details for Request #<?= $request['request_id'] ?></h1>

        <p><strong>Username:</strong> <?= $request['Username'] ?></p>
        <p><strong>Email:</strong> <?= $request['email'] ?></p>
        <p><strong>Service Type:</strong> <?= $request['service_type'] ?></p>
        <p><strong>Request Date:</strong> <?= $request['created_at'] ?></p>

        <!-- Display status with color coding -->
        <p><strong>Status:</strong> <span class="status <?= str_replace(' ', '', $status) ?>"><?= $status ?></span></p>
        <p><strong>Completed Time:</strong> <?= $request['response_time'] ? $request['response_time'] : 'N/A' ?>

            <!-- Shop Information -->
        <h2>Shop Information</h2>
        <div class="shop-info">
            <div>
                <strong>Shop Name:</strong> <?= $request['shop_name'] ? $request['shop_name'] : 'N/A' ?>
            </div>
        </div>

        <!-- Feedback or review -->
        <h2>Review</h2>
        <div class="comments">
            <?= $request['comments'] ? $request['comments'] : 'No review available.' ?>
        </div>
    </div>
    <script>
        function goBack() {
            window.history.back();
        }
    </script>
</body>

</html>