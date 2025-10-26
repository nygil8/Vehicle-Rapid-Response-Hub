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

// Handling user inquiries, complaints, and requests (inquiries table)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['inquiry_id'])) {
    $inquiry_id = $_POST['inquiry_id'];
    $response_text = $_POST['response_text'];
    $admin_id = 1; // Replace with dynamic admin ID (e.g., session)
    $response_date = date('Y-m-d H:i:s');
    
    // Insert response into the responses table
    $stmt = $conn->prepare("INSERT INTO responses (item_id, item_type, response_text, response_date, admin_id) VALUES (?, 'inquiry', ?, ?, ?)");
    $stmt->bind_param("issi", $inquiry_id, $response_text, $response_date, $admin_id);
    $stmt->execute();
    $stmt->close();
}


// Sorting: Check if a sorting parameter is set, otherwise default to 'low_rating'
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'low_rating';

// Sorting logic: Adjust SQL query for sorting
switch ($sort) {
    case 'low_rating':
        $order_by = 'f.rating_value ASC'; 
        break;
    case 'high_rating':
        $order_by = 'f.rating_value DESC'; 
        break;
    case 'average_rating':
        
        $order_by = '(SELECT AVG(f2.rating_value) FROM feedback f2 WHERE f2.shop_id = f.shop_id) ASC';
        break;
    default:
        $order_by = 'f.rating_value ASC'; 
}


$items_sql = "
    SELECT f.feedback_id, f.shop_id, f.Username, f.rating_value, f.comments, f.review_date, s.shop_name, 
           (SELECT AVG(f2.rating_value) FROM feedback f2 WHERE f2.shop_id = f.shop_id) AS avg_rating
    FROM feedback f
    LEFT JOIN responses res ON f.feedback_id = res.feedback_id AND res.item_type = 'feedback'
    JOIN shopowners s ON f.shop_id = s.shop_id
    WHERE res.response_id IS NULL
    ORDER BY $order_by
";

$items_result = $conn->query($items_sql);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        /* Reset and base styling */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f7f6;
            color: #333;
            line-height: 1.6;
        }

        /* Container styling */
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            font-size: 2.5em;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        /* Box styling */
        .box {
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .box h2 {
            font-size: 1.8em;
            margin-bottom: 20px;
            color: #34495e;
        }

        /* Feedback and Review styling */
        .item {
            padding: 20px;
            border-bottom: 1px solid #ddd;
            margin-bottom: 20px;
        }

        .item:last-child {
            border-bottom: none;
        }

        .item p {
            margin: 10px 0;
        }

        .item strong {
            color: #2c3e50;
        }

        /* Star rating styling */
        .stars {
            color: #ffd700;
            font-size: 1.5em;
        }

        /* Sort options styling */
        .sort-options {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

        .sort-options select {
            padding: 8px 12px;
            font-size: 1em;
            border-radius: 6px;
            border: 1px solid #ccc;
            background-color: #fff;
            cursor: pointer;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        .sort-options select:focus {
            border-color: #3498db;
            background-color: #f0f7ff;
            outline: none;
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
        /* Responsive design for smaller screens */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            .item {
                padding: 15px;
            }

            h1 {
                font-size: 2em;
            }

            .sort-options {
                justify-content: center;
                margin-bottom: 15px;
            }

            button {
                padding: 8px 15px;
                font-size: 0.9em;
            }

            .response-form textarea {
                padding: 12px;
            }
        }
    </style>
</head>

<body>
<div style="display: flex;justify-content:flex-start;align-items:flex-start;flex-direction:row;margin-right:1000px;margin-top:10px;">
      <button class="back-button" onclick="goBack()">Go Back</button>
      </div>
    <div class="container">
        <h1>Admin Dashboard</h1>

        <!-- Sorting form -->
        <div class="sort-options">
            <form method="GET" action="">
                <label for="sort">Sort by Rating:</label>
                <select name="sort" id="sort" onchange="this.form.submit()">
                    <option value="low_rating" <?php if ($sort == 'low_rating') echo 'selected'; ?>>Low to High</option>
                    <option value="high_rating" <?php if ($sort == 'high_rating') echo 'selected'; ?>>High to Low</option>
                    <option value="average_rating" <?php if ($sort == 'average_rating') echo 'selected'; ?>>Average Rating</option>
                </select>
            </form>
        </div>

        <!-- Display Pending Feedback and Reviews Needing Response -->
        <div class="box">
            <h2>Pending Feedback and Reviews</h2>
            <?php if ($items_result->num_rows > 0): ?>
                <?php while ($item = $items_result->fetch_assoc()): ?>
                    <div class="item">
                        <p><strong>Shop:</strong> <?php echo htmlspecialchars($item['shop_name']); ?> </p>
                        <p><strong>User:</strong> <?php echo htmlspecialchars($item['Username']); ?></p>
                        <?php if (!empty($item['rating_value'])): ?>
                            <p class="stars">
                                <strong>Rating:</strong>
                                <?php
                                $rating = (int)$item['rating_value'];
                                for ($i = 0; $i < 5; $i++) {
                                    echo $i < $rating ? "★" : "☆";
                                }
                                ?>
                            </p>
                        <?php endif; ?>
                        <p><strong>Comments:</strong> <?php echo htmlspecialchars($item['comments']); ?></p>
                        <p><strong>Date:</strong> <?php echo htmlspecialchars($item['review_date']); ?></p>
                    
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No pending feedback or reviews.</p>
            <?php endif; ?>
        </div>
    </div>
    <script>
        function goBack() {
            window.history.back();
        }
    </script>
</body>

</html>
