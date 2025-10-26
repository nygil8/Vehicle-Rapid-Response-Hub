<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user' || !isset($_SESSION['user_id'])) {
    header("location: ../index.php");
    exit();
}
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: ../index.php");
    exit();
}
echo $_userid = $_SESSION['user_id'];
$conn = new mysqli("localhost", "root", "", "vrrh");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE User_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();

if ($user_result->num_rows === 0) {
    die("No user found.");
}

$user = $user_result->fetch_assoc();

// Store user data in session
$_SESSION['username'] = $user['Username'];
$_SESSION['email'] = $user['email'];
$_SESSION['mobile_no'] = $user['mobile_no'];

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Information</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e9ecef;
            /* Light grey background */
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        h2 {
            color: #343a40;
            /* Darker text */
            margin-bottom: 20px;
            font-size: 2.5em;
            /* Larger heading */
        }

        .card {
            background-color: #fff;
            /* White background for the card */
            border: 1px solid #ddd;
            /* Light border */
            border-radius: 8px;
            /* Rounded corners */
            padding: 20px;
            width: 100%;
            max-width: 500px;
            /* Max width for larger screens */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            /* Shadow effect */
            transition: transform 0.3s;
        }

        .card:hover {
            transform: scale(1.02);
            /* Slight scale on hover */
        }

        p {
            background-color: #f8f9fa;
            /* Light background for text */
            border: 1px solid #ced4da;
            /* Border color */
            border-radius: 5px;
            /* Rounded corners */
            padding: 15px;
            margin: 10px 0;
            font-size: 1.2em;
            /* Increase font size */
        }

        form {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            /* Space buttons evenly */
        }

        button {
            background-color: #28a745;
            /* Green button */
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s, transform 0.2s;
            flex: 1;
            /* Make buttons take equal space */
            margin: 0 5px;
            /* Add margin between buttons */
        }

        button:hover {
            background-color: #218838;

            transform: translateY(-2px);

        }

        .back-button {
            background-color: #dc3545;
        }

        .back-button:hover {
            background-color: #c82333;
            /* Darker red on hover */
        }

        @media (max-width: 600px) {
            h2 {
                font-size: 2em;
                /* Responsive heading */
            }

            .card {
                padding: 15px;
                /* Adjust padding on smaller screens */
            }

            p {
                font-size: 1em;
                /* Adjust font size for smaller screens */
            }

            button {
                padding: 8px;
                /* Smaller padding for buttons */
            }
        }
    </style>
</head>

<body>

    <div class="card">
        <h2>User Information</h2>
        <p>Name: <?= htmlspecialchars($user['Username']) ?></p>
        <p>Email: <?= htmlspecialchars($user['email']) ?></p>
        <p>Mobile: <?= htmlspecialchars($user['mobile_no']) ?></p>

        <form action="form2.php" method="POST">
            <!-- Hidden input field to pass user_id -->
            <input type="hidden" name="user_id" value="<?= htmlspecialchars($user['User_id']) ?>">
            <button type="submit">Next</button>
        </form>


        <button class="back-button" onclick="location.href='userdash.php';">Back</button>
        <button onclick="location.href='logout.php';">Logout</button>
    </div>

</body>

</html>