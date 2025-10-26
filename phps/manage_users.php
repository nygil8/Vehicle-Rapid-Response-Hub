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
$host = 'localhost';
$db = 'vrrh';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $user_id = $_POST['user_id'];
    
    $delete_sql = "DELETE FROM users WHERE User_id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $user_id);
    
    if ($stmt->execute()) {
        echo "<div class='message success'>User deleted successfully.</div>";
    } else {
        echo "<div class='message error'>Error deleting user: " . $conn->error . "</div>";
    }

    $stmt->close();
}

$allUsers = $conn->query("SELECT * FROM users ");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users & Requests</title>
    <style>
       
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f9fc;
            color: #333;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h1, h2 {
            text-align: center;
            color: #34495e;
            margin-bottom: 30px;
            font-size: 2.2em;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            background-color: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border-radius: 6px;
            overflow: hidden;
        }

        table thead {
            background-color: #2c3e50;
            color: #fff;
        }

        table th, table td {
            padding: 15px;
            text-align: left;
            font-size: 1em;
        }

        table th {
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        table tbody tr {
            transition: background-color 0.2s ease-in-out;
        }

        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tbody tr:hover {
            background-color: #ecf0f1;
        }

        table td {
            border-bottom: 1px solid #ddd;
        }

        button {
            padding: 8px 15px;
            background-color: #3498db;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        button:hover {
            background-color: #2980b9;
            transform: translateY(-3px);
        }

        button:active {
            transform: translateY(1px);
        }

        select {
            padding: 8px;
            font-size: 14px;
            border-radius: 5px;
            border: 1px solid #ccc;
            background-color: #fff;
            cursor: pointer;
        }

        form {
            display: inline-block;
        }

        .action-buttons {
            display: flex;
            justify-content: space-around;
            gap: 10px;
        }

        .delete-btn {
            background-color: #e74c3c;
        }

        .delete-btn:hover {
            background-color: #c0392b;
        }

        .view-btn {
            background-color: #1abc9c;
        }

        .view-btn:hover {
            background-color: #16a085;
        }

        .no-data {
            text-align: center;
            color: #7f8c8d;
            font-style: italic;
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
<div style="display: flex;justify-content:flex-start;align-items:flex-start;flex-direction:row;margin-right:1000px;margin-top:10px;">
      <button class="back-button" onclick="goBack()">Go Back</button>
      </div>
    <div class="container">

        <section id="manage-users">
            <h2>Manage Existing Users</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($allUsers->num_rows > 0) { ?>
                        <?php while ($row = $allUsers->fetch_assoc()) { ?>
                            <tr>
                                <td><?= $row['User_id'] ?></td>
                                <td><?= $row['Username'] ?></td>
                                <td><?= $row['email'] ?></td>
                                <td><?= ucfirst($row['role']) ?></td>
                                <td class="action-buttons">
                                    <form method="post" action="view_user_details.php">
                                        <input type="hidden" name="user_id" value="<?= $row['User_id'] ?>">
                                        <button type="submit" class="view-btn">View User</button>
                                    </form>
                                    <form method="post">
                                        <input type="hidden" name="user_id" value="<?= $row['User_id'] ?>">
                                        <button type="submit" class="delete-btn" name="delete" onclick="return confirm('Are you sure you want to delete this user?');">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="5" class="no-data">No users found.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </div>
<script>
      function goBack() {
            window.history.back();
        }
</script>
</body>

</html>
