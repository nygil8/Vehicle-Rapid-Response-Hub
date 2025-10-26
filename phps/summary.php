<?php
session_start();

$conn = new mysqli("localhost", "root", "", "vrrh");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$_userid = $_SESSION['user_id'] ;
$shop_id = $_SESSION['shop_id'] ;


$user_info = null;
$shop_info = null;

if ($_userid) {
   
    $stmt = $conn->prepare("SELECT Username, email FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $_userid);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_info = $result->fetch_assoc();
    $stmt->close();

  
    if ($shop_id) {
        $stmt = $conn->prepare("SELECT shop_name, mobile FROM shopowners WHERE shop_id = ?");
        $stmt->bind_param("i", $shop_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $shop_info = $result->fetch_assoc();
        $stmt->close();
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Summary</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        h2 {
            color: #333;
        }

        .summary {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .back-button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .back-button:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>

    <h2>Summary of Your Inputs</h2>
    <div class="summary">
        <p><strong>User Name:</strong> <?= htmlspecialchars($user_info['name'] ?? 'N/A') ?></p>
        <p><strong>User Email:</strong> <?= htmlspecialchars($user_info['email'] ?? 'N/A') ?></p>
        <p><strong>Shop Name:</strong> <?= htmlspecialchars($shop_info['shop_name'] ?? 'N/A') ?></p>
        <p><strong>Shop Mobile:</strong> <?= htmlspecialchars($shop_info['mobile'] ?? 'N/A') ?></p>
        <p><strong>Service Type:</strong> <?= htmlspecialchars($_SESSION['service_type']) ?></p>
        <p><strong>Locality:</strong> <?= htmlspecialchars($_SESSION['locality']) ?></p>
        <p><strong>Vehicle Type:</strong> <?= htmlspecialchars($_SESSION['vehicle_type']) ?></p>
        <p><strong>Authorization Status:</strong> <?= htmlspecialchars($_SESSION['is_authorized']) ?></p>
        <p><strong>Fuel Type:</strong> <?= htmlspecialchars($_POST['fuel_type']) ?></p>
        <p><strong>Engine Oil Selection:</strong> <?= htmlspecialchars($_SESSION['engine_oil_selection']) ?></p>
        <p><strong>Vehicle Name and Number Plate:</strong> <?= htmlspecialchars($_SESSION['number_name']) ?></p>
        <p><strong>Spare Tyre Needed:</strong> <?= htmlspecialchars($_SESSION['spare_tyre']) ?></p>
        <?php if (isset($_SESSION['tyre_image'])): ?>
            <p><strong>Tyre Image:</strong> <img src="<?= htmlspecialchars($_SESSION['tyre_image']) ?>" alt="Tyre Image" style="max-width: 200px; height: auto;"></p>
        <?php endif; ?>
    </div>

    <form action="form3.php" method="POST">
        <button type="submit" class="back-button">Back</button>
    </form>
</body>

</html>
