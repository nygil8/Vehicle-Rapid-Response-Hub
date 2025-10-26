<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("location: index.php");
    exit();
}
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: index.php");
    exit();
}
$conn = new mysqli("localhost", "root", "", "vrrh");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "
SELECT 
    sr.*, 
    u.username, u.email, u.mobile_no, 
    s.service_type, s.vehicle_type, s.is_authorized, s.locality, 
    m.name AS mechanic_name, m.mobile AS mechanic_mobile
FROM 
    service_requests sr 
JOIN 
    users u ON sr.user_id = u.user_id 
JOIN 
    shopowners s ON sr.shop_id = s.shop_id 
LEFT JOIN 
    mechanics m ON sr.mechanic_id = m.mechanic_id
WHERE 
    sr.user_id = ? 
ORDER BY 
    FIELD(sr.status, 'pending', 'confirmed', 'in progress', 'assigned', 'completed') ASC, 
    sr.created_at ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$requests = [];
while ($row = $result->fetch_assoc()) {
    $requests[] = $row;
}

$stmt->close();
$conn->close();

function isCancellable($created_at)
{
    $current_time = new DateTime();
    $created_time = new DateTime($created_at);
    $interval = $current_time->diff($created_time);
    $minutes = ($interval->days * 24 * 60) + ($interval->h * 60) + $interval->i;
    return $minutes <= 10;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Status</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #1a1a2e;
            color: #fff;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #00adb5;
            font-size: 30px;
        }

        .card {
            background-color: #222831;
            padding: 20px;
            margin: 15px 0;
            border-radius: 8px;
            border: 1px solid #00adb5;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        .card:hover {
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
            transform: translateY(-5px);
        }

        .card h3 {
            color: #00adb5;
            font-size: 22px;
            margin: 0 0 5px;
        }

        .card p {
            margin: 8px 0;
        }

        .label {
            font-weight: bold;
            color: #eeeeee;
        }

        .status {
            margin-top: 10px;
            padding: 5px 10px;
            display: inline-block;
            border-radius: 5px;
            color: #fff;
        }

        .status.pending { background-color: #f39c12; }
        .status.confirmed { background-color: #3498db; }
        .status.in-progress { background-color: #9b59b6; }
        .status.assigned { background-color: #e67e22; }
        .status.completed { background-color: #2ecc71; }

        .action-buttons {
            margin-top: 15px;
        }

        .button {
            padding: 8px 15px;
            margin-right: 10px;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            cursor: pointer;
        }

        .button.cancel { background-color: #f44336; color: white; }
        .button.edit { background-color: #4caf50; color: white; }
        .button.cancel:hover { background-color: #d32f2f; }
        .button.edit:hover { background-color: #45a049; }
    </style>
</head>

<body>
    <div class="container">
        <h1>Service Status</h1>

        <?php if (count($requests) > 0): ?>
            <?php foreach ($requests as $request): ?>
                <div class="card">
                    <h3>Request ID: <?= htmlspecialchars($request['request_id']); ?></h3>
                    <p><span class="label">Service:</span> <?= htmlspecialchars($request['service_type']); ?></p>
                    <p><span class="label">Vehicle Type:</span> <?= htmlspecialchars($request['vehicle_type']); ?></p>
                    <p><span class="label">Username:</span> <?= htmlspecialchars($request['username']); ?></p>
                    <p><span class="label">Email:</span> <?= htmlspecialchars($request['email']); ?></p>
                    <p><span class="label">Mobile:</span> <?= htmlspecialchars($request['mobile_no']); ?></p>
                    <p><span class="label">Authorized:</span> <?= $request['is_authorized'] ? 'Yes' : 'No'; ?></p>
                    <p><span class="label">Locality:</span> <?= htmlspecialchars($request['locality']); ?></p>

                    <div class="status <?= strtolower(str_replace(' ', '-', $request['status'])); ?>">
                        <?= htmlspecialchars($request['status']); ?>
                    </div>

                    <?php if ($request['status'] == 'assigned'): ?>
                        <p><span class="label">Assigned Mechanic:</span> <?= htmlspecialchars($request['mechanic_name']); ?></p>
                        <p><span class="label">Mechanic Mobile:</span> <?= htmlspecialchars($request['mechanic_mobile']); ?></p>
                    <?php endif; ?>

                    <div class="action-buttons">
                        <?php if ($request['status'] == 'pending' && isCancellable($request['created_at'])): ?>
                            <form method="POST" action="../phps/cancel_request.php" style="display:inline;">
                                <input type="hidden" name="request_id" value="<?= htmlspecialchars($request['request_id']); ?>">
                                <button type="submit" class="button cancel">Cancel</button>
                            </form>
                            <form method="get" action="../phps/edit_request.php" style="display:inline;">
                                <input type="hidden" name="request_id" value="<?= htmlspecialchars($request['request_id']); ?>">
                                <button type="submit" class="button edit">Edit</button>
                            </form>
                        <?php elseif ($request['status'] == 'pending'): ?>
                            <span>Not cancellable or editable</span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No requests found.</p>
        <?php endif; ?>
    </div>
</body>

</html>
