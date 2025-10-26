<?php
session_start();
$_userid = $_SESSION['user_id'] ?? null;

if (is_null($_userid)) {
    die("User not logged in. Please log in first.");
}

$conn = new mysqli("localhost", "root", "", "vrrh");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$shops = [];  // Array to store shop results

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    // Get the input from the form
    $service_type = $_POST['service_type'];
    $locality = $_POST['locality'];
    $vehicle_type = $_POST['vehicle_type'];
    $is_authorized = $_POST['is_authorized'];

    // Query to search shops based on the four categories
    $sql = "SELECT shop_id, shop_name, mobile FROM shopowners 
                WHERE service_type = ? AND locality = ? AND vehicle_type = ? AND is_authorized = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $service_type, $locality, $vehicle_type, $is_authorized);
    $stmt->execute();
    $result = $stmt->get_result();

    // Store fetched shops in the $shops array
    while ($row = $result->fetch_assoc()) {
        $shops[] = $row;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Shop</title>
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
            background-color: #25D366;
            /* WhatsApp color */
            margin-top: 10px;
        }

        .whatsapp-button:hover {
            background-color: #128C7E;
        }
    </style>
</head>

<body>

    <h2>Select Shop</h2>
    <button onclick="location.href='form2.php';">Back</button>

    <?php if (!empty($shops)): ?>
        <h2>Select Shop</h2>
        <form action="" method="POST">
            <label for="shop_id">Select Shop:</label>
            <select name="shop_id" id="shop_id" required>
                <option value="">Select Shop</option>
                <?php foreach ($shops as $shop): ?>
                    <option value="<?= htmlspecialchars($shop['shop_id']) ?>" data-mobile="<?= htmlspecialchars($shop['mobile']) ?>">
                        <?= htmlspecialchars($shop['shop_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" name="request">Select Shop</button>
        </form>
    <?php else: ?>
        <p>No shops found. Please refine your search.</p>
    <?php endif; ?>

</body>

</html>
