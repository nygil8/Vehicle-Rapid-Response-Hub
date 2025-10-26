<?php
if (isset($_POST['search'])) {
    // Fetching form values
    $service_type = !empty($_POST['service_type']) ? htmlspecialchars($_POST['service_type']) : '';
    $locality = !empty($_POST['locality']) ? htmlspecialchars($_POST['locality']) : '';
    $vehicle_type = !empty($_POST['vehicle_type']) ? htmlspecialchars($_POST['vehicle_type']) : '';
    $is_authorized = !empty($_POST['is_authorized']) ? htmlspecialchars($_POST['is_authorized']) : '';
    $fuel_type = !empty($_POST['fuel_type']) ? htmlspecialchars($_POST['fuel_type']) : '';
    $engine_oil_selection = !empty($_POST['engine_oil_selection']) ? htmlspecialchars($_POST['engine_oil_selection']) : '';
    $number_name = !empty($_POST['number_name']) ? htmlspecialchars($_POST['number_name']) : '';
    $post_accident = !empty($_POST['post_accident']) ? htmlspecialchars($_POST['post_accident']) : '';
    $descriptions = !empty($_POST['descriptions']) ? htmlspecialchars($_POST['descriptions']) : '';
    $spare_tyre = !empty($_POST['spare_tyre']) ? htmlspecialchars($_POST['spare_tyre']) : '';
    $hidden_service_type = !empty($_POST['hidden_service_type']) ? htmlspecialchars($_POST['hidden_service_type']) : '';

    // Handle file upload for the tyre image
    if (isset($_FILES['tyre_image']) && $_FILES['tyre_image']['error'] == UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['tyre_image']['tmp_name'];
        $file_name = $_FILES['tyre_image']['name'];
        $file_size = $_FILES['tyre_image']['size'];
        $file_type = $_FILES['tyre_image']['type'];

        // Move the uploaded file to a destination folder
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $file_destination = $upload_dir . basename($file_name);
        if (move_uploaded_file($file_tmp, $file_destination)) {
            echo "File uploaded successfully: $file_destination<br>";
        } else {
            echo "Failed to upload file.<br>";
        }
    } else {
        echo "No tyre image uploaded or there was an error.<br>";
    }

    // Displaying the fetched form data
    echo "Service Type: $service_type<br>";
    echo "Locality: $locality<br>";
    echo "Vehicle Type: $vehicle_type<br>";
    echo "Authorization Status: $is_authorized<br>";
    echo "Fuel Type: $fuel_type<br>";
    echo "Engine Oil Selection: $engine_oil_selection<br>";
    echo "Vehicle Name and Number Plate: $number_name<br>";
    echo "Post Accident or Breakdown: $post_accident<br>";
    echo "Descriptions: $descriptions<br>";
    echo "Spare Tyre: $spare_tyre<br>";
    echo "Hidden Service Type: $hidden_service_type<br>";
}
?>
