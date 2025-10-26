<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'shop' || !isset($_SESSION['shop_id'])) {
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

// Add Mechanic (POST request)
if (isset($_POST['add_mechanic'])) {
    $shop_id = $_SESSION['shop_id'];
    $name = $_POST['name'];
    $mobile = $_POST['phone'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $status = 'Available';

    $stmt = $conn->prepare("INSERT INTO mechanics (shop_id, name, mobile, email, password, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $shop_id, $name, $mobile, $email, $password, $status);
    $stmt->execute();
    $stmt->close();
}

// Update Mechanic (POST request)
if (isset($_POST['update_mechanic'])) {
    $mechanic_id = $_POST['mechanic_id'];
    $name = $_POST['name'];
    $mobile = $_POST['phone'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE mechanics SET name = ?, mobile = ?, email = ?, password = ? WHERE mechanic_id = ?");
    $stmt->bind_param("ssssi", $name, $mobile, $email, $password, $mechanic_id);
    $stmt->execute();
    $stmt->close();
}

// Retrieve Mechanics
$mechanics = $conn->query("SELECT * FROM mechanics WHERE shop_id = {$_SESSION['shop_id']}");

// Retrieve Requests with Filter
$status_filter = isset($_POST['status_filter']) ? $_POST['status_filter'] : 'Assigned';
$shop_id = $_SESSION['shop_id'];
$stmt = $conn->prepare("
    SELECT sr.request_id AS request_id, 
           m.name AS mechanic_name, 
           so.service_type, 
           sr.status, 
           sr.delay_reason, 
           sr.delay_time 
    FROM service_requests sr
    JOIN mechanics m ON sr.mechanic_id = m.mechanic_id
    JOIN shopowners so ON sr.shop_id = so.shop_id
    WHERE sr.shop_id = ? AND sr.status = ?
");
$stmt->bind_param("is", $shop_id, $status_filter);
$stmt->execute();
$requests_result = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mechanic Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            width: 90%;
            max-width: 1000px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .navbar {
            background-color: #007bff;
            padding: 15px;
            text-align: center;
            display: flex;
            justify-content: space-around;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            padding: 5px 15px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .navbar a:hover {
            background-color: #0056b3;
        }
        .tab {
            display: none;
        }
        .active-tab {
            display: block;
        }
        h2 {
            color: #333;
            text-align: center;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        select,
        button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
    </style>
    <script>
        function showSection(section) {
            document.querySelectorAll('.tab').forEach((tab) => {
                tab.classList.remove('active-tab');
            });
            document.getElementById(section).classList.add('active-tab');
        }
    </script>
</head>
<body>
    <div class="container">
    <div class="navbar">
    <!-- Back Button -->
    <div style="display: flex; justify-content: flex-start; align-items: center; margin-right: auto; margin-top: 10px;">
        <button class="back-button" onclick="goBack()">Go Back</button>
    </div>

    <!-- Other Navigation Links -->
    <a href="#" onclick="showSection('add')">Add Mechanic</a>
    <a href="#" onclick="showSection('update')">Update Mechanic</a>
    <a href="#" onclick="showSection('view_mechanics')">View Mechanics</a>
    <a href="#" onclick="showSection('assigned_requests')">View Requests</a>
</div>

        <h2>Mechanic Management</h2>

        <!-- Add Mechanic Section -->
        <div id="add" class="tab active-tab">
            <h3>Add Mechanic</h3>
            <form method="post">
                <input type="text" name="name" placeholder="Mechanic Name" required>
                <input type="text" name="phone" placeholder="Phone Number" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="add_mechanic">Add Mechanic</button>
            </form>
        </div>

        <!-- Update Mechanic Section -->
        <div id="update" class="tab">
            <h3>Update Mechanic</h3>
            <form method="post">
                <select name="mechanic_id" required>
                    <option value="">Select Mechanic</option>
                    <?php while ($mechanic = $mechanics->fetch_assoc()): ?>
                        <option value="<?= $mechanic['id'] ?>"><?= $mechanic['name'] ?></option>
                    <?php endwhile; ?>
                </select>
                <input type="text" name="name" placeholder="Mechanic Name" required>
                <input type="text" name="phone" placeholder="Phone Number" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="New Password" required>
                <button type="submit" name="update_mechanic">Update Mechanic</button>
            </form>
        </div>

        <!-- View Mechanics Section -->
        <div id="view_mechanics" class="tab">
            <h3>View Mechanics</h3>
            <table>
                <tr>
                    <th>Mechanic ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Status</th>
                </tr>
                <?php foreach ($mechanics as $mechanic): ?>
                    <tr>
                        <td><?= $mechanic['mechanic_id'] ?></td>
                        <td><?= $mechanic['name'] ?></td>
                        <td><?= $mechanic['mobile'] ?></td>
                        <td><?= $mechanic['email'] ?></td>
                        <td><?= $mechanic['status'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <!-- View Requests Section -->
        <div id="view_requests" class="tab">
            <h3>View Mechanic Requests</h3>
            <table>
                <tr>
                    <th>Request ID</th>
                    <th>Mechanic</th>
                    <th>Service Type</th>
                    <th>Status</th>
                    <th>Delayed Reason</th>
                    <th>Delayed Time</th>
                </tr>
                <?php foreach ($requests_result as $request): ?>
                    <tr>
                        <td><?= $request['request_id'] ?></td>
                        <td><?= $request['mechanic_name'] ?></td>
                        <td><?= $request['service_type'] ?></td>
                        <td><?= $request['status'] ?></td>
                        <td><?= $request['delay_reason'] ?? 'N/A' ?></td>
                        <td><?= $request['delay_time'] ?? 'N/A' ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <!-- Assigned Requests Section -->
        <div id="assigned_requests" class="tab">
            <h3>Assigned Requests</h3>
            <form method="post">
                <select name="status_filter" onchange="this.form.submit()">
                    <option value="Assigned" <?= $status_filter == 'Assigned' ? 'selected' : '' ?>>Assigned</option>
                    <option value="Completed" <?= $status_filter == 'Completed' ? 'selected' : '' ?>>Completed</option>
                </select>
            </form>
            <table>
                <tr>
                    <th>Request ID</th>
                    <th>Mechanic</th>
                    <th>Service Type</th>
                    <th>Status</th>
                    <th>Delayed Reason</th>
                    <th>Delayed Time</th>
                </tr>
                <?php foreach ($requests_result as $request): ?>
                    <tr>
                        <td><?= $request['request_id'] ?></td>
                        <td><?= $request['mechanic_name'] ?></td>
                        <td><?= $request['service_type'] ?></td>
                        <td><?= $request['status'] ?></td>
                        <td><?= $request['delay_reason'] ?? 'N/A' ?></td>
                        <td><?= $request['delay_time'] ?? 'N/A' ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
    <script>
        function goBack() {
            window.history.back();
        }
    </script>
</body>
</html>
