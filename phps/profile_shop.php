<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'shop' || !isset($_SESSION['shop_id'])) {
 
    header("Location: ../index.php");
    exit();
}



$conn = new mysqli("localhost", "root", "", "vrrh");
if ($conn->connect_error) {
    die("connection failed: " . $conn->connect_error);
}

$shop_username = $_SESSION['shop_username'];

$sql1 = "SELECT * FROM shopowners WHERE shop_name = ?";
$stmt = $conn->prepare($sql1);
$stmt->bind_param("s", $shop_username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User not found";
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['update'])) {
        // Update availability
        $newValue = $_POST['update'];
        $sql = "UPDATE shopowners 
                SET availability = ? 
                WHERE shop_name = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $newValue, $shop_username);

        if ($stmt->execute()) {
            echo "Availability updated successfully.";
        } else {
            echo "Error updating record: " . $stmt->error;
        }

        $stmt->close();
    } elseif (isset($_POST['update_details'])) {
        // Update account details
        $email = $_POST['email'];
        $locality = $_POST['locality'];
        $mechanics = $_POST['mechanics'];
        
        $sql = "UPDATE shopowners 
                SET email = ?, locality = ?, mechanics = ? 
                WHERE shop_name = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $email, $locality, $mechanics, $shop_username);

        if ($stmt->execute()) {
            echo "Account details updated successfully.";
        } else {
            echo "Error updating details: " . $stmt->error;
        }

        $stmt->close();
    } elseif (isset($_POST['delete_account'])) {
        // Delete account
        $sql = "DELETE FROM shopowners WHERE shop_name = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $shop_username);

        if ($stmt->execute()) {
            echo "Account deleted successfully.";
            session_destroy(); // Log the user out
            header("Location: ../VR HUB/index.php");
            exit();
        } else {
            echo "Error deleting account: " . $stmt->error;
        }

        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #222831;
            color: #eeeeee;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #393e46;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #76abae;
        }
        .box {
            margin-bottom: 20px;
            padding: 20px;
            background-color: #31363f;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #31363f;
            color: #eeeeee;
        }
        td {
            background-color: #222831;
            color: #eeeeee;
        }
        select, button, input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 4px;
            background-color: #76abae;
            color: #222831;
            cursor: pointer;
        }
        select:hover, button:hover, input:hover {
            background-color: #555e64;
        }
    </style>
</head>
<body>
    <div>
       <a href="../phps/shopdash.php"> <img src="../images/left-arrow.png" style="width:40px;height:40px;"></a>
    </div>
    <div class="container">
        <h1>Shop Profile</h1>
        <div class="box">
            <table>
                <tr>
                    <th>Shop Name</th>
                    <td><?php echo htmlspecialchars($user['shop_name']); ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                </tr>
                <tr>
                    <th>Locality</th>
                    <td><?php echo htmlspecialchars($user['locality']); ?></td>
                </tr>
                <tr>
                    <th>Service Type</th>
                    <td><?php echo htmlspecialchars($user['service_type']); ?></td>
                </tr>
                <tr>
                    <th>Mechanics</th>
                    <td><?php echo htmlspecialchars($user['mechanics']); ?></td>
                </tr>
                <tr>
                    <th>Is Authorized</th>
                    <td><?php echo htmlspecialchars($user['is_authorized']); ?></td>
                </tr>
                <tr>
                    <th>Registration Date</th>
                    <td><?php echo htmlspecialchars($user['registration_date']); ?></td>
                </tr>
                <tr>
                    <th>Availability</th>
                    <td><?php echo htmlspecialchars($user['availability']); ?></td>
                </tr>
            </table>
        </div>

        <!-- Update Availability -->
        <div class="box">
            <h2>Update Availability</h2>
            <form method="post">
                <label for="update">Update Availability:</label>
                <select name="update" id="update">
                    <option value="available">Available</option>
                    <option value="not-available">Not Available</option>
                    <option value="busy">Busy</option>
                </select>
                <button type="submit">Update Availability</button>
            </form>
        </div>

        <!-- Update Account Details -->
        <div class="box">
            <h2>Update Account Details</h2>
            <form method="post">
                <label for="email">Update Email:</label>
                <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                
                <label for="locality">Update Locality:</label>
                <input type="text" name="locality" id="locality" value="<?php echo htmlspecialchars($user['locality']); ?>" required>

                <label for="mechanics">Update Mechanics:</label>
                <input type="text" name="mechanics" id="mechanics" value="<?php echo htmlspecialchars($user['mechanics']); ?>" required>

                <button type="submit" name="update_details">Update Details</button>
            </form>
        </div>

        <!-- Delete Account -->
        <div class="box">
            <h2>Delete Account</h2>
            <form method="post">
                <button type="submit" name="delete_account" onclick="return confirm('Are you sure you want to delete your account?');">Delete Account</button>
            </form>
        </div>
    </div>
</body>
</html>
