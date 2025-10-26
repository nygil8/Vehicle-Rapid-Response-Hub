<?php
session_start();
$userId = $_SESSION['user_id'];

// Connect to the database
$conn = new mysqli("localhost", "root", "", "vrrh");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to fetch user's latitude and longitude
$sql = "SELECT request_id, Username, service_type, vehicle_type, lattitude, longitude FROM service_requests WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

// Check if user location data is found
if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();
    // Output HTML directly along with debugging for latitude and longitude
    echo "<div><strong>Request ID:</strong> " . htmlspecialchars($data['request_id']) . "</div>";
    echo "<div><strong>Name:</strong> " . htmlspecialchars($data['Username']) . "</div>";
    echo "<div><strong>Service:</strong> " . htmlspecialchars($data['service_type']) . "</div>";
    echo "<div><strong>Vehicle Type:</strong> " . htmlspecialchars($data['vehicle_type']) . "</div>";
    echo "<script>var userLocation = [" . htmlspecialchars($data['longitude']) . ", " . htmlspecialchars($data['latitude']) . "]; console.log('User Location:', userLocation);</script>";
} else {
    echo "<p>User location not found.</p>";
}

$stmt->close();
$conn->close();
?>
