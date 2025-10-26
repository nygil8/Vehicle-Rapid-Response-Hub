<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "vrrh");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $locality = $_POST['locality'] ?? '';
    $service_type = $_POST['service'] ?? '';
    $vehicle_type = $_POST['vehicleType'] ?? '';
    $shop_type = $_POST['shopType'] ?? '';

    // Prepare SQL query with filters
    $query = "SELECT * FROM shopowners WHERE locality = ? AND service_type = ? AND vehicle_type = ? AND is_authorized = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssss", $locality, $service_type, $vehicle_type, $shop_type);

    // Execute the query
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if any shops match the criteria
    if ($result->num_rows > 0) {
        echo '<div class="shop-results">';
        while ($row = $result->fetch_assoc()) {
            echo '<div class="shop-card">';
            echo '<h3>' . htmlspecialchars($row['shop_name']) . '</h3>';
            echo '<p>Owner: ' . htmlspecialchars($row['owner_name']) . '</p>';
            echo '<p>Locality: ' . htmlspecialchars($row['locality']) . '</p>';
            echo '<p>Service Type: ' . htmlspecialchars($row['service_type']) . '</p>';
            echo '<p>Vehicle Type: ' . htmlspecialchars($row['vehicle_type']) . '</p>';
            echo '<p>Mechanics Available: ' . htmlspecialchars($row['mechanics']) . '</p>';
            echo '<p>Status: ' . htmlspecialchars($row['availability']) . '</p>';
            echo '<button type="button" onclick="selectShop(' . $row['shop_id'] . ', \'' . htmlspecialchars($row['shop_name']) . '\', \'' . htmlspecialchars($row['mobile']) . '\')">Select Shop</button>';
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo '<p>No shops found matching your criteria.</p>';
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}
