<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("location: index.php");
    exit();
}
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: index.php");
    exit();
}
try {
    // Database connection
    $conn = new mysqli("localhost", "root", "", "vrrh");

    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    $userid = $_SESSION['user_id'];

    $sql = "
SELECT 
    sr.*, 
    u.username, 
    u.email, 
    u.mobile_no, 
    s.service_type, 
    s.vehicle_type, 
    s.is_authorized, 
    s.locality 
FROM 
    service_requests sr 
JOIN 
    users u ON sr.user_id = u.user_id 
JOIN 
    shopowners s ON sr.shop_id = s.shop_id 
WHERE 
    sr.user_id = ? 
    AND sr.status LIKE 'pending' 
ORDER BY 
    sr.created_at ASC
";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userid);
    if (!$stmt) {
        throw new Exception("Failed to prepare statement: " . $conn->error);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    // Store requests in an array
    $requests = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $requests[] = $row;
        }
    } else {
        throw new Exception("No requests found.");
    }

    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Status</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #2E4053;
            /* Deep Slate Gray */
            margin: 0;
            padding: 0;
            color: #ECF0F1;
            /* Light Silver */
        }

        .container {
            width: 80%;
            margin: 20px auto;
            background-color: #ffffff;
            /* White */
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            /* Softer shadow */
            color: #2E4053;
            /* Slate Gray */
        }

        h1 {
            color: #3498db;
            /* Soft Sky Blue */
            text-align: center;
            margin-bottom: 30px;
        }

        .request-box {
            background-color: #ffffff;
            /* White */
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            /* Softer shadow */
            border: 1px solid #3498db;
            /* Soft Sky Blue border */
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .request-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            /* Hover effect */
        }

        .request-box h3 {
            color: #2E4053;
            /* Slate Gray */
            margin: 10px 0;
        }

        .label {
            font-weight: bold;
            color: #3498db;
            /* Soft Sky Blue */
        }

        .request-box h3 span {
            color: #2ECC71;
            /* Soft Green highlights */
        }

        .button {
            padding: 10px 20px;
            background-color: #3498db;
            /* Sky Blue */
            border: none;
            border-radius: 5px;
            color: #ffffff;
            /* White */
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .button:hover {
            background-color: #2980b9;
            /* Darker Blue */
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
    <button class="back-button" onclick="goBack()">&#8592; Back</button>
    <div class="container">
        <h1>Service Requests</h1>
        <?php foreach ($requests as $row) : ?>
            <div class="request-box">
                <h3>Request ID: <span class="label"><?php echo htmlspecialchars($row['request_id']); ?></span></h3>
                <!-- <h3>Username: <span class="label"><?php echo htmlspecialchars($row['Username']); ?></span></h3> -->
                <h3>Shop ID: <span class="label"><?php echo htmlspecialchars($row['shop_id']); ?></span></h3>
                <h3>Service: <span class="label"><?php echo htmlspecialchars($row['service_type']); ?></span></h3>
                <h3>Locality: <span class="label"><?php echo htmlspecialchars($row['locality']); ?></span></h3>
                <h3>Shop Type: <span class="label"><?php echo htmlspecialchars($row['is_authorized']); ?></span></h3>
                <h3>Vehicle Type: <span class="label"><?php echo htmlspecialchars($row['vehicle_type']); ?></span></h3>
                <h3>Status: <span class="label"><?php echo htmlspecialchars($row['status']); ?></span></h3>
                <h3>Created At: <span class="label"><?php echo htmlspecialchars($row['created_at']); ?></span></h3>
                <!-- <h3>Current Time: <span class="label"><?php echo date('Y-m-d H:i:s'); ?></span></h3> Display current time -->
            </div>
        <?php endforeach; ?>
    </div>
    <script>
        function goBack() {
            window.history.back();
        }
    </script>

</body>

</html>