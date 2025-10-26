<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "taxi_booking";

$conn = new mysqli($servername, $username, $password, $dbname);

// Get booking details
$data = json_decode(file_get_contents("php://input"), true);
$taxi_id = $data['taxi_id'];
$userLocation = $data['user_location'];
$destination = $data['destination'];

// Insert booking record
$sql = "INSERT INTO bookings (taxi_id, user_location, destination, status) 
        VALUES ($taxi_id, '$userLocation', '$destination', 'Pending')";

if ($conn->query($sql) === TRUE) {
    $response = ['status' => 'Booking Confirmed'];
} else {
    $response = ['status' => 'Booking Failed'];
}

echo json_encode($response);

$conn->close();
?>
