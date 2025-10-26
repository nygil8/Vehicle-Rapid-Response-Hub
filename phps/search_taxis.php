<?php
header('Content-Type: application/json');
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "taxi_booking_system";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$data = json_decode(file_get_contents("php://input"), true);
$userLocation = $data['userLocation'];
$destination = $data['destination'];


$radius = 5; 

$sql = "SELECT taxis.license_plate, drivers.name AS driver_name, drivers.phone, drivers.rating, taxis.location 
        FROM taxis
        INNER JOIN drivers ON taxis.id = drivers.taxi_id
        WHERE taxis.availability_status = 1 AND ST_Distance_Sphere(POINT(taxis.lat, taxis.lng), POINT($latitude, $longitude)) < ($radius * 1000)";

$result = $conn->query($sql);

$taxis = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $taxis[] = [
            'license_plate' => $row['license_plate'],
            'driver_name' => $row['driver_name'],
            'phone' => $row['phone'],
            'rating' => $row['rating'],
            'location' => $row['location']
        ];
    }
}

echo json_encode($taxis);
$conn->close();
?>
