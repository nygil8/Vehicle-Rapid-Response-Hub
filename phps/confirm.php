<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'shop' || !isset($_SESSION['shop_id'])) {
    header("Location: ../index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "vrrh");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$shop_id = $_SESSION['shop_id'];


$sql = "SELECT 
    sr.*, 
    u.Username, u.email, u.mobile_no, 
    s.service_type, s.vehicle_type, s.is_authorized, s.locality 
FROM 
    service_requests sr 
JOIN 
    users u ON sr.user_id = u.User_id 
JOIN 
    shopowners s ON sr.shop_id = s.shop_id 
WHERE 
    sr.shop_id = ? AND sr.status = 'pending'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $shop_id);
$stmt->execute();
$result = $stmt->get_result();

// Retrieve available mechanics for the shop
$mechanics_sql = "SELECT mechanic_id, name FROM mechanics WHERE status = 'available' AND shop_id = ?";
$mech_stmt = $conn->prepare($mechanics_sql);
$mech_stmt->bind_param("i", $shop_id);
$mech_stmt->execute();
$mechanics_result = $mech_stmt->get_result();

$available_mechanics = [];
while ($mechanic = $mechanics_result->fetch_assoc()) {
    $available_mechanics[] = $mechanic;
}

// Check if there are pending requests
if ($result->num_rows <= 0) {
    echo "No pending requests found.";
    exit();
}

// Check if there are available mechanics
if (count($available_mechanics) > 0) {
    while ($request = $result->fetch_assoc()) {
        $assigned_mechanic = $available_mechanics[0]; 
        $mechanic_id = $assigned_mechanic['mechanic_id'];

        // Update the service request with the assigned mechanic and other relevant fields
        $update_sql = "UPDATE service_requests SET mechanic_id = ?, status = 'assigned' WHERE request_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ii", $mechanic_id, $request['request_id']);
        
        if ($update_stmt->execute()) {
            echo "Mechanic " . $assigned_mechanic['name'] . " assigned to request ID " . $request['request_id'] . "<br>";

            // Update request table with shop_id and user_id
            $request_update_sql = "UPDATE request SET mechanic_id = ?, user_id = ? WHERE request_id = ?";
            $request_update_stmt = $conn->prepare($request_update_sql);
            $request_update_stmt->bind_param("iii", $mechanic_id, $request['user_id'], $request['request_id']);
            
            if ($request_update_stmt->execute()) {
                echo "Request ID " . $request['request_id'] . " updated in the request table.<br>";
            } else {
                echo "Error updating request ID " . $request['request_id'] . " in the request table: " . $request_update_stmt->error . "<br>";
            }

            // Update mechanic status to busy
            $update_mechanic_sql = "UPDATE mechanics SET status = 'busy' WHERE mechanic_id = ?";
            $update_mechanic_stmt = $conn->prepare($update_mechanic_sql);
            $update_mechanic_stmt->bind_param("i", $mechanic_id);
            $update_mechanic_stmt->execute();

            // Decrement the mechanic count for the shop owner
            $decrement_mechanics_sql = "UPDATE shopowners SET mechanics = mechanics - 1 WHERE shop_id = ?";
            $decrement_stmt = $conn->prepare($decrement_mechanics_sql);
            $decrement_stmt->bind_param("i", $shop_id);
            if ($decrement_stmt->execute()) {
                
                // Check the mechanics count and update shop status if necessary
                $check_mechanics_sql = "SELECT mechanics FROM shopowners WHERE shop_id = ?";
                $check_stmt = $conn->prepare($check_mechanics_sql);
                $check_stmt->bind_param("i", $shop_id);
                $check_stmt->execute();
                $check_result = $check_stmt->get_result();

                if ($check_result->num_rows > 0) {
                    $shop_owner = $check_result->fetch_assoc();
                    if ($shop_owner['mechanics'] <= 0) {
                        // Update shop status to busy if no mechanics are available
                        $update_shop_sql = "UPDATE shopowners SET status = 'busy' WHERE shop_id = ?";
                        $update_shop_stmt = $conn->prepare($update_shop_sql);
                        $update_shop_stmt->bind_param("i", $shop_id);
                        $update_shop_stmt->execute();
                    }
                }
                $check_stmt->close();
            }
            $decrement_stmt->close();
        } else {
            echo "Error updating service request ID " . $request['request_id'] . ": " . $update_stmt->error . "<br>";
        }
    }
} else {
    // If there are no available mechanics, handle the case here if necessary
    echo "No available mechanics to assign.";
}

$stmt->close();
$mech_stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update the Requests</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        /* General Page Styles */
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        h2 {
            font-size: 24px;
            color: #2c3e50;
            text-align: center;
            margin-bottom: 20px;
        }

        /* Back Button Styling */
        .back-button {
            background-color: #2c3e50;
            color: #ffffff;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            position: absolute;
            top: 20px;
            left: 20px;
        }

        .back-button:hover {
            background-color: #34495e;
        }

        /* Table Container */
        .table-container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 1200px;
            width: 100%;
            margin: 20px auto;
            overflow-x: auto;
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 16px;
            text-align: left;
        }

        th,
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #ecf0f1;
        }

        th {
            background-color: #34495e;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        tr:nth-child(even) {
            background-color: #ecf0f1;
        }

        td {
            color: #34495e;
        }

        tr:hover {
            background-color: #bdc3c7;
            transition: background-color 0.2s ease-in-out;
        }

        /* Input Styles */
        input[type="datetime-local"] {
            padding: 8px;
            border: 1px solid #bdc3c7;
            border-radius: 5px;
            width: 100%;
            box-sizing: border-box;
            font-size: 14px;
            transition: border-color 0.2s;
        }

        input[type="datetime-local"]:focus {
            border-color: #2980b9;
            outline: none;
        }

        /* Select Box Styles */
        select {
            padding: 8px;
            border: 1px solid #bdc3c7;
            border-radius: 5px;
            width: 100%;
            background-color: #fff;
            font-size: 14px;
            transition: border-color 0.2s;
        }

        select:focus {
            border-color: #2980b9;
            outline: none;
        }

        option {
            padding: 5px;
        }

        /* Button Styles */
        .btn {
            background-color: #27ae60;
            color: #ffffff;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.3s ease-in-out;
        }

        .btn:hover {
            background-color: #2ecc71;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .table-container {
                padding: 10px;
            }

            th,
            td {
                padding: 8px 10px;
            }

            h2 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>
    <button class="back-button" onclick="goBack()">&#8592; Back</button>

    <div class="table-container">
        <h2>Pending Service Requests</h2>
        <table>
            <tr>
                <th>Request ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Enter Time</th>
                <th>Description</th>
                <th>Assign Mechanic</th>
                <th>Action</th>
            </tr>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['request_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['Username']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['mobile_no']); ?></td>
                        <td><input type="datetime-local" name="response" id="response"></td>
                        <td><?php echo htmlspecialchars($row['descriptions']); ?></td>
                        <td>
                            <select id="mechanic_<?php echo $row['request_id']; ?>">
                                <?php foreach ($available_mechanics as $mechanic): ?>
                                    <option value="<?php echo $mechanic['mechanic_id']; ?>"><?php echo htmlspecialchars($mechanic['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <button class="btn" onclick="assignMechanic(<?php echo $row['request_id']; ?>)">Assign</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10">No pending requests found.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>

    <script>
        function goBack() {
            window.history.back();
        }

        function assignMechanic(request_id) {
            let mechanic_id = document.getElementById('mechanic_' + request_id).value;
            let response = document.getElementById('response').value;

            fetch('assign_mechanic.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `request_id=${request_id}&mechanic_id=${mechanic_id}&response=${response}`,
                }).then(response => response.text())
                .then(data => {
                    alert(data);
                    location.reload();
                });
        }
    </script>
</body>

</html>
