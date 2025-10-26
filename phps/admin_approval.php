<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Approval</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        .shop-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .shop-container h3 {
            margin-top: 0;
        }

        .shop-container button {
            margin-right: 10px;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .approve-btn {
            background-color: #4CAF50;
            color: white;
        }

        .reject-btn {
            background-color: #f44336;
            color: white;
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
<h2>Pending Shop Registrations</h2>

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
$conn = mysqli_connect("localhost", "root", "", "vrrh");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$sql = "SELECT * FROM shopowners WHERE registration_status = 'Pending'";

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    echo "<div class='shop-container'>";
    echo "<h3>" . $row['shop_name'] . "</h3>";
    echo isset($row['vehicle_name']) ? "<h3>" . $row['vehicle_name'] . "</h3>" : "";
    echo "<p>Email: " . $row['email'] . "</p>";
    echo "<p>Mobile: " . $row['mobile'] . "</p>";
    echo "<p>Locality: " . $row['locality'] . "</p>";
    echo "<p>Service Type: " . $row['service_type'] . "</p>";
    echo "<button class='approve-btn' onclick='updateStatus(" . $row['shop_id'] . ", \"Approved\")'>Approve</button>";
    echo "<button class='reject-btn' onclick='updateStatus(" . $row['shop_id'] . ", \"Rejected\")'>Reject</button>";
    echo "</div>";
}

$conn->close();
?>

<script>
function updateStatus(shopId, status) {
    if (confirm(`Are you sure you want to ${status.toLowerCase()} this shop?`)) {
        fetch('update_shop.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `shop_id=${shopId}&status=${status}`,
        })
        .then(response => response.text())
        .then(data => {
            alert(data);
            location.reload();
        });
    }
}
function goBack() {
            window.history.back();
        }
</script>

</body>
</html>
