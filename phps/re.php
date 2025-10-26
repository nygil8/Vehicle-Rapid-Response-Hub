<?php
session_start();

// Connect to your database
$conn = new mysqli("localhost", "root", "", "vrrh");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the user is logged in and has the 'user' role
if (isset($_SESSION['role']) && $_SESSION['role'] == 'user') {
    // Redirect logged-in users to the appropriate page
    header("location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $shop_id = $_POST["shop_id"];
    $user_id = $_SESSION['user_id']; // Assuming user_id is stored in the session
    $username = $_SESSION['username'];
    $mobile_no = $_POST["mobile_no"];
    $email = $_POST["email"];
    $locality = $_POST["locality"];
    $service_type = $_POST["service_type"];
    $descriptions = $_POST["descriptions"];
    $shop_type = $_POST["shop_type"];
    $vehicle_type = $_POST["vehicle_type"];
    $address = $_POST["address"];
    $vehicle_details = json_encode($_POST["vehicle_details"]);

    // Prepare and execute the SQL statement
    $sql = "INSERT INTO service_requests (shop_id, user_id, Username, mobile_no, email, locality, service_type, descriptions, shop_type, vehicle_type, address, vehicle_details) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("iissssssssss", $shop_id, $user_id, $username, $mobile_no, $email, $locality, $service_type, $descriptions, $shop_type, $vehicle_type, $address, $vehicle_details);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo "Data inserted successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
}

$conn->close();
?>