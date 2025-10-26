<?php
session_start();
if ($_SESSION['role'] != 'mechanic' || !isset($_SESSION['mechanic_id'])) {
    echo $_SESSION['mechanic_id'];
    echo $_SESSION['role'];
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Rapid Response Hub - Mechanic Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(135deg, #f4f4f4 50%, #e0e0e0 100%);
            margin: 0;
            padding: 20px;
            overflow-x: hidden;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .navbar a {
            color: white;
            font-weight: 500;
            text-decoration: none;
            margin-left: 15px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            background: white;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.2);
            border-radius: 15px;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1,
        h2 {
            color: #333;
            font-weight: 700;
            text-align: center;
            margin-bottom: 1em;
        }

        form {
            margin-top: 20px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        label {
            font-weight: 500;
            color: #555;
        }

        input,
        select,
        textarea {
            width: 80%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        textarea {
            height: 80px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
            outline: none;
        }

        button {
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.3s;
            font-size: 1em;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            width: 50%;
        }

        button:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }

        .message {
            font-weight: bold;
            margin-top: 10px;
            color: #28a745;
            text-align: center;
            animation: fadeIn 0.5s ease;
        }

        @media (max-width: 600px) {
            .container {
                padding: 15px;
            }

            button {
                width: 100%;
            }

            input,
            select,
            textarea {
                font-size: 0.9em;
            }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <span>Mechanic Dashboard</span>
        <div>
            <a href="#profile">Profile</a>
            <a href="#request">Request Status</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <h1>Mechanic Dashboard</h1>
        <?php
        $conn = new mysqli('localhost', 'root', '', 'vrrh');

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $mechanic_id = $_SESSION['mechanic_id'];

        $sql = "SELECT name, mobile, email FROM mechanics WHERE mechanic_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $mechanic_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $_SESSION['mechanic_id'] = $mechanic_id;
        $currentProfile = $result->fetch_assoc();
        $stmt->close();
        $conn->close();
        ?>

        <h2 id="profile">Profile Update</h2>
        <form id="profileForm">
            <input type="text" id="mechanicName" name="mechanicName" placeholder="Enter your name" required value="<?php echo htmlspecialchars($currentProfile['name']); ?>">
            <input type="text" id="mechanicPhone" name="mechanicPhone" placeholder="Enter your phone number" required value="<?php echo htmlspecialchars($currentProfile['mobile']); ?>">
            <input type="email" id="mechanicEmail" name="mechanicEmail" placeholder="Enter your Email" required value="<?php echo htmlspecialchars($currentProfile['email']); ?>">
            <button type="button" onclick="updateProfile()">Update Profile</button>
        </form>


        <h2 id="request">Update Request Status</h2>
        <div class="status-update">
            <div id="requestList">
                <?php
                $conn = new mysqli('localhost', 'root', '', 'vrrh');
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                $mechanic_id =  $_SESSION['mechanic_id'];
                $sql = "SELECT request_id FROM service_requests WHERE mechanic_id = ? AND status = 'assigned'";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $mechanic_id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    echo "<select id='requestId'>";
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='{$row['request_id']}'>Request ID: {$row['request_id']}</option>";
                    }
                    echo "</select>";
                } else {
                    echo "<h4>No assigned requests</h4>";
                }
                $stmt->close();
                $conn->close();
                ?>
            </div>
            <select id="status" required>
                <option value="">Update Status:</option>
                <option value="in-progress">In Progress</option>
                <option value="completed">Completed</option>
            </select>
            <input type="datetime-local" name="responseTime" id="responseTime" required>
            <textarea id="delayReason" placeholder="Enter reason for delay"></textarea>
            <button id="updateStatus" onclick="updateStatus()">Update Status</button>
        </div>
    </div>

    <div id="statusMessage" class="message"></div>

    <script>
        function updateProfile() {
            const name = document.getElementById('mechanicName').value;
            const phone = document.getElementById('mechanicPhone').value;
            const email = document.getElementById('mechanicEmail').value;

            const xhr = new XMLHttpRequest();
            xhr.open("POST", "update_status.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onload = function() {
                document.getElementById('profileMessage').innerText = xhr.responseText;
            };
            xhr.send(`profile_update=true&name=${name}&phone=${phone}&email=${email}`);
        }


        function updateStatus() {
            const requestId = document.getElementById('requestId').value;
            const status = document.getElementById('status').value;
            const responseTime = document.getElementById('responseTime').value;
            const delayReason = document.getElementById('delayReason').value;

            if (responseTime) {
                const xhr = new XMLHttpRequest();
                xhr.open("POST", "update_status.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onload = function() {
                    document.getElementById('statusMessage').innerText = xhr.responseText;
                };
                xhr.send(`status_update=true&request_id=${requestId}&status=${status}&response_time=${responseTime}&delay_reason=${delayReason}`);
            } else {
                document.getElementById('statusMessage').innerText = 'Please enter a valid response time.';
            }
        }
    </script>
    </div>
</body>

</html>