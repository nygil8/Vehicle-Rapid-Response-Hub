<?php
session_start();
$conn = new mysqli("localhost", "root", "", "vrrh");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$mechanic_id = $_SESSION['mechanic_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
    if (isset($_POST['profile_update'])) {
        $name = filter_input(INPUT_POST, 'name');
        $phone = filter_input(INPUT_POST, 'phone');
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

        if ($name && $phone && $email) {
            $sql = "UPDATE mechanics SET name = ?, mobile = ?, email = ? WHERE mechanic_id = ?";
            $stmt = $conn->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("sssi", $name, $phone, $email, $mechanic_id);

                if ($stmt->execute()) {
                    echo "Profile updated successfully!";
                } else {
                    echo "Error updating profile: " . $stmt->error;
                }

                $stmt->close();
            } else {
                echo "Error preparing update statement: " . $conn->error;
            }
        } else {
            echo "Please provide valid inputs for name, phone, and email.";
        }
    }

    if (isset($_POST['status_update'])) {
        $request_id = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT);
        $status = filter_input(INPUT_POST, 'status');
        $response_time = filter_input(INPUT_POST, 'response_time');
        $delay_reason = filter_input(INPUT_POST, 'delay_reason');

        if ($request_id && $status && $response_time) {
            $sql = "UPDATE service_requests SET status = ?, response_time = ?, delay_reason = ? WHERE request_id = ?";
            $stmt = $conn->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("sisi", $status, $response_time, $delay_reason, $request_id);

                if ($stmt->execute()) {
                    echo "Request status updated successfully!";
                    if ($status === 'completed') {
                       
                        $updateMechanicAvailability = "UPDATE mechanics SET status = 'available' WHERE mechanic_id = ?";
                        $updateStmt = $conn->prepare($updateMechanicAvailability);
                        $updateStmt->bind_param("i", $mechanic_id);
                        $updateStmt->execute();
                        $updateStmt->close();

                        // Increment mechanic count for the shop owner
                        $incrementMechanicCount = "UPDATE shop_owners SET mechanics = mechanics + 1 WHERE shop_id = (SELECT shop_id FROM mechanics WHERE mechanic_id = ?)";
                        $incrementStmt = $conn->prepare($incrementMechanicCount);
                        $incrementStmt->bind_param("i", $mechanic_id);
                        $incrementStmt->execute();
                        $incrementStmt->close();
                    }
                } else {
                    echo "Error updating request status: " . $stmt->error;
                }

                $stmt->close();
            } else {
                echo "Error preparing update statement: " . $conn->error;
            }
        } else {
            echo "Please provide valid inputs for request ID, status, and response time.";
        }
    }
} else {
    echo "Invalid request method.";
}

$conn->close();
?>
