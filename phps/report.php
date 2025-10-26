
<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin' || !isset($_SESSION['admin_id'])) {
    header("location: ../index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "vrrh");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to generate date filters based on period selected
function getDateRange($period) {
    $currentDate = date("Y-m-d");
    switch ($period) {
        case 'daily':
            return ["$currentDate 00:00:00", "$currentDate 23:59:59"];
        case 'weekly':
            $startDate = date("Y-m-d", strtotime("last Monday"));
            $endDate = date("Y-m-d", strtotime("next Sunday"));
            return ["$startDate 00:00:00", "$endDate 23:59:59"];
        case 'monthly':
            $startDate = date("Y-m-01");
            $endDate = date("Y-m-t");
            return ["$startDate 00:00:00", "$endDate 23:59:59"];
        case 'yearly':
            $year = date("Y");
            return ["$year-01-01 00:00:00", "$year-12-31 23:59:59"];
        default:
            return null;
    }
}

$period = isset($_POST['period']) ? $_POST['period'] : 'daily';
[$startDate, $endDate] = getDateRange($period);

$selectedStatuses = isset($_POST['status']) ? $_POST['status'] : [];
$user_request_type = isset($_POST['user_request']) ? $_POST['user_request'] : 'all';

// Prepare SQL queries based on the selected report type
if (isset($_POST['report_type'])) {
    $reportType = $_POST['report_type'];
    
    if ($reportType === 'shops') {
        // SQL query for total shops
        $shop_sql = "SELECT COUNT(*) as total_shops FROM shopowners WHERE registration_date BETWEEN ? AND ?";
        $stmt = $conn->prepare($shop_sql);
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $shop_result = $stmt->get_result();
        $total_shops = $shop_result->fetch_assoc()['total_shops'];

        $summary_data = "Total Shops: $total_shops";

    } elseif ($reportType === 'users') {
        // SQL query for total users
        $user_sql = "SELECT COUNT(*) as total_users FROM users WHERE created_at BETWEEN ? AND ?";
        $stmt = $conn->prepare($user_sql);
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $user_result = $stmt->get_result();
        $total_users = $user_result->fetch_assoc()['total_users'];

        $summary_data = "Total Users: $total_users";

    } elseif ($reportType === 'service_requests') {
        // SQL query for service requests
        $statusConditions = [];
        if (!empty($selectedStatuses)) {
            foreach ($selectedStatuses as $status) {
                $statusConditions[] = "'" . $status . "'";
            }
            $statusCondition = "sr.status IN (" . implode(",", $statusConditions) . ")";
        } else {
            $statusCondition = "1"; // No filtering on status if none selected
        }

        $service_request_sql = "
            SELECT s.service_type, sr.status, COUNT(*) as total
            FROM service_requests sr
            JOIN shopowners s ON sr.shop_id = s.shop_id
            WHERE sr.created_at BETWEEN ? AND ? AND $statusCondition
            GROUP BY s.service_type, sr.status
        ";
        $stmt = $conn->prepare($service_request_sql);
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $service_request_result = $stmt->get_result();
        
        $summary_data = '';
        while ($row = $service_request_result->fetch_assoc()) {
            $summary_data .= $row['service_type'] . " - " . $row['status'] . ": " . $row['total'] . "<br>";
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Reports</title>
    <style>
         body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
        }

        h1 {
            text-align: center;
            font-size: 2.5em;
            color: #333;
        }

        .report-form {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }

        .report-form select {
            padding: 10px;
            font-size: 16px;
            margin-right: 10px;
        }

        .report-form button {
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .report-form button:hover {
            background-color: #2980b9;
        }

        .report-section {
            margin-bottom: 40px;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        .report-table th, .report-table td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: left;
        }

        .report-table th {
            background-color: #3498db;
            color: white;
        }

        .summary {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .summary-box {
            padding: 20px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 8px;
            flex-basis: 30%;
            text-align: center;
        }

        .summary-box h3 {
            margin-top: 0;
            color: #333;
        }

        .summary-box p {
            font-size: 18px;
            font-weight: bold;
        }

        .download-btn {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .download-btn:hover {
            background-color: #45a049;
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
        <h1>Admin Reports</h1>

        <form class="report-form" method="POST">
            <select name="period">
                <option value="daily" <?= $period == 'daily' ? 'selected' : '' ?>>Daily</option>
                <option value="weekly" <?= $period == 'weekly' ? 'selected' : '' ?>>Weekly</option>
                <option value="monthly" <?= $period == 'monthly' ? 'selected' : '' ?>>Monthly</option>
                <option value="yearly" <?= $period == 'yearly' ? 'selected' : '' ?>>Yearly</option>
            </select>

            <div>
                <label><input type="checkbox" name="status[]" value="completed"> Completed</label>
                <label><input type="checkbox" name="status[]" value="assigned"> Assigned</label>
                <label><input type="checkbox" name="status[]" value="pending"> Pending</label>
                <label><input type="checkbox" name="status[]" value="in-progress"> In Progress</label>
            </div>

            <div>
                <label><input type="radio" name="report_type" value="shops" <?= isset($reportType) && $reportType === 'shops' ? 'checked' : '' ?>> Total Shops</label>
                <label><input type="radio" name="report_type" value="users" <?= isset($reportType) && $reportType === 'users' ? 'checked' : '' ?>> Total Users</label>
                <label><input type="radio" name="report_type" value="service_requests" <?= isset($reportType) && $reportType === 'service_requests' ? 'checked' : '' ?>> Service Requests</label>
            </div>

            <button type="submit">Generate Report</button>
        </form>

        <div class="summary">
            <div class="summary-box">
                <h3>Report Summary</h3>
                <p><?= isset($summary_data) ? $summary_data : 'No data to display' ?></p>
            </div>
        </div>
    </div>
    <script>
        function goBack() {
            window.history.back();
        }
    </script>
</body>

</html>
