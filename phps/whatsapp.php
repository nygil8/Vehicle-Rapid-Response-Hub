<?php

$_userid = $_SESSION['user_id'];

if (is_null($_userid)) {
    die("User not logged in. Please log in first.");
}

$conn = new mysqli("localhost", "root", "", "vrrh");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo $_userid;
echo $_SESSION['fuel_type']; 
echo $_SESSION['engine_oil_selection'];
echo $_SESSION['number_name'];
echo $_SESSION['spare_tyre'];
echo $tyre_image;
echo $_SESSION['shop_id'];
$mobile_no = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['shop_id'])) {
        $_SESSION['shop_id'] = $_POST['shop_id'];
        $_shopid = $_SESSION['shop_id'];

        $tyre_image = isset($_SESSION['tyre_image']) ? $_SESSION['tyre_image'] : null;

        $sql = "INSERT INTO service_requests (User_id, fuel_type, engine_oil, number_name, spare_tyre, tyre_image, shop_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssssi",
            $_userid,
            $_SESSION['fuel_type'],
            $_SESSION['engine_oil_selection'],
            $_SESSION['number_name'],
            $_SESSION['spare_tyre'],
            $tyre_image,
            $_shopid 
        );

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Service request created successfully.";
        } else {
            $_SESSION['error_message'] = "Error creating service request: " . $stmt->error;
        }

        // Now fetch the mobile number after successfully inserting
        $stmt = $conn->prepare("SELECT mobile FROM shopowners WHERE shop_id = ?");
        $stmt->bind_param("i", $_shopid); // Use $_shopid
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $shop = $result->fetch_assoc();
            $mobile_no = $shop['mobile'];
        } else {
            $_SESSION['error_message'] = "No shop found with the given ID.";
        }

        $stmt->close();
    } else {
        $_SESSION['error_message'] = "Shop ID is not set.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Request Confirmation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 2em;
            text-align: center;
        }

        .card {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .success-message {
            color: green;
            margin-bottom: 15px;
            text-align: center;
        }

        .error-message {
            color: red;
            margin-bottom: 15px;
            text-align: center;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
            transition: background-color 0.3s, transform 0.2s;
        }

        button:hover {
            background-color: #45a049;
            transform: scale(1.05);
        }

        .whatsapp-button {
            background-color: #25D366; /* WhatsApp color */
            margin-top: 10px;
        }

        .whatsapp-button:hover {
            background-color: #128C7E;
        }
    </style>
</head>
<body>

    <h2>Service Request Confirmation</h2>

    <div class="card">
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="success-message"><?= htmlspecialchars($_SESSION['success_message']) ?></div>
            <?php unset($_SESSION['success_message']); ?>
        <?php elseif (isset($_SESSION['error_message'])): ?>
            <div class="error-message"><?= htmlspecialchars($_SESSION['error_message']) ?></div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <!-- WhatsApp Button -->
        <?php if ($mobile_no): ?>
            <a href="https://wa.me/<?= htmlspecialchars($mobile_no) ?>?text=I'm%20on%20my%20way!" target="_blank">
                <button class="whatsapp-button"><i class="fab fa-whatsapp"></i> Send Message on WhatsApp</button>
            </a>
        <?php endif; ?>

        <button onclick="location.href='form3.php';">Back</button>
    </div>

</body>
</html>
