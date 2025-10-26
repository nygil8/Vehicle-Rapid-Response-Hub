<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin' || !isset($_SESSION['admin_id'])) {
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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['inquiry_id'])) {
    $inquiry_id = $_POST['inquiry_id'];
    $response_text = $_POST['response_text'];
    $admin_id = $_SESSION['admin_id'];
    $response_date = date('Y-m-d H:i:s');
    
    // Check which button was clicked and set the status accordingly
    if (isset($_POST['mark_in_progress'])) {
        $status = 'in_progress';
    } elseif (isset($_POST['mark_resolved'])) {
        $status = 'resolved';
    }

    // Update the inquiries table with the new status
    $update_inquiry_stmt = $conn->prepare("UPDATE inquiries SET status = ? WHERE inquiry_id = ?");
    $update_inquiry_stmt->bind_param("si", $status, $inquiry_id);
    $update_inquiry_stmt->execute();
    $update_inquiry_stmt->close();

    // Insert a response into the responses table
    $stmt = $conn->prepare("INSERT INTO responses (inquiry_id, item_type, response_text, response_date, admin_id) VALUES (?, 'inquiry', ?, ?, ?)");
    $stmt->bind_param("issi", $inquiry_id, $response_text, $response_date, $admin_id);
    $stmt->execute();
    $stmt->close();
}

$user_inquiries_sql = "
    SELECT i.inquiry_id, i.role, i.subject, i.name, i.created_at, i.message, i.status, u.Username
    FROM inquiries i
    JOIN users u ON i.user_id = u.User_id
    WHERE i.role = 'user' AND i.status = 'pending'
";
$user_inquiries_result = $conn->query($user_inquiries_sql);

$shop_inquiries_sql = "
    SELECT i.inquiry_id, i.role, i.subject, i.name, i.created_at, i.message, i.status, s.shop_name
    FROM inquiries i
    JOIN shopowners s ON i.user_id = s.shop_id
    WHERE i.role = 'shop' AND i.status = 'pending'
";
$shop_inquiries_result = $conn->query($shop_inquiries_sql);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inquiries Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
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

        h1,
        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 2em;
            color: #333;
        }

        .tab-container {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .tab {
            padding: 10px 20px;
            margin: 0 10px;
            cursor: pointer;
            border-radius: 5px;
            background-color: #3498db;
            color: white;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .tab:hover {
            background-color: #2980b9;
        }

        .inquiry-section {
            margin-bottom: 40px;
        }

        .inquiry-box {
            padding: 20px;
            background-color: #f9f9f9;
            border: 1px solid #ccc;
            margin-bottom: 20px;
            border-radius: 8px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .inquiry-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .inquiry-box h3 {
            margin-top: 0;
            color: #333;
        }

        .inquiry-details {
            margin-bottom: 10px;
        }

        .inquiry-details p {
            margin: 5px 0;
            color: #555;
        }

        .response-form textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .response-form button {
            padding: 10px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .response-form button:hover {
            background-color: #45a049;
        }

        .no-inquiries {
            text-align: center;
            color: #888;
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
        <h1>Inquiries Management</h1>

        <div class="tab-container">
            <div class="tab" onclick="showSection('user-inquiries')">User Inquiries</div>
            <div class="tab" onclick="showSection('shop-inquiries')">Shop Inquiries</div>
        </div>

        <div class="inquiry-section" id="user-inquiries">
            <h2>User Inquiries</h2>
            <?php if ($user_inquiries_result->num_rows > 0): ?>
                <?php while ($inquiry = $user_inquiries_result->fetch_assoc()): ?>
                    <div class="inquiry-box">
                        <h3>Inquiry from User: <?php echo htmlspecialchars($inquiry['Username']); ?></h3>
                        <div class="inquiry-details">
                            <p><strong>Subject:</strong> <?php echo htmlspecialchars($inquiry['subject']); ?></p>
                            <p><strong>Inquiry:</strong> <?php echo htmlspecialchars($inquiry['message']); ?></p>
                            <p><strong>Request Date:</strong> <?php echo htmlspecialchars($inquiry['created_at']); ?></p>
                        </div>
                        <form method="POST" class="response-form">
                            <textarea name="response_text" rows="3" placeholder="Respond to this inquiry..." required></textarea>
                            <input type="hidden" name="inquiry_id" value="<?php echo $inquiry['inquiry_id']; ?>">
                            <button type="submit" name="mark_in_progress">Mark as In Progress</button>
                            <button type="submit" name="mark_resolved">Mark as Resolved</button>
                        </form>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="no-inquiries">No open inquiries from users.</p>
            <?php endif; ?>
        </div>

        <div class="inquiry-section" id="shop-inquiries" style="display:none;">
            <h2>Shop Inquiries</h2>
            <?php if ($shop_inquiries_result->num_rows > 0): ?>
                <?php while ($inquiry = $shop_inquiries_result->fetch_assoc()): ?>
                    <div class="inquiry-box">
                        <h3>Inquiry from Shop: <?php echo htmlspecialchars($inquiry['shop_name']); ?></h3>
                        <div class="inquiry-details">
                            <p><strong>Subject:</strong> <?php echo htmlspecialchars($inquiry['subject']); ?></p>
                            <p><strong>Inquiry:</strong> <?php echo htmlspecialchars($inquiry['message']); ?></p>
                            <p><strong>Request Date:</strong> <?php echo htmlspecialchars($inquiry['created_at']); ?></p>
                        </div>
                        <form method="POST" class="response-form">
                            <textarea name="response_text" rows="3" placeholder="Respond to this inquiry..." required></textarea>
                            <input type="hidden" name="inquiry_id" value="<?php echo $inquiry['inquiry_id']; ?>">
                            <button type="submit" name="mark_in_progress">Mark as In Progress</button>
                            <button type="submit" name="mark_resolved">Mark as Resolved</button>
                        </form>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="no-inquiries">No open inquiries from shops.</p>
            <?php endif; ?>
        </div>

    </div>

    <script>
        function showSection(sectionId) {
            document.getElementById('user-inquiries').style.display = 'none';
            document.getElementById('shop-inquiries').style.display = 'none';
            document.getElementById(sectionId).style.display = 'block';
        }

        function goBack() {
            window.history.back();
        }
    </script>
</body>

</html>
