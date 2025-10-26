<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'shop'){
    header("Location: index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "vrrh");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM request WHERE status = 'pending'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $shops = $result->fetch_all(MYSQLI_ASSOC);
} else {
    echo "No pending requests found.";
    exit();
}
?>

<html>
<head>
    <title>Requests</title>
</head>
<body>
    <div>
        <h1>Pending Requests</h1>
        <table border="1">
            <tr>
                <th>Username</th>
                <th>Request ID</th>
                <th>Service ID</th>
            </tr>
            <?php foreach ($shops as $shop) { ?>
            <tr>
                <td><?php echo htmlspecialchars($shop['user_id']); ?></td>
                <td><?php echo htmlspecialchars($shop['requestid']); ?></td>
                <td><?php echo htmlspecialchars($shop['serviceid']); ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
