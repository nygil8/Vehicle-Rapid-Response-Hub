<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "vrrh");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Assuming you get shop ID from the session or request
$shopId = $_GET['shop_id'];

// Fetch shop's location from the shops table
$sql = "SELECT locality FROM shopowners WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $shopId);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

// Return JSON response with the shop locality
echo json_encode($data);

$stmt->close();
$conn->close();
?>
