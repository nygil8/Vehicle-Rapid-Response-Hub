<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "vrrh");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user ID from session
$user_id = $_SESSION['user_id'] ?? null; // Ensure this is set correctly in your application

// Get data from POST request
$shop_id = $_POST['shop_id'] ?? null;
$descriptions = $_POST['descriptions'] ?? ''; // Assuming you have a description field in your form
$fuel_type = $_POST['fuel_type'] ?? 'Petrol';
$stroke = $_POST['engine_oil_stroke'] ?? '4_stroke';
$oil_type = $_POST['engine_oil_type'] ?? 'synthetic';
$tow_truck_det = $_POST['tow_truck_det'] ?? '';
$spare_tyre = $_POST['spare_tyre'] ?? null;
$tyre_image = null;

// Handle file upload for tyre image
if (isset($_FILES['tyre_image']) && $_FILES['tyre_image']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['tyre_image']['tmp_name'];
    $fileName = $_FILES['tyre_image']['name'];
    $uploadFileDir = './uploads/';
    $dest_path = $uploadFileDir . basename($fileName);
    
    // Move the uploaded file
    if (move_uploaded_file($fileTmpPath, $dest_path)) {
        $tyre_image = $dest_path; // Save the file path
    } else {
        $_SESSION['error_message'] = "Error uploading the file.";
        header("Location: form2.php"); // Redirect to the form page
        exit; // Stop further script execution
    }
}

$sql = "INSERT INTO service_requests (shop_id, user_id, descriptions, fuel_type, stroke, oil_type, tow_truck_det, spare_tyre, tyre_image, post_accident) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$post_accident = 'breakdown'; 

if ($stmt) {
    $stmt->bind_param("iissssssss", $shop_id, $user_id, $descriptions, $fuel_type, $stroke, $oil_type, $tow_truck_det, $spare_tyre, $tyre_image, $post_accident);
    

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Service request submitted successfully!";
    } else {
        $_SESSION['error_message'] = "Error: " . $stmt->error;
    }
    
   
    $stmt->close();
} else {
    $_SESSION['error_message'] = "Error preparing statement: " . $conn->error;
}

$conn->close();

// Redirect to the form page with feedback
header("Location: form2.php");
exit;
?>