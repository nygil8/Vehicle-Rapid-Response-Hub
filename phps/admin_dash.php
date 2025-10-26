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

// Establish database connection
$conn = new mysqli("localhost", "root", "", "vrrh");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$adminQuery = "SELECT Username FROM `admin` WHERE admin_id = ?";
$stmt = $conn->prepare($adminQuery);
$stmt->bind_param("i", $_SESSION['admin_id']);
$stmt->execute();
$result = $stmt->get_result();
$totaladmin = $result->fetch_assoc()['Username'];


$totalUsersQuery = "SELECT COUNT(*) as totalUsers FROM users";
$totalShopsQuery = "SELECT COUNT(*) as totalShops FROM shopowners";
$completedRequestsQuery = "SELECT COUNT(*) as completedServices FROM service_requests WHERE status = 'completed'";
$pendingRequestsQuery = "SELECT COUNT(*) as pendingServices FROM service_requests WHERE status = 'pending'";
$canceledRequestsQuery = "SELECT COUNT(*) as canceledServices FROM service_requests WHERE status = 'canceled'";

$totalUsers = $conn->query($totalUsersQuery)->fetch_assoc()['totalUsers'];
$totalShops = $conn->query($totalShopsQuery)->fetch_assoc()['totalShops'];
$completedServices = $conn->query($completedRequestsQuery)->fetch_assoc()['completedServices'];
$pendingServices = $conn->query($pendingRequestsQuery)->fetch_assoc()['pendingServices'];
$canceledServices = $conn->query($canceledRequestsQuery)->fetch_assoc()['canceledServices'];

// Fetch monthly requests data for the chart
$monthlyRequestsQuery = "
    SELECT MONTHNAME(created_at) as month, COUNT(*) as requests_count
    FROM service_requests
    WHERE YEAR(created_at) = YEAR(CURDATE())
    GROUP BY MONTH(created_at)
    ORDER BY MONTH(created_at) ASC
";
$monthlyRequestsResult = $conn->query($monthlyRequestsQuery);

// Prepare arrays for months and requests count
$months = [];
$requestsData = [];

while ($row = $monthlyRequestsResult->fetch_assoc()) {
    $months[] = $row['month'];
    $requestsData[] = $row['requests_count'];
}

// Fetch monthly feedback data for the chart
$monthlyFeedbackQuery = "
    SELECT MONTHNAME(review_date) as month, COUNT(*) as feedback_count
    FROM feedback
    WHERE YEAR(review_date) = YEAR(CURDATE())
    GROUP BY MONTH(review_date)
    ORDER BY MONTH(review_date) ASC
";
$monthlyFeedbackResult = $conn->query($monthlyFeedbackQuery);

$feedbackData = [];

while ($row = $monthlyFeedbackResult->fetch_assoc()) {
    $feedbackData[] = $row['feedback_count'];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        /* General Styling */
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f6f9;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .sidebar {
            width: 206px;
            background-color: #2c3e50;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            overflow-y: auto;
            color: #ecf0f1;
        }

        .sidebar h4, .sidebar p {
            margin: 0;
            padding: 10px 0;
            text-align: center;
        }

        .nav-menu {
            list-style: none;
            padding: 0;
            margin: 20px 0 0 0;
        }

        .nav-menu li {
            margin-bottom: 15px;
        }

        .nav-menu li a {
            color: #ecf0f1;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            border-radius: 5px;
        }

        .nav-menu li a:hover, .nav-menu li.active a {
            background-color: #e74c3c;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
            background-color: #ecf0f1;
            min-height: 100vh;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #fff;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .metric {
            background-color: #34495e;
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .metric h3 {
            margin-bottom: 10px;
            font-weight: 500;
        }

        .metric p {
            font-size: 24px;
            font-weight: 700;
        }

        .charts {
            margin-top: 30px;
            display: flex;
            gap: 20px;
        }

        .chart-box {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            flex-grow: 1;
        }

        .chart-box h3 {
            text-align: center;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }

            .sidebar {
                width: 100%;
                position: relative;
            }

            .dashboard {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="sidebar">
    <p><?= $totaladmin ?></p>
        <p>Admin</p>
        <ul class="nav-menu">
            <li class="active"><a href="#">Dashboard</a></li>
            <li><a href="admin_approval.php">New Registrations</a></li>
            <li><a href="manage_users.php">Manage Users</a></li>
            <li><a href="manage_shops.php">Manage Shops</a></li>
            <li><a href="manage_request.php">Manage requests</a></li>
            <li><a href="user_contact.php">User Contacts</a></li>
            <li><a href="review_feedback.php">Reviews & Feedback</a></li>
            <li><a href="report.php">Reports</a></li>
            <li><a href="logout_admin.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1>Admin Dashboard</h1>
           
        </div>

        <div class="dashboard">
            <div class="metric">
                <h3>Total Users</h3>
                <p><?= $totalUsers ?></p>
            </div>
            <div class="metric">
                <h3>Total Shops</h3>
                <p><?= $totalShops ?></p>
            </div>
            <div class="metric">
                <h3>Completed Services</h3>
                <p><?= $completedServices ?></p>
            </div>
            <div class="metric">
                <h3>Pending Services</h3>
                <p><?= $pendingServices ?></p>
            </div>
            <div class="metric">
                <h3>Cancelled Services</h3>
                <p><?= $canceledServices ?></p>
            </div>
        </div>

        <div class="charts">
            <div class="chart-box">
                <h3>Monthly Requests Overview</h3>
                <canvas id="requestsChart"></canvas>
            </div>
            <div class="chart-box">
                <h3>Monthly Feedback and Reviews</h3>
                <canvas id="feedbackChart"></canvas>
            </div>
        </div>

    </div>
<section>
    
</section>
    <script>
        // Data from PHP
        const months = <?= json_encode($months) ?>;
        const requestsData = <?= json_encode($requestsData) ?>;
        const feedbackData = <?= json_encode($feedbackData) ?>;

        const ctx1 = document.getElementById('requestsChart').getContext('2d');
        const ctx2 = document.getElementById('feedbackChart').getContext('2d');

        // Monthly Requests Chart
        const requestsChart = new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                    label: 'Requests',
                    data: requestsData,
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Monthly Feedback and Reviews Chart
        const feedbackChart = new Chart(ctx2, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Feedback',
                    data: feedbackData,
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>

</html>
