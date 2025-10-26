<?php
session_start();
$_userid = $_SESSION['user_id'];

if (is_null($_userid)) {
    die("User not logged in. Please log in first.");
}

$conn = new mysqli("localhost", "root", "", "vrrh");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if (isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];
   
} else {
    die("User ID not provided.");
}
$service_types = ['Breakdown Assistance', 'Flat Tyres', 'Fuel Delivery', 'Tow Trucking'];
$localities = $conn->query("SELECT DISTINCT locality FROM shopowners");
$vehicle_types = ['four_wheeler', 'two_wheeler', 'three_wheeler'];
$is_authorizeds =['authorized', 'unauthorized'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Criteria</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #e9ecef;
            /* Light grey background */
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            /* Full height */
        }

        h2 {
            color: #343a40;
            /* Dark text */
            margin-bottom: 20px;
            font-size: 2.5em;
            /* Larger heading */
            text-align: center;
        }

        form {
            background-color: #ffffff;
            /* White background for the form */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            /* Enhanced shadow */
            width: 100%;
            max-width: 500px;
            /* Max width for larger screens */
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }

        select,
        input {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 15px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        select:focus,
        input:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.5);
            outline: none;
        }

        button {
            background-color: #4CAF50;
            /* Green */
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s, transform 0.2s;
            margin-top: 10px;
        }

        button:hover {
            background-color: #45a049;
            /* Darker green */
            transform: translateY(-2px);
            /* Lift effect */
        }

        .back-button {
            background-color: #f44336;
            /* Red */
        }

        .back-button:hover {
            background-color: #d32f2f;
            /* Darker red */
        }

        .conditional {
            display: none;
        }

        @media (max-width: 600px) {
            h2 {
                font-size: 2em;
                /* Responsive heading */
            }

            form {
                padding: 15px;
                /* Adjust padding on smaller screens */
            }

            select,
            input {
                padding: 10px;
                /* Adjust padding for smaller screens */
            }

            button {
                padding: 8px;
                /* Smaller padding for buttons */
            }
        }
    </style>
    <script>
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

    <button onclick="location.href='form1.php';">Back</button>

    <h2>Search Criteria</h2>
    <form action="form3.php" method="POST" enctype="multipart/form-data">
        <div>
            <label for="service_type">Service Type:</label>
            <select name="service_type" id="service_type" required onchange="showOptions()">
                <option value="">Select Service</option>
                <?php foreach ($service_types as $service): ?>
                    <option value="<?= htmlspecialchars($service) ?>"><?= htmlspecialchars($service) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="locality">Locality:</label>
            <select name="locality" required>
                <option value="">Select Locality</option>
                <?php while ($row = $localities->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($row['locality']) ?>"><?= htmlspecialchars($row['locality']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div>
            <label for="vehicle_type">Vehicle Type:</label>
            <select name="vehicle_type" id="vehicle_type" required>
                <option value="">Select Vehicle Type</option>
                <?php foreach ($vehicle_types as $vehicle_type): ?>
                    <option value="<?= htmlspecialchars($vehicle_type) ?>"><?= htmlspecialchars($vehicle_type) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="is_authorized">Is Authorized:</label>
            <select name="is_authorized" required>
                <option value="">Select Authorization Status</option>
                <?php foreach ($is_authorizeds as $is_authorized): ?>
                    <option value="<?= htmlspecialchars($is_authorized) ?>"><?= htmlspecialchars($is_authorized) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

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

        <!-- Hidden field to store the selected service type -->
        <input type="hidden" id="hidden_service_type" name="hidden_service_type" value="">

        <button type="submit">Search Shops</button>
    </form>

</body>

</html>

<?php $conn->close(); ?>