<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Shops</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f2f5;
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
            margin-bottom: 30px;
            font-size: 2.5em;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table thead {
            background-color: #3f51b5;
            color: #fff;
        }
        table th, table td {
            padding: 15px;
            text-align: left;
            font-size: 1.1em;
        }
        table th {
            font-weight: bold;
        }
        table tbody tr:nth-child(even) {
            background-color: #f8f8f8;
        }
        table tbody tr:hover {
            background-color: #e8f0fe;
        }
        .action-links form {
            display: inline;
            margin: 0;
        }
        .action-links button {
            background: none;
            border: none;
            color: #1e88e5;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
        }
        .action-links button:hover {
            text-decoration: underline;
        }
        .btn-add-shop {
            display: inline-block;
            padding: 12px 25px;
            background-color: #5c6bc0;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        .btn-add-shop:hover {
            background-color: #3949ab;
        }
        .message {
            padding: 15px;
            border-radius: 8px;
            font-size: 1.1em;
            margin-bottom: 20px;
        }
        .message.success {
            background-color: #4caf50;
            color: #fff;
        }
        .message.error {
            background-color: #f44336;
            color: #fff;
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
    
    <h1>Manage Shops</h1>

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
    $conn = new mysqli("localhost", "root", "", "vrrh");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Handle shop suspension
    if (isset($_POST['suspend_id'])) {
        $shop_id = $_POST['suspend_id'];
        $sql = "UPDATE shopowners SET status = 'suspended' WHERE shop_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $shop_id);

        if ($stmt->execute()) {
            echo "<div class='message success'>Shop suspended successfully.</div>";
        } else {
            echo "<div class='message error'>Error: " . $stmt->error . "</div>";
        }

        $stmt->close();
    }

    // Handle shop unsuspension
    if (isset($_POST['unsuspend_id'])) {
        $shop_id = $_POST['unsuspend_id'];
        $sql = "UPDATE shopowners SET status = 'active' WHERE shop_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $shop_id);

        if ($stmt->execute()) {
            echo "<div class='message success'>Shop unsuspended successfully.</div>";
        } else {
            echo "<div class='message error'>Error: " . $stmt->error . "</div>";
        }

        $stmt->close();
    }

    // Handle shop deletion
    if (isset($_POST['delete_id'])) {
        $shop_id = $_POST['delete_id'];
        $sql = "DELETE FROM shopowners WHERE shop_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $shop_id);

        if ($stmt->execute()) {
            echo "<div class='message success'>Shop deleted successfully.</div>";
        } else {
            echo "<div class='message error'>Error: " . $stmt->error . "</div>";
        }

        $stmt->close();
    }

    $sql = "SELECT * FROM shopowners";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<thead><tr><th>ID</th><th>Shop Name</th><th>Contact No.</th><th>Locality</th><th>Status</th><th>Actions</th></tr></thead>";
        echo "<tbody>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['shop_id'] . "</td>";
            echo "<td>" . $row['shop_name'] . "</td>";
            echo "<td>" . $row['mobile'] . "</td>";
            echo "<td>" . $row['locality'] . "</td>";
            echo "<td>" . ucfirst($row['status']) . "</td>";
            echo "<td class='action-links'>";

            echo "<form method='POST' action='view_shop.php' style='display:inline;'>";
            echo "<input type='hidden' name='id' value='" . $row['shop_id'] . "'>";
            echo "<button type='submit'>View All</button>";
            echo "</form> | ";

            if ($row['status'] == 'active') {
                echo "<form method='POST' style='display:inline;'>";
                echo "<input type='hidden' name='suspend_id' value='" . $row['shop_id'] . "'>";
                echo "<button type='submit' onclick='return confirm(\"Are you sure you want to suspend this shop?\");'>Suspend</button>";
                echo "</form> | ";
            } elseif ($row['status'] == 'suspended') {
                echo "<form method='POST' style='display:inline;'>";
                echo "<input type='hidden' name='unsuspend_id' value='" . $row['shop_id'] . "'>";
                echo "<button type='submit' onclick='return confirm(\"Are you sure you want to unsuspend this shop?\");'>Unsuspend</button>";
                echo "</form> | ";
            }

            echo "<form method='POST' style='display:inline;'>";
            echo "<input type='hidden' name='delete_id' value='" . $row['shop_id'] . "'>";
            echo "<button type='submit' onclick='return confirm(\"Are you sure you want to delete this shop?\");'>Delete</button>";
            echo "</form>";

            echo "</td>";
            echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<p>No shops found.</p>";
    }

    $conn->close();
    ?>

</div>
<script>
      function goBack() {
            window.history.back();
        }
</script>

</body>
</html>
