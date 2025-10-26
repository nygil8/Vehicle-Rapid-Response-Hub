<?php
session_start();
$conn = new mysqli("localhost", "root", "", "vrrh");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure the request_id is set
if (isset($_GET['request_id'])) {
    $request_id = $_GET['request_id'];

    // Fetch the request details
    $sql = "SELECT * FROM service_requests WHERE request_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $request_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $request = $result->fetch_assoc();

    if (!$request) {
        echo "Request not found.";
        exit();
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Request</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* Dark theme with orange-red accent */
        body {
            background-color: #1e1e1e;
            color: #f0f0f0;
            font-family: 'Roboto', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            padding: 0;
        }

        h1 {
            color: #ff5722;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
            animation: fadeIn 1s ease-in-out;
        }

        form {
            background-color: #2c2c2c;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 400px;
            animation: fadeIn 1.5s ease-in-out;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 16px;
            color: #ff5722;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: none;
            border-radius: 5px;
            background-color: #444;
            color: #fff;
            font-size: 16px;
            transition: background-color 0.3s ease-in-out;
        }

        input[type="text"]:focus {
            background-color: #555;
            outline: none;
            box-shadow: 0 0 5px rgba(255, 87, 34, 0.7);
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #ff5722;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease-in-out;
        }

        button:hover {
            background-color: #e64a19;
        }

        button:focus {
            outline: none;
        }

        /* Animations */
        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(10px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            form {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div>
        <h1>Edit Request</h1>
        <form action="update_request.php" method="post">
            <input type="hidden" name="request_id" value="<?= htmlspecialchars($request['request_id']); ?>">

            <label for="service_type">Service Type</label>
            <input type="text" id="service_type" name="service_type" value="<?= htmlspecialchars($request['service_type']); ?>" required>

            <label for="vehicle_type">Vehicle Type</label>
            <input type="text" id="vehicle_type" name="vehicle_type" value="<?= htmlspecialchars($request['vehicle_type']); ?>" required>

            <label for="locality">Locality</label>
            <input type="text" id="locality" name="locality" value="<?= htmlspecialchars($request['locality']); ?>" required>

            <label for="mobile_no">Mobile No</label>
            <input type="text" id="mobile_no" name="mobile_no" value="<?= htmlspecialchars($request['mobile_no']); ?>" required>

            <button type="submit">Update Request</button>
        </form>
    </div>
</body>
</html>
