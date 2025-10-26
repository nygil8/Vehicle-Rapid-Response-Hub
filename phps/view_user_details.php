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

// Get user ID from the URL
$user_id = $_POST['user_id'];

// Fetch user details
$userDetails = $conn->query("
    SELECT Username, email, role ,mobile_no,password
    FROM users 
    WHERE User_id = $user_id
");

// Fetch user requests
$userRequests = $conn->query("
    SELECT service_requests.request_id, shopowners.service_type, service_requests.status, service_requests.created_at, shopowners.shop_name 
    FROM service_requests
    LEFT JOIN shopowners ON service_requests.shop_id = shopowners.shop_id
    WHERE service_requests.user_id = $user_id
");


// Fetch the result as an associative array
$user = $userDetails->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details</title>
    <style>
        /* Basic styling */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f9fc;
            color: #333;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h1 {
            text-align: center;
            color: #34495e;
            margin-bottom: 30px;
            font-size: 2.2em;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            background-color: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border-radius: 6px;
            overflow: hidden;
        }

        table thead {
            background-color: #2c3e50;
            color: #fff;
        }

        table th, table td {
            padding: 15px;
            text-align: left;
            font-size: 1em;
        }

        table th {
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        table tbody tr {
            transition: background-color 0.2s ease-in-out;
        }

        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tbody tr:hover {
            background-color: #ecf0f1;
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
<div style="display: flex;justify-content:flex-start;align-items:flex-start;flex-direction:row;margin-right:1000px;margin-top:10px;">
      <button class="back-button" onclick="goBack()">Go Back</button>
      </div>
    <div class="container">
        <h1>User Details for <?= $user['Username'] ?></h1>
        <p><strong>Username:</strong> <?= $user['Username'] ?></p>
        <p><strong>Email:</strong> <?= $user['email'] ?></p>
        <p><strong>Role:</strong> <?= ucfirst($user['role']) ?></p>
        <p><strong>Mobile:</strong> <?= $user['mobile_no'] ?></p>
        <p><strong>Password:</strong> <?= ucfirst($user['password']) ?></p>

        <h2>User Requests</h2>
        <table>
            <thead>
                <tr>
                    <th>Request ID</th>
                    <th>Service Type</th>
                    <th>Status</th>
                    <th>Request Date</th>
                    <th>Shop Name</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($userRequests->num_rows > 0) { ?>
                    <?php while ($row = $userRequests->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['request_id'] ?></td>
                            <td><?= $row['service_type'] ?></td>
                            <td><?= ucfirst($row['status']) ?></td>
                            <td><?= $row['created_at'] ?></td>
                            <td><?= $row['shop_name'] ? $row['shop_name'] : 'N/A' ?></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="5" class="no-data">No requests found for this user.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
<script>
      function goBack() {
            window.history.back();
        }
</script>
</body>

</html>
