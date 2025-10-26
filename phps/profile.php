<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user' || !isset($_SESSION['user_id'])) {
    header("location: index.php");
    exit();
}
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: index.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "vrrh");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['username'];

$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
    } else {
        echo "No user found.";
        exit();
    }
} else {
    echo "Statement preparation failed: " . $conn->error;
    exit();
}

// Update Profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update'])) {
        $email = $_POST['email'];
        $phone = $_POST['phone'];

        $update_sql = "UPDATE users SET email = ?, mobile_no = ? WHERE username = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("sss", $email, $phone, $user_id);

        if ($update_stmt->execute()) {
            header("Location: profile.php"); // Refresh page after update
            exit();
        } else {
            echo "Update failed: " . $conn->error;
        }
    }

    // Delete Profile
    if (isset($_POST['delete'])) {
        $delete_sql = "DELETE FROM users WHERE username = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("s", $user_id);

        if ($delete_stmt->execute()) {
            session_destroy();
            header("Location: ../VR HUB/index.php");
            exit();
        } else {
            echo "Delete failed: " . $conn->error;
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #1e1e1e; /* Dark background */
            color: #e0e0e0;
            margin: 0;
            padding: 0;
        }

        .profile-container {
            max-width: 800px;
            margin: 50px auto;
            background-color: #333; /* Dark card background */
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5); /* Soft shadow */
        }

        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .profile-header img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid #ff9800; /* Orange border for profile image */
            margin-bottom: 20px;
        }

        h1 {
            font-size: 28px;
            font-weight: bold;
            color: #ff9800; /* Accent color */
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            font-size: 16px;
        }

        th {
            background-color: #444; /* Darker background for table headers */
            color: #ff9800;
        }

        td {
            background-color: #2c2c2c; /* Darker table background */
        }

        .form-label {
            font-size: 16px;
            font-weight: 600;
        }

        .form-control {
            background-color: #2c2c2c; /* Input dark background */
            border: 1px solid #555;
            color: #e0e0e0;
            padding: 10px;
            font-size: 16px;
        }

        .form-control:focus {
            border-color: #ff9800;
            box-shadow: none;
        }

        .btn-primary, .btn-danger {
            width: 100%;
            font-size: 16px;
            padding: 10px;
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .btn-primary:hover {
            background-color: #ff9800;
            border-color: #ff9800;
        }

        .btn-danger:hover {
            background-color: #e60000;
        }

        .footer-text {
            text-align: center;
            font-size: 14px;
            margin-top: 20px;
            color: #999;
        }

        .footer-text a {
            color: #ff9800;
            text-decoration: none;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div>
       <a href="../phps/userdash.php"> <img src="../images/left.png" style="width: 40px;height:40px;margin-left: 30px;margin-top: 30px;"></a>
    </div>
    <div class="profile-container">
        <div class="profile-header">
            <img src="../images/contact.png" alt="Profile Image">
            <h1>User Profile</h1>
        </div>

        <table class="table table-dark table-bordered">
            <tr>
                <th>User ID</th>
                <td><?php echo htmlspecialchars($user['Username']); ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
            </tr>
            <tr>
                <th>Phone</th>
                <td><?php echo htmlspecialchars($user['mobile_no']); ?></td>
            </tr>
        </table>

        <!-- Update and Delete Form -->
        <form method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Update Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Update Phone</label>
                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user['mobile_no']); ?>" required>
            </div>

            <button type="submit" name="update" class="btn btn-primary">Update Profile</button>
            <button type="submit" name="delete" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete your profile?')">Delete Profile</button>
        </form>

        
    </div>

    <!-- Bootstrap JS + Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</body>

</html>
