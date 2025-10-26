<?php
session_start();
$conn = new mysqli("localhost", "root", "", "vrrh");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $shop_id = $_POST['shop_id'];
    $contact_number = $_POST['contact_number'];
    $created_at = date('Y-m-d H:i:s');

    // Insert contact log into the database
    $sql = "INSERT INTO contact_logs (user_id, shop_id, contact_number, created_at) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiss", $user_id, $shop_id, $contact_number, $created_at);

    if ($stmt->execute()) {
        header("Location: taxi_service.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
