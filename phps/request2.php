<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user' || !isset($_SESSION['user_id'])) {
    header("location: ../index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "vrrh");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$stmt = $conn->prepare("SELECT * FROM users WHERE User_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();
if ($user_result->num_rows === 0) {
    $_SESSION['error_message'] = "No user found.";
    header("Location: ../index.php");
    exit();
}

$user = $user_result->fetch_assoc();
$_SESSION['username'] = $user['Username'];
$_SESSION['email'] = $user['email'];
$_SESSION['mobile_no'] = $user['mobile_no'];
$stmt->close();

$service_types = ['Breakdown Assistance', 'Flat Tyres', 'Fuel Delivery', 'Tow Trucking'];
$localities = $conn->query("SELECT DISTINCT locality FROM shopowners");
$vehicle_types = ['four_wheeler', 'two_wheeler', 'three_wheeler'];
$is_authorizeds = ['authorized', 'unauthorized'];

$shops = [];
$mobile_no = $user['mobile_no'];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['search'])) {
    $_SESSION['fuel_type'] = $_POST['fuel_type'] ?? null;
    $_SESSION['number_name'] = $_POST['number_name'] ?? null;
    $_SESSION['spare_tyre'] = $_POST['spare_tyre'] ?? null;
    $_SESSION['descriptions'] = $_POST['description'] ?? null;
    $_SESSION['post_accident'] = $_POST['post_accident'] ?? null;

    $tyre_image = $_FILES['tyre_image'] ?? null;
    $tyre_image_name = null;

    if ($tyre_image && $tyre_image['error'] === UPLOAD_ERR_OK) {
        $target_dir = "../images/";

        $tyre_image_name = uniqid() . "_" . basename($tyre_image['name']);
        $target_file = $target_dir . $tyre_image_name;

        if (move_uploaded_file($tyre_image['tmp_name'], $target_file)) {
            echo $_SESSION['tyre_image'] = $tyre_image_name;
        } else {
            $_SESSION['error_message'] = "Error uploading image.";
            // header("Location: userdash.php"); 
            exit();
        }
    } else {
        $_SESSION['tyre_image'] = null;
    }


    $service_type = $_POST['service_type'];
    $locality = $_POST['locality'];
    $vehicle_type = $_POST['vehicle_type'] ?? null;
    $is_authorized = $_POST['is_authorized'];

    $sql = "SELECT so.shop_id, so.shop_name, so.mobile 
            FROM shopowners so 
            WHERE so.service_type = ? 
            AND so.locality = ? 
            AND so.is_authorized = ? 
            AND so.availability = 'available'";

    $params = [$service_type, $locality, $is_authorized];

    if (!empty($vehicle_type)) {
        $sql .= " AND so.vehicle_type = ?";
        $params[] = $vehicle_type;
    }

    $stmt = $conn->prepare($sql);

    $types = str_repeat("s", count($params));
    $stmt->bind_param($types, ...$params);

    $stmt->execute();
    $result = $stmt->get_result();

    $shops = [];
    while ($row = $result->fetch_assoc()) {
        $shops[] = $row;
    }

    $stmt->close();

    // foreach ($shops as $shop) {
    //     echo "Shop ID: " . $shop['shop_id'] . ", Shop Name: " . $shop['shop_name'] . ", Mobile: " . $shop['mobile'] . "<br>";
    // }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['shop'])) {

    $shopid = $_POST['shop_id'];
    $tyre_image = $_SESSION['tyre_image'];
    $fuel_type = $_SESSION['fuel_type'];
    $number_name = $_SESSION['number_name'];
    $spare_tyre =  $_SESSION['spare_tyre'];
    $descriptions = $_SESSION['descriptions'];
    $post_accident =  $_SESSION['post_accident'];
    $sql = "INSERT INTO service_requests (User_id, fuel_type, number_name, post_accident, descriptions, tyre_image, shop_id) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);



    $stmt->bind_param(
        "isssssi",
        $user_id,
        $fuel_type,
        $number_name,
        $post_accident,
        $descriptions,
        $tyre_image,
        $shopid
    );


    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Service request created successfully.";
    } else {
        $_SESSION['error_message'] = "Error creating service request: " . $stmt->error;
    }
    $stmt->close();

    $mobile_no = null;
    $stmt = $conn->prepare("SELECT mobile FROM shopowners WHERE shop_id = ?");
    $stmt->bind_param("i", $shopid);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $shop = $result->fetch_assoc();
        $mobile_no = $shop['mobile'];
    } else {
        $_SESSION['error_message'] = "No shop found with the given ID.";
    }
    $stmt->close();
}
$username = $_SESSION['username'] ?? 'User';
$contact_number = $_SESSION['mobile_no'] ?? 'N/A';
$email = $_SESSION['email'] ?? 'N/A';
// $location_details = $_SESSION['my location is:'];

// $message = "Username: $username\nContact: $contact_number\nEmail: $email\nLocation: $location_details";
$conn->close();

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">  

    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">  

    <title>User Information</title>
    <style>
        :root {
            --primary-color: #0056b3;
            /* Deep blue */
            --secondary-color: #6c757d;
            /* Gray */
            --light-gray: #f8f9fa;
            --border-color: #ced4da;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            background-color: var(--light-gray);
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            color:
                var(--secondary-color);
        }

        h2 {
            margin-bottom: 20px;
            font-size: 2em;
            text-align: center;
            color: var(--primary-color);
        }

        .card {
            background-color: #fff;
            border: none;
            border-radius: 10px;
            padding: 30px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: box-shadow 0.3s;
        }

        .card:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        p {
            background-color: #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin: 10px 0;
            font-size: 1.1em;
            transition: background-color 0.3s;
        }

        p:hover {
            background-color: #d3d9df;
        }

        form {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            font-weight: 600;
            margin-bottom: 5px;
        }

        select,
        input[type="text"],
        input[type="file"] {
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            font-size: 1em;
            transition: border-color 0.3s;
        }

        select:focus,
        input[type="text"]:focus,
        input[type="file"]:focus {
            border-color: var(--primary-color);
            outline: none;
        }

        button {
            background-color: var(--primary-color);
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #004494;
        }

        .left-button {
            background-color: transparent;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: flex-start;
        }

        .arrow-image {
            width: 30px;
            height: auto;
            margin-right: 5px;
        }

        .left-button {
            position: absolute;
            left: 10px;
            top: 10px;
        }


        .whatsapp-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #25D366;
            color: white;
            padding:
                10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            margin-top: 10px;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .whatsapp-button:hover {
            background-color: #128C7E;
        }

        .conditional {
            display: none;
        }

        select,
        textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        select:focus,
        textarea:focus {
            border-color: #4CAF50;
            /* Highlight color */
            outline: none;
        }

        /* Responsive Design */
        @media (max-width: 600px) {
            h2 {
                font-size: 1.5em;
            }

            .card {
                padding: 20px;
            }

            p {
                font-size: 1em;
            }
        }
    </style>

</head>

<body>
    <button class="left-button" onclick="goToDashboard()">
        <img src="../images/left-arrow.png" alt="Back" class="arrow-image">
    </button>
    <script>
        function goToDashboard() {
            window.location.href = "userdash.php";
        }
    </script>

    <div class="card">
        <h2>User Information</h2>
        <p>Name: <?= htmlspecialchars($user['Username']) ?></p>
        <p>Email: <?= htmlspecialchars($user['email']) ?></p>
        <p>Mobile: <?= htmlspecialchars($user['mobile_no']) ?></p>

        <h2>Search Criteria</h2>
        <form action="" name="search" method="POST" enctype="multipart/form-data">
            <div>
                <select name="service_type" id="service_type" required onchange="showOptions()">
                    <option value="">Select Service</option>
                    <?php foreach ($service_types as $service): ?>
                        <option value="<?= htmlspecialchars($service) ?>"><?= htmlspecialchars($service) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <select name="locality" id="locality" required>
                    <option value="">Select Locality</option>
                    <?php while ($row = $localities->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($row['locality']) ?>"><?= htmlspecialchars($row['locality']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div>
                <select name="vehicle_type" id="vehicle_type" required>
                    <option value="">Select Vehicle Type</option>
                    <?php foreach ($vehicle_types as $vehicle_type): ?>
                        <option value="<?= htmlspecialchars($vehicle_type) ?>"><?= htmlspecialchars($vehicle_type) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <select name="is_authorized" id="is_authorized" required>
                    <option value="">Select Authorization Status</option>
                    <?php foreach ($is_authorizeds as $is_authorized): ?>
                        <option value="<?= htmlspecialchars($is_authorized) ?>"><?= htmlspecialchars($is_authorized) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Description Input -->
            <div>
                <label for="description">Description:</label>
                <textarea name="description" id="description" rows="4" placeholder="Provide additional details about your request..." required></textarea>
            </div>

            <!-- Conditional Options -->
            <div id="fuel_options" class="conditional" style="display: none;">
                <select id="fuel_type" name="fuel_type" onchange="toggleEngineOilOptions()">
                    <option value="">Select Fuel Type</option>
                    <option value="Petrol">Petrol</option>
                    <option value="Diesel">Diesel</option>
                    <!-- Add more fuel types here -->
                </select>
            </div>

            <div id="tow_truck_options" class="conditional" style="display: none;">
                <input type="text" name="number_name" id="number_name" placeholder="Enter Vehicle Name and Number Plate">
                <select id="post_accident" name="post_accident">
                    <option value="">Select Situation of Vehicle</option>
                    <option value="post_accident">Post Accident</option>
                    <option value="breakdown">Breakdown</option>
                </select>
            </div>

            <div id="flat_tyres_options" class="conditional" style="display: none;">
                <select id="spare_tyre" name="spare_tyre" onchange="toggleSpareTyreOptions()">
                    <option value="">Select</option>
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>

            <div id="spare_tyre_image" class="conditional" style="display: none;">
                <label for="tyre_image">Upload Tyre Image of your vehicle:</label>
                <input type="file" id="tyre_image" name="tyre_image" accept="image/*">
            </div>

            <input type="hidden" id="hidden_service_type" name="hidden_service_type" value="">

            <button type="submit" name="search">Search Shops</button>
        </form>

        <?php if (!empty($shops)): ?>
            <h2>Select Shop</h2>
            <form action="" method="POST" name="shop">
                <label for="shop_id">Select Shop:</label>
                <select name="shop_id" id="shop_id" required>
                    <option value="">Select Shop</option>
                    <?php foreach ($shops as $shop): ?>
                        <option value="<?= htmlspecialchars($shop['shop_id']) ?>" data-mobile="<?= htmlspecialchars($shop['mobile']) ?>">
                            <?= htmlspecialchars($shop['shop_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" name="shop">Select Shop</button>
            </form>
        <?php else: ?>
            <p>No shops found. Please refine your search.</p>
        <?php endif; ?>

        <h2>Service Request Confirmation</h2>
        <div class="card">
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="success-message"><?= htmlspecialchars($_SESSION['success_message']) ?></div>
                <?php unset($_SESSION['success_message']); ?>
            <?php elseif (isset($_SESSION['error_message'])): ?>
                <div class="error-message"><?= htmlspecialchars($_SESSION['error_message']) ?></div>
                <?php unset($_SESSION['error_message']); ?>
            <?php endif; ?>

            <?php if (!empty($mobile_no)): ?>
                <a href="https://wa.me/<?= htmlspecialchars($mobile_no) ?>?text=<?= urlencode($message) ?>"  target="_blank" class="whatsapp-button">
                    <i class="fab fa-whatsapp"></i> Send Message on WhatsApp
                </a>
            <?php endif; ?>
        </div>
    </div>
</body>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const serviceTypeSelect = document.getElementById("service_type");

        function showOptions() {
            const serviceType = serviceTypeSelect.value;

            const fuelOptions = document.getElementById("fuel_options");
            const towTruckOptions = document.getElementById("tow_truck_options");
            const flatTyreOptions = document.getElementById("flat_tyres_options");
            const vehicleTypeSelect = document.getElementById("vehicle_type");
            const postAccidentSelect = document.getElementById("post_accident");

            // Reset visibility and requirements
            fuelOptions.style.display = 'none';
            towTruckOptions.style.display = 'none';
            flatTyreOptions.style.display = 'none';
            vehicleTypeSelect.disabled = false;

            document.querySelectorAll(".conditional select, .conditional input").forEach(input => input.required = false);

            switch (serviceType) {
                case "Fuel Delivery":
                    fuelOptions.style.display = 'block';
                    fuelOptions.querySelector("select").required = true;
                    vehicleTypeSelect.disabled = true;
                    break;

                case "Tow Trucking":
                    towTruckOptions.style.display = 'block';
                    towTruckOptions.querySelector("input").required = true;
                    postAccidentSelect.required = true;
                    break;

                case "Flat Tyres":
                    flatTyreOptions.style.display = 'block';
                    flatTyreOptions.querySelector("select").required = true;
                    break;
            }

            const hiddenServiceType = document.getElementById('hidden_service_type');
            if (hiddenServiceType) {
                hiddenServiceType.value = serviceType;
            }
        }

        serviceTypeSelect.addEventListener("change", showOptions);

        document.getElementById("spare_tyre").addEventListener("change", function() {
            const spareTyre = this.value;
            const spareTyreImage = document.getElementById("spare_tyre_image");
            const tyreImageInput = spareTyreImage.querySelector("input");

            if (spareTyre === "yes") {
                spareTyreImage.style.display = 'block';
                tyreImageInput.required = true;
            } else {
                spareTyreImage.style.display = 'none';
                tyreImageInput.required = false;
            }
        });

        const shopForm = document.querySelector('form[name="shop"]');
        if (shopForm) {
            shopForm.addEventListener('submit', function(event) {
                alert("Service request submitted successfully!");
                shopForm.submit();
            });
        }
    });
</script>
</body>

</html>