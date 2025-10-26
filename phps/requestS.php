<?php
session_start();

// Check if the user is logged in as a shop
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'shop' || !isset($_SESSION['shop_id'])) {
    header("Location: ../index.php");
    exit();
}

// Connect to the database
$conn = new mysqli("localhost", "root", "", "vrrh");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the status filter if it exists
$status_filter = isset($_GET['status_filter']) ? $_GET['status_filter'] : '';
$shop_id = $_SESSION['shop_id'];

// Query to get the service requests and join with the services table to get the service type
$sql = "SELECT sr.request_id, sr.user_id, s.service_type, sr.created_at, sr.status 
        FROM service_requests sr
        JOIN shopowners s ON sr.shop_id = s.shop_id
        WHERE sr.shop_id = ?";

// Apply the status filter if it's set
if (!empty($status_filter)) {
    $sql .= " AND sr.status = ?";
}


$sql .= " ORDER BY FIELD(sr.status, 'pending', 'confirmed', 'in progress', 'completed'), sr.created_at ASC";

$stmt = $conn->prepare($sql);

if ($stmt) {
    if (!empty($status_filter)) {
        $stmt->bind_param("is", $shop_id, $status_filter);
    } else {
        $stmt->bind_param("i", $shop_id);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch all the results
    if ($result->num_rows > 0) {
        $requests = $result->fetch_all(MYSQLI_ASSOC);
    } else {
        $requests = [];
    }
    $stmt->close();
} else {
    echo "Error preparing statement: " . $conn->error;
}

// Close the database connection
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Current Service Requests</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #222831;
            color: #eeeeee;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background-color: #393e46;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        h1 {
            color: #76abbc;
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #444;
        }

        th {
            background-color: #31363f;
        }

        tr:nth-child(even) {
            background-color: #31363f;
        }

        .status {
            font-weight: bold;
            text-transform: capitalize;
        }

        .filter-container {
            margin-bottom: 20px;
            text-align: center;
        }

        .filter-container select {
            padding: 10px;
            font-size: 16px;
            border-radius: 5px;
            background-color: #31363f;
            color: #eeeeee;
            border: none;
        }

        .filter-container select option {
            background-color: #393e46;
        }

        .filter-container input[type="submit"] {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .filter-container input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>
    <div>
        <a href="../phps/shopdash.php"> <img src="../images/left-arrow.png" style="width:40px;height:40px;"></a>
    </div>
    <div class="container">
        <h1>Current Service Requests</h1>

        <!-- Filter Form -->
        <div class="filter-container">
            <form method="GET" action="">
                <label for="status_filter">Filter by Status:</label>
                <select name="status_filter" id="status_filter">
                    <option value="">All</option>
                    <option value="pending" <?php echo ($status_filter == 'pending') ? 'selected' : ''; ?>>Pending</option>
                    <option value="confirmed" <?php echo ($status_filter == 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                    <option value="in progress" <?php echo ($status_filter == 'in progress') ? 'selected' : ''; ?>>In Progress</option>
                    <option value="completed" <?php echo ($status_filter == 'completed') ? 'selected' : ''; ?>>Completed</option>
                </select>
                <input type="submit" value="Filter">
            </form>
        </div>

        <!-- Display the Requests -->
        <?php if (!empty($requests)): ?>
            <table>
                <tr>
                    <th>Request ID</th>
                    <th>User ID</th>
                    <th>Service Type</th>
                    <th>Request Date</th>
                    <th>Status</th>
                </tr>
                <?php foreach ($requests as $request): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($request['request_id']); ?></td>
                        <td><?php echo htmlspecialchars($request['user_id']); ?></td>
                        <td><?php echo htmlspecialchars($request['service_type']); ?></td>
                        <td><?php echo htmlspecialchars($request['created_at']); ?></td>
                        <td class="status"><?php echo htmlspecialchars($request['status']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>No current requests.</p>
        <?php endif; ?>
    </div>
</body>

</html>