<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new mysqli("localhost", "root", "", "vrrh");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Retrieve and sanitize user inputs
    $shop_id = trim($_POST['shopname']);
    $owner_name = trim($_POST['owner-name']); // Capture the Owner Name
    $password = isset($_POST['password']) ? trim($_POST['password']) : null;

    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $address = trim($_POST['address']);
    $shoptype = isset($_POST['shoptype']) ? $_POST['shoptype'] : null; // Make optional for Taxi Service
    $service = $_POST['service'];
    $vehicletype = isset($_POST['vehicletype']) ? $_POST['vehicletype'] : null;
    $mechanics = isset($_POST['mechanics']) ? intval($_POST['mechanics']) : null;
    $vehicle_name = isset($_POST['vehicle-name']) ? $_POST['vehicle-name'] : null;

    // Password hashing
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $registration_status = 'Pending';

    // Prepare SQL insert statement
    $sql = "INSERT INTO shopowners (shop_name, owner_name, `Password`, email, mobile, locality, service_type, vehicle_type, mechanics, is_authorized, vehicle_name, registration_status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // Bind parameters
        $stmt->bind_param(
            "ssssssssssss",
            $shop_id,
            $owner_name,
            $hashed_password,
            $email,
            $mobile,
            $address,
            $service,
            $vehicletype,
            $mechanics,
            $shoptype,
            $vehicle_name,
            $registration_status
        );

        // Execute statement
        if ($stmt->execute()) {
            // Check service type to display the appropriate message
            if ($service === 'Taxi Service') {
                echo "Registration submitted. Please wait for admin approval.";
            } else {
                echo "Registration submitted successfully.";
            }
        } else {
            // Handle database errors
            echo "Error registering user: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Preparation failed: " . $conn->error;
    }
    $_SESSION['registration_message'] = ($service === 'Taxi Service') 
    ? "Registration submitted. Please wait for admin approval." 
    : "Registration submitted successfully.";
header("Location: ../index.php");

    header("Location: ../index.php");
    $conn->close();
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop/Taxi Driver Registration</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap');

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #121212;
            color: #e0e0e0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 0;
            margin: 0;
        }

        .registration-container {
            background-color: #1f1f1f;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 150, 136, 0.6);
            width: 90%;
            max-width: 800px;
            padding: 25px;
            display: flex;
            flex-direction: column;
            align-items: center;
            border: 2px solid #26a69a;
        }

        .registration-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #ffffff;
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            width: 100%;
            margin-bottom: 15px;
        }

        .form-row>div {
            flex: 1 1 calc(50% - 20px);
            min-width: 250px;
            display: flex;
            flex-direction: column;
        }

        .registration-container input,
        .registration-container select {
            width: 100%;
            padding: 10px;
            border: 1px solid #26a69a;
            border-radius: 10px;
            background-color: #2c2c2c;
            color: #e0e0e0;
            box-sizing: border-box;
            font-size: 16px;
        }

        .registration-container button {
            width: 100%;
            padding: 12px;
            background-color: #26a69a;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 15px;
        }
    </style>
</head>

<body>
    <div class="registration-container">
        <h2>Taxi/Shop Registration</h2>
        <form method="POST" onsubmit="return validateForm()">
            <div class="form-row">
                <div>
                    <select id="service" name="service" required onchange="handleServiceChange()">
                        <option value="">Select Service</option>
                        <option value="Breakdown Assistance">Breakdown Assistance</option>
                        <option value="Flat Tyres">Flat Tyres</option>
                        <option value="Fuel Delivery">Fuel Delivery</option>
                        <option value="Tow Trucking">Tow Trucking</option>
                        <option value="Taxi Service">Taxi Service</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div>
                    <input type="text" id="shopname" name="shopname" placeholder="Shop Name" required>
                </div>
                <div id="owner-nameGroup">
                    <input type="text" id="owner-name" name="owner-name" placeholder="Owner Name" required>
                </div>
            </div>

            <div class="form-row">
                <div id="password-container" style="display: flex;">
                    <input type="password" id="password" name="password" placeholder="Password" required>
                </div>
                <div id="confirm-password-container" style="display: flex;">
                    <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm Password" required>
                </div>
            </div>


            <div class="form-row">
                <div>
                    <input type="email" id="email" name="email" placeholder="Enter Your Email" required>
                </div>
                <div>
                    <input type="tel" id="mobile" name="mobile" placeholder="Enter Your Contact Number" required pattern="[0-9]{10}" maxlength="10">
                </div>
            </div>

            <div class="form-row">
                <div>
                    <select id="address" name="address" required>
                        <option value="">Select Your Locality</option>
                        <option value="nedumkandam">Nedumkandam</option>
                        <option value="kallar">Kallar</option>
                        <option value="kattappana">Kattappana</option>
                        <option value="erattayar">Erattayar</option>
                        <option value="Thookkupalam">Thookkupalam</option>
                        <option value="vettikuzhakavala">Vettikuzhakavala</option>
                    </select>
                </div>
                <div id="shoptypeGroup">
                    <select id="shoptype" name="shoptype" required>
                        <option value="">Select Shop Type</option>
                        <option value="authorized">Authorized</option>
                        <option value="unauthorized">Unauthorized</option>
                    </select>
                </div>
            </div>

            <div class="form-row" id="vehicle-name-container" style="display:none;">
                <div>
                    <input type="text" id="vehicle-name" name="vehicle-name" placeholder="Vehicle Name">
                </div>
            </div>

            <div class="form-row" id="vehicletype-container">
                <div>
                    <select id="vehicletype" name="vehicletype" required>
                        <option value="two_wheeler">Two Wheeler</option>
                        <option value="three_wheeler">Three Wheeler</option>
                        <option value="four_wheeler">Four Wheeler</option>
                        <option value="both_wheeler">Four/Three Wheeler</option>
                    </select>
                </div>
                <div id="mechanics-container">
                    <input type="number" id="mechanics" name="mechanics" placeholder="No. of Employees Available" required min="1">
                </div>
            </div>

            <button type="submit">Register</button>
        </form>
    </div>
    <script>
     function handleServiceChange() {
    const service = document.getElementById('service').value;
    const mechanicsContainer = document.getElementById('mechanics-container');
    const vehicleNameContainer = document.getElementById('vehicle-name-container');
    const shopNameInput = document.getElementById('shopname');
    const vehicleTypeContainer = document.getElementById('vehicletype-container');
    const ownernameGroup = document.getElementById('owner-nameGroup');
    const shoptypeGroup = document.getElementById('shoptypeGroup');
    const passwordContainer = document.getElementById('password-container');
    const confirmPasswordContainer = document.getElementById('confirm-password-container');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm-password');

    // Reset all fields to ensure proper visibility and required state
    mechanicsContainer.style.display = 'none';
    vehicleNameContainer.style.display = 'none';
    vehicleTypeContainer.style.display = 'none';
    ownernameGroup.style.display = 'none';
    shoptypeGroup.style.display = 'none';
    passwordContainer.style.display = 'none';
    confirmPasswordContainer.style.display = 'none';

    // Reset required attributes
    document.getElementById('owner-name').required = false;
    document.getElementById('shoptype').required = false;
    document.getElementById('mechanics').required = false;

    // Show fields based on selected service
    if (service === 'Taxi Service') {
        mechanicsContainer.style.display = 'none';
        vehicleNameContainer.style.display = 'block';
        shopNameInput.placeholder = "Taxi Driver Name";
        vehicleTypeContainer.style.display = 'block';
        passwordContainer.style.display = 'none';
        confirmPasswordContainer.style.display = 'none';

        // Make sure password fields are not required
        passwordInput.required = false;
        confirmPasswordInput.required = false;
    } else if (service === 'Fuel Delivery') {
        vehicleTypeContainer.style.display = 'none';
        mechanicsContainer.style.display = 'block';
        vehicleNameContainer.style.display = 'none';
        shopNameInput.placeholder = "Shop Name";
        ownernameGroup.style.display = 'block';
        shoptypeGroup.style.display = 'block';

        // Show password fields and enable required
        passwordContainer.style.display = 'flex';
        confirmPasswordContainer.style.display = 'flex';
        passwordInput.required = true;
        confirmPasswordInput.required = true;
        document.getElementById('owner-name').required = true;
        document.getElementById('shoptype').required = true;
    } else {
        // For Breakdown Assistance, Flat Tyres, and Tow Trucking
        mechanicsContainer.style.display = 'block'; // Show mechanics
        vehicleNameContainer.style.display = 'none'; // Hide vehicle name
        vehicleTypeContainer.style.display = 'block'; // Show vehicle type
        shopNameInput.placeholder = "Shop Name";
        ownernameGroup.style.display = 'block'; // Show owner name
        shoptypeGroup.style.display = 'block'; // Show shop type

        // Show password fields and enable required
        passwordContainer.style.display = 'flex';
        confirmPasswordContainer.style.display = 'flex';
        passwordInput.required = true;
        confirmPasswordInput.required = true;
        document.getElementById('owner-name').required = true;
        document.getElementById('shoptype').required = true;
    }
}


        function validateForm() {
            const password = document.getElementById("password").value;
            const confirmPassword = document.getElementById("confirm-password").value;

            if (password !== confirmPassword) {
                alert("Passwords do not match!");
                return false;
            }
            return true;
        }
    </script>

</body>

</html>