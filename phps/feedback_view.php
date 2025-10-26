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

$shop_name = $_SESSION['shop_username'];
$sql = "SELECT username, shop_name, comments, rating_value FROM feedback WHERE shop_name = ?";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("s", $shop_name);
    $stmt->execute();
    $result = $stmt->get_result();

    $feedbacks = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $feedbacks[] = $row; // Store each row in the array
        }
    }
    $stmt->close();
} else {
    echo "Failed to prepare statement: " . $conn->error;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedbacks</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Poppins:wght@600&display=swap');

        body {
            background-color: #f5f5f5;
            color: #31363f;
            font-family: 'Roboto', sans-serif;
            padding: 20px;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 32px;
            color: #31363f;
            margin-bottom: 20px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .feedback-container {
            background-color: #ffffff;
            border: 2px solid #31363f;
            border-radius: 15px;
            padding: 20px;
            margin: 15px 0;
            width: 90%;
            max-width: 800px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, background-color 0.3s ease;
            transform: scale(1);
        }

        .feedback-container:hover {
            background-color: #e0f7fa;
            transform: scale(1.02);
        }

        .feedback-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #31363f;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .username {
            font-weight: 600;
            color: #76abae;
            font-size: 18px;
            font-family: 'Poppins', sans-serif;
        }

        .rating {
            background-color: #76abae;
            color: #ffffff;
            border-radius: 20px;
            padding: 8px 15px;
            font-size: 16px;
            font-weight: 500;
        }

        .feedback-content {
            margin-top: 15px;
            line-height: 1.6;
        }

        .feedback-content strong {
            color: #00796b;
            font-weight: 500;
        }

        @media (max-width: 600px) {
            .feedback-container {
                padding: 15px;
            }

            h2 {
                font-size: 24px;
            }

            .username {
                font-size: 16px;
            }

            .rating {
                font-size: 14px;
                padding: 6px 10px;
            }
        }
    </style>
</head>

<body>

    <h2>Feedbacks</h2>
    <div>
        <a href="../phps/shopdash.php"> <img src="../images/left-arrow.png" style="width:40px;height:40px;"></a>
    </div>
    <?php if (!empty($feedbacks)) : ?>
        <?php foreach ($feedbacks as $row) : ?>
            <div class="feedback-container">
                <div class="feedback-header">
                    <span class="username"><?php echo htmlspecialchars($row['username']); ?></span>
                    <span class="rating"><?php echo htmlspecialchars($row['rating_value']); ?> / 5</span>
                </div>
                <div class="feedback-content">
                    <strong>Shop Name:</strong> <?php echo htmlspecialchars($row['shop_name']); ?><br>
                    <strong>Feedback:</strong> <?php echo htmlspecialchars($row['comments']); ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else : ?>
        <p>No feedbacks found.</p>
    <?php endif; ?>
</body>

</html>