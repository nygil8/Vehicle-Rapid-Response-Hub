<?php
session_start();

// Check if user is logged in and has the correct role
if (!isset($_SESSION['role'], $_SESSION['user_logged_in'], $_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../index.php");
    exit();
}

// Store user ID from session
$user_id = $_SESSION['user_id'];

// Database connection
$conn = new mysqli("localhost", "root", "", "vrrh");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user data
$stmt = $conn->prepare("SELECT * FROM users WHERE User_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();

if ($user_result->num_rows === 0) {
    die("No user found.");
}

$user = $user_result->fetch_assoc();

// Store user data in session
$_SESSION['username'] = $user['Username'];
$_SESSION['email'] = $user['email'];
$_SESSION['mobile_no'] = $user['mobile_no'];

$service_types = ['Breakdown Assistance', 'Flat Tyres', 'Fuel Delivery', 'Tow Trucking'];

// Fetch distinct localities, vehicle types, and authorization statuses
$localities = $conn->query("SELECT DISTINCT locality FROM shopowners");
$vehicle_types = $conn->query("SELECT DISTINCT vehicle_type FROM shopowners");
$is_authorizeds = $conn->query("SELECT DISTINCT is_authorized FROM shopowners");

// Handle form submission for searching shops
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['service_type'])) {
    $search_service_type = $_POST['service_type'] ?? '';
    $search_locality = $_POST['locality'] ?? '';
    $search_vehicle_type = $_POST['vehicle_type'] ?? '';
    $search_is_authorized = $_POST['is_authorized'] ?? '';

    // Prepare the SQL query with search criteria
    $sql = "SELECT shop_id, shop_name, mobile, availability FROM shopowners WHERE 1=1";

    if (!empty($search_service_type)) {
        $sql .= " AND service_type = ?";
    }
    if (!empty($search_locality)) {
        $sql .= " AND locality = ?";
    }
    if (!empty($search_vehicle_type)) {
        $sql .= " AND vehicle_type = ?";
    }
    if (!empty($search_is_authorized)) {
        $sql .= " AND is_authorized = ?";
    }

    $stmt = $conn->prepare($sql);

    // Bind parameters dynamically
    $types = ''; // To hold the type of each parameter
    $params = []; // To hold the values of each parameter

    if (!empty($search_service_type)) {
        $types .= 's';
        $params[] = $search_service_type;
    }
    if (!empty($search_locality)) {
        $types .= 's';
        $params[] = $search_locality;
    }
    if (!empty($search_vehicle_type)) {
        $types .= 's';
        $params[] = $search_vehicle_type;
    }
    if (!empty($search_is_authorized)) {
        $types .= 's';
        $params[] = $search_is_authorized;
    }

    // Bind parameters to the statement
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch results and display them (you can adjust this section based on your layout)
    // Ensure to close the statement after use
    $stmt->close();
}

// Handle form submission for service request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fueltype = $_POST['fuel_type'] ?? null;
    $engine = $_POST['engine_oil_selection'] ?? null;
    $number = $_POST['number_name'] ?? null;
    $spare = $_POST['spare_tyre'] ?? null;

    // File upload validation
    $tyre_image_name = null; // Initialize variable to hold the file name
    if (isset($_FILES['tyre_image']) && $_FILES['tyre_image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png'];
        $file_type = $_FILES['tyre_image']['type'];
        $max_size = 2 * 1024 * 1024; // 2MB

        // Validate file type and size
        if (in_array($file_type, $allowed_types) && $_FILES['tyre_image']['size'] <= $max_size) {
            $tyre_image_name = $_FILES['tyre_image']['name'];
            // Move uploaded image to a directory
            move_uploaded_file($_FILES['tyre_image']['tmp_name'], "uploads/" . $tyre_image_name);
        } else {
            $_SESSION['error_message'] = "Invalid file type or size. Please upload a JPEG or PNG file under 2MB.";
        }
    } elseif (isset($_SESSION['tyre_image'])) {
        // Retain the previous image if no new upload is made
        $tyre_image_name = $_SESSION['tyre_image'];
    }

    // Ensure the shop ID is passed and valid
    if (isset($_POST['shop_id']) && !empty($_POST['shop_id'])) {
        $shop_id = $_POST['shop_id'];

        // Insert session data into service_requests table
        $sql = "INSERT INTO service_requests (User_id, fuel_type, engine_oil, number_name, spare_tyre, tyre_image, shop_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssssi", $user_id, $fueltype, $engine, $number, $spare, $tyre_image_name, $shop_id);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Service request created successfully.";
        } else {
            $_SESSION['error_message'] = "Error creating service request: " . $stmt->error;
        }

        // Fetch the shop's mobile number safely
        $stmt = $conn->prepare("SELECT mobile FROM shopowners WHERE shop_id = ?");
        $stmt->bind_param("i", $shop_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $shop = $result->fetch_assoc();
            $mobile_no = $shop['mobile'];
        } else {
            $_SESSION['error_message'] = "No shop found with the given ID.";
        }

        $stmt->close();
    } else {
        $_SESSION['error_message'] = "No shop selected.";
    }
}

// Fetch shops based on criteria stored in session
$service_type = $_SESSION['service_type'] ?? '';
$locality = $_SESSION['locality'] ?? '';
$vehicle_type = $_SESSION['vehicle_type'] ?? '';
$is_authorized = $_SESSION['is_authorized'] ?? '';

$sql = "SELECT shop_id, shop_name, mobile, availability FROM shopowners
        WHERE service_type = ? AND locality = ? AND vehicle_type = ? AND is_authorized = ?
        ORDER BY availability ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $service_type, $locality, $vehicle_type, $is_authorized);
$stmt->execute();
$result = $stmt->get_result();

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Request</title>
    <link rel="stylesheet" href="styles.css">
    <script>
        // The showOptions function to handle dynamic visibility of options
        function showOptions() {
            const serviceType = document.getElementById("service_type").value;
            const fuelOptions = document.getElementById("fuel_options");
            const engineOilOptions = document.getElementById("engine_oil_options");
            const towTruckOptions = document.getElementById("tow_truck_options");
            const flatTyreOptions = document.getElementById("flat_tyres_options");
            const vehicleTypeSelect = document.getElementById("vehicle_type");

            // Reset all conditional options
            fuelOptions.style.display = 'none';
            fuelOptions.querySelector("select").required = false;

            engineOilOptions.style.display = 'none';
            engineOilOptions.querySelector("select").required = false;

            towTruckOptions.style.display = 'none';
            towTruckOptions.querySelector("input").required = false;

            flatTyreOptions.style.display = 'none';
            flatTyreOptions.querySelector("select").required = false;

            vehicleTypeSelect.disabled = false; // Enable vehicle type initially

            // Show options based on the selected service type
            if (serviceType === "Fuel Delivery") {
                fuelOptions.style.display = 'block';
                fuelOptions.querySelector("select").required = true;
                vehicleTypeSelect.disabled = true; // Disable vehicle type for Fuel Delivery
            } else if (serviceType === "Tow Trucking") {
                towTruckOptions.style.display = 'block';
                towTruckOptions.querySelector("input").required = true;
            } else if (serviceType === "Flat Tyres") {
                flatTyreOptions.style.display = 'block';
                flatTyreOptions.querySelector("select").required = true;
            }

            // Set hidden field for service type
            document.getElementById('hidden_service_type').value = serviceType;
        }

        // Function to handle engine oil options visibility
        function toggleEngineOilOptions() {
            const fuelType = document.getElementById("fuel_type").value;
            const engineOilOptions = document.getElementById("engine_oil_options");

            if (fuelType === "Engine Oil") {
                engineOilOptions.style.display = 'block';
                engineOilOptions.querySelector("select").required = true;
            } else {
                engineOilOptions.style.display = 'none';
                engineOilOptions.querySelector("select").required = false;
            }
        }

        // Function to handle spare tyre image upload option visibility
        function toggleSpareTyreOptions() {
            const spareTyre = document.getElementById("spare_tyre").value;
            const spareTyreImage = document.getElementById("spare_tyre_image");
            const tyreImageInput = spareTyreImage.querySelector("input");

            if (spareTyre === "Yes") {
                spareTyreImage.style.display = 'block'; // Show the image upload option
                tyreImageInput.setAttribute("required", "true"); // Add required attribute
            } else {
                spareTyreImage.style.display = 'none'; // Hide the image upload option
                tyreImageInput.removeAttribute("required"); // Remove required attribute
            }
        }
    </script>
</head>
<body>

<h2>User Information</h2>
<p>Name: <?= htmlspecialchars($user['Username']) ?></p>
<p>Email: <?= htmlspecialchars($user['email']) ?></p>
<p>Mobile: <?= htmlspecialchars($user['mobile_no']) ?></p>

<h2>Select Shop</h2> 
<button onclick="location.href='form2.php';">Back</button>

<form action="" method="POST" enctype="multipart/form-data">
    <label for="shop_id">Select Shop:</label>
    <select name="shop_id" id="shop_id" required>
        <option value="">Select Shop</option>
        <?php while ($row = $result->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($row['shop_id']) ?>" data-mobile="<?= htmlspecialchars($row['mobile']) ?>">
                <?= htmlspecialchars($row['shop_name']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <button type="submit" name="request">Select Shop</button>
</form>

<h2>Service Request Confirmation</h2>

<div class="card">
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="success-message"><?= htmlspecialchars($_SESSION['success_message']) ?></div>
        <?php unset($_SESSION['success_message']); ?>
    <?php elseif (isset($_SESSION['error_message'])): ?>
        <div class="error-message"><?= htmlspecialchars($_SESSION['error_message']) ?></div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <!-- WhatsApp Button -->
    <?php if (isset($mobile_no) && !empty($mobile_no)): ?>
        <a href="https://wa.me/<?= htmlspecialchars($mobile_no) ?>?text=I'm%20on%20my%20way!" target="_blank">
            <button class="whatsapp-button"><i class="fab fa-whatsapp"></i> Send Message on WhatsApp</button>
        </a>
    <?php endif; ?>
</div>

<!-- Additional conditional input sections -->
<div id="fuel_options" class="conditional" style="display: none;">
    <label for="fuel_type">Fuel Type:</label>
    <select id="fuel_type" name="fuel_type" onchange="toggleEngineOilOptions()">
        <option value="">Select Fuel Type</option>
        <option value="Petrol">Petrol</option>
        <option value="Diesel">Diesel</option>
        <option value="Engine Oil">Engine Oil</option>
    </select>
</div>

<div id="engine_oil_options" class="conditional" style="display: none;">
    <label for="engine_oil_selection">Engine Oil Selection:</label>
    <select id="engine_oil_selection" name="engine_oil_selection">
        <option value="">Select Engine Oil</option>
        <option value="2-Stroke Mineral">2-Stroke Mineral</option>
        <option value="2-Stroke Synthetic">2-Stroke Synthetic</option>
        <option value="2-Stroke Semi Synthetic">2-Stroke Semi Synthetic</option>
        <option value="4-Stroke Mineral">4-Stroke Mineral</option>
        <option value="4-Stroke Synthetic">4-Stroke Synthetic</option>
        <option value="4-Stroke Semi Synthetic">4-Stroke Semi Synthetic</option>
    </select>
</div>

<div id="tow_truck_options" class="conditional" style="display: none;">
    <label for="number_name">Enter Vehicle Name and Number Plate:</label>
    <input type="text" name="number_name" id="number_name" placeholder="Enter Vehicle Name and Number Plate">
</div>

<div id="flat_tyres_options" class="conditional">
    <label for="spare_tyre">Do you need a spare tyre?</label>
    <select id="spare_tyre" name="spare_tyre" required onchange="toggleSpareTyreOptions()">
        <option value="">Select</option>
        <option value="Yes">Yes</option>
        <option value="No">No</option>
    </select>

    <!-- Conditional image upload option -->
    <div id="spare_tyre_image" class="conditional" style="display: none;">
        <label for="tyre_image">Upload Tyre Image of your vehicle:</label>
        <input type="file" name="tyre_image" accept="image/*">
    </div>
</div>

</body>
</html>
