<?php
session_start();
$conn = new mysqli("localhost", "root", "", "vrrh");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle the status update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input data
    $request_id = mysqli_real_escape_string($conn, $_POST['request_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $response = mysqli_real_escape_string($conn, $_POST['response']);

    // Prepare SQL query to update the status and response_time
    $sql = "UPDATE service_requests SET `status` = ?, response_time = ? WHERE request_id = ?";
    $stmt = $conn->prepare($sql);

   
    $stmt->bind_param("ssi", $status, $response, $request_id);

    // Execute the query and check for errors
    if ($stmt->execute()) {
        echo "Request status updated successfully!";
    } else {
        echo "Error updating request status: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Close the connection
$conn->close();
?>
