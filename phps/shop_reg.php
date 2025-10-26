<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        throw new Exception('Invalid request method.');
    }

    // Retrieve and sanitize user inputs
    $shop_id = trim($_POST['shopname']);
    $password = $_POST['password'];
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']); 
    $address = trim($_POST['address']);
    $shoptype = $_POST['shoptype'];
    $date = $_POST['date_of_reg'];
    $service = $_POST['service'];
    $vehicletype = $_POST['vehicletype'];
    $mechanics = intval($_POST['mechanics']); 
    $vehicle_name = isset($_POST['vehicle-name']) ? $_POST['vehicle-name'] : null;

    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $registration_status = 'Pending'; 
  

    $conn = new mysqli("localhost", "root", "", "vrrh");
    if ($conn->connect_error) {
        throw new Exception('Connection failed: ' . $conn->connect_error);
    }

    $sql = "INSERT INTO shopowners (shop_name, `password`, email, mobile, locality, service_type, vehicle_type, mechanics, is_authorized, registration_date, vehicle_name, registration_status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception('Preparation failed: ' . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param("sssssssssdss", 
        $shop_id, 
        $hashed_password, 
        $email, 
        $mobile, 
        $address, 
        $service,
        $vehicletype,
        $mechanics, 
        $shoptype, 
        $date,
        $vehicle_name, 
        $registration_status, 
   
    );

    // Execute statement
    if (!$stmt->execute()) {
        throw new Exception('Error executing statement: ' . $stmt->error);
    } else {
        echo "Registration submitted. Waiting for admin approval.";
    }

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
   
    echo 'Caught exception: ',  $e->getMessage(), "\n";
}
?>
