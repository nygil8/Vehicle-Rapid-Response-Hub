<?php
session_start();
$conn = new mysqli("localhost", "root", "", "vrrh");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure request_id and other fields are set
if (isset($_POST['request_id'], $_POST['service_type'], $_POST['vehicle_type'], $_POST['locality'], $_POST['mobile_no'])) {
    $request_id = $_POST['request_id'];
    $service_type = $_POST['service_type'];
    $vehicle_type = $_POST['vehicle_type'];
    $locality = $_POST['locality'];
    $mobile_no = $_POST['mobile_no'];

    // Update the request details
    $sql = "UPDATE service_requests SET service_type = ?, vehicle_type = ?, locality = ?, mobile_no = ? WHERE request_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $service_type, $vehicle_type, $locality, $mobile_no, $request_id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Request updated successfully.";
    } else {
        $_SESSION['error_message'] = "Failed to update the request.";
    }

    $stmt->close();
} else {
    $_SESSION['error_message'] = "Invalid request data.";
}

$conn->close();
header("Location: ../request/request_status.php");
exit();
?>
