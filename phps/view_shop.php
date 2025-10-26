<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Shop Details</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            box-sizing: border-box;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2em;
            color: #333;
        }

        .shop-details,
        .request-details {
            margin-top: 20px;
        }

        .shop-details p,
        .request-details p {
            font-size: 1.1em;
            color: #555;
            margin: 8px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            table-layout: fixed;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        td {
            word-wrap: break-word;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
        }

        .back-link a {
            color: #5c6bc0;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
                width: 95%;
            }

            table,
            th,
            td {
                padding: 8px;
                font-size: 0.9em;
            }

            h1 {
                font-size: 1.8em;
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

    <div class="container">
        <div style="display: flex;justify-content:flex-start;align-items:flex-start;flex-direction:row;margin-right:1000px;margin-top:10px;">
            <button class="back-button" onclick="goBack()">Go Back</button>
        </div>
        <h1>Shop Details</h1>

        <?php
        session_start();
        $conn = new mysqli("localhost", "root", "", "vrrh");
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("location: ../index.php");
            exit();
        }
        if (!isset($_SESSION['admin_logged_in'])) {
            header("Location: ../index.php");
            exit();
        }
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        if (isset($_POST['id'])) {
            $shop_id = $_POST['id'];

            // Fetch shop details
            $sql = "SELECT * FROM shopowners WHERE shop_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $shop_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $shop = $result->fetch_assoc();

            if ($shop) {
                echo "<div class='shop-details'>";
                echo "<h2>Shop Information</h2>";
                echo "<p><strong>Shop Name:</strong> " . $shop['shop_name'] . "</p>";
                echo "<p><strong>Owner Name:</strong> " . $shop['owner_name'] . "</p>";
                echo "<p><strong>Mobile:</strong> " . $shop['mobile'] . "</p>";
                echo "<p><strong>Email:</strong> " . $shop['email'] . "</p>";
                echo "<p><strong>Locality:</strong> " . $shop['locality'] . "</p>";
                echo "<p><strong>Shop Type:</strong> " . ($shop['is_authorized'] ? 'Authorized' : 'Unauthorized') . "</p>";
                echo "<p><strong>Status:</strong> " . ucfirst($shop['status']) . "</p>";
                echo "</div>";

                // Fetch service requests
                $request_sql = "
                SELECT sr.request_id, sr.created_at, sr.status, u.Username, u.email, u.mobile_no, shopowners.service_type,
                shopowners.vehicle_type, sr.descriptions
                FROM service_requests sr
                JOIN users u ON sr.user_id = u.User_id 
                LEFT JOIN shopowners ON sr.shop_id = shopowners.shop_id
                WHERE sr.shop_id = ?";

                $stmt_requests = $conn->prepare($request_sql);
                $stmt_requests->bind_param("i", $shop_id);
                $stmt_requests->execute();
                $requests_result = $stmt_requests->get_result();

                if ($requests_result->num_rows > 0) {
                    echo "<h2>Service Requests for this Shop</h2>";
                    echo "<table>";
                    echo "<thead><tr>
                        <th>Request ID</th>
                        <th>Service Type</th>
                        <th>Requested By (User)</th>
                        <th>User Email</th>
                        <th>User Mobile</th>
                        <th>Date</th>
                        <th>Vehicle Type</th>
                        <th>Description</th>
                        <th>Status</th>
                    </tr></thead>";
                    echo "<tbody>";
                    while ($row = $requests_result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['request_id'] . "</td>";
                        echo "<td>" . $row['service_type'] . "</td>";
                        echo "<td>" . $row['Username'] . "</td>";
                        echo "<td>" . $row['email'] . "</td>";
                        echo "<td>" . $row['mobile_no'] . "</td>";
                        echo "<td>" . $row['created_at'] . "</td>";
                        echo "<td>" . ($row['vehicle_type'] ? $row['vehicle_type'] : 'N/A') . "</td>";
                        echo "<td>" . ($row['descriptions'] ? $row['descriptions'] : 'N/A') . "</td>";
                        echo "<td>" . ucfirst($row['status']) . "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                    echo "</table>";
                } else {
                    echo "<p>No requests found for this shop.</p>";
                }

                $stmt_requests->close();

                // Fetch mechanics associated with this shop
                $mechanic_sql = "SELECT m.*, 
(SELECT COUNT(*) FROM service_requests WHERE mechanic_id = m.mechanic_id AND status = 'completed') AS completed_requests,
(SELECT COUNT(*) FROM service_requests WHERE mechanic_id = m.mechanic_id AND status = 'assigned') AS assigned_requests
FROM mechanics m WHERE shop_id = ?";
                $stmt_mechanics = $conn->prepare($mechanic_sql);
                $stmt_mechanics->bind_param("i", $shop_id);
                $stmt_mechanics->execute();
                $mechanics_result = $stmt_mechanics->get_result();

                if ($mechanics_result->num_rows > 0) {
                    echo "<h2>Mechanics for this Shop</h2>";
                    echo "<table>";
                    echo "<thead><tr>
<th>Mechanic ID</th>
<th>Mechanic Name</th>
<th>Mobile</th>
<th>Email</th>
<th>Status</th>
<th>Completed Requests</th>
<th>Assigned Requests</th>
</tr></thead>";
                    echo "<tbody>";
                    while ($row = $mechanics_result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['mechanic_id'] . "</td>";
                        echo "<td>" . $row['name'] . "</td>";
                        echo "<td>" . $row['mobile'] . "</td>";
                        echo "<td>" . $row['email'] . "</td>";
                        echo "<td>" . ($row['status'] ? 'Active' : 'Inactive') . "</td>";
                        echo "<td>" . $row['completed_requests'] . "</td>";
                        echo "<td>" . $row['assigned_requests'] . "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                    echo "</table>";
                } else {
                    echo "<p>No mechanics found for this shop.</p>";
                }

                $stmt_mechanics->close();
            } else {
                echo "<p>Shop not found.</p>";
            }

            $stmt->close();
        }

        $conn->close();
        ?>
        <script>
            function goBack() {
                window.history.back();
            }
        </script>

    </div>

</body>

</html>