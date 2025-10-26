<?php
session_start();
$conn = new mysqli("localhost", "root", "", "vrrh");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure the request_id and user_id are set
if (isset($_POST['request_id']) && isset($_SESSION['user_id'])) {
    $request_id = $_POST['request_id'];
    $user_id = $_SESSION['user_id'];

    // First, check if the request belongs to the user and its status is not already cancelled or completed
    $check_sql = "SELECT `status` FROM service_requests WHERE request_id = ? AND user_id = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ii", $request_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $request = $result->fetch_assoc();
        
        // Check if the request is cancellable
        if ($request['status'] == 'Cancelled') {
            $_SESSION['error_message'] = "Request is already cancelled.";
        } elseif ($request['status'] == 'Completed') {
            $_SESSION['error_message'] = "Completed requests cannot be cancelled.";
        } else {
            // Proceed with cancellation
            $update_sql = "UPDATE service_requests SET `status` = 'Cancelled' WHERE request_id = ? AND user_id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("ii", $request_id, $user_id);

            if ($update_stmt->execute()) {
                $_SESSION['success_message'] = "Request cancelled successfully.";
            } else {
                $_SESSION['error_message'] = "Failed to cancel the request.";
            }

            $update_stmt->close();
        }
    } else {
        $_SESSION['error_message'] = "Request not found or does not belong to you.";
    }

    $stmt->close();
} else {
    $_SESSION['error_message'] = "Invalid request.";
}

$conn->close();
header("Location: ../request/request_status.php");
exit();
