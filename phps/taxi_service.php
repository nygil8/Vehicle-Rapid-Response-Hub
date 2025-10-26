<?php
session_start();
$conn = new mysqli("localhost", "root", "", "vrrh");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user' || !isset($_SESSION['user_id'])) {
    header("location: index.php");
    exit();
}
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id']; // Get the logged-in user's ID

$drivers = []; // Initialize the array

if (isset($_POST['search_taxi'])) {
    $source = $_POST['source'];
    $vehicle_type = $_POST['vehicle_type']; // Get vehicle type from the form

    // Updated SQL query to remove destination condition
    $sql = "SELECT * FROM shopowners WHERE service_type LIKE 'Taxi Service' AND registration_status = 'Approved'
            AND locality LIKE ? 
            AND vehicle_type LIKE ?
            ORDER BY registration_status = 'Approved' ASC, FIELD(`availability`, 'Available', 'Busy', 'Not Available')";

    if ($stmt = $conn->prepare($sql)) {
        $likeSource = "%$source%";
        $likeVehicleType = "%$vehicle_type%"; // Add vehicle type to the query
        $stmt->bind_param("ss", $likeSource, $likeVehicleType);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $drivers[] = $row; // Push each driver row into the array
            }
        } else {
            $_SESSION['message'] = "No nearby taxis found for the given source and vehicle type.";
        }
        $stmt->close();
    } else {
        echo "Error in SQL preparation: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taxi Drivers</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f4f8;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            width: 80%;
            margin: 30px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #007bff;
            margin-bottom: 30px;
            font-size: 28px;
        }

        .search-container {
            background-color: #007bff;
            padding: 20px;
            color: white;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .search-form {
            display: flex;
            justify-content: center;
            /* Center the form elements */
            gap: 10px;
            /* Spacing between elements */
            align-items: center;
        }

        .search-container input[type="text"],
        .search-container select {
            width: 200px;
            /* Fixed width for inputs and select */
            padding: 10px;
            margin: 5px;
            border-radius: 5px;
            border: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .search-btn {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .search-btn:hover {
            background-color: #218838;
        }

        .driver-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .driver-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 300px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .driver-card:hover {
            transform: translateY(-10px);
        }

        .contact-btn,
        .whatsapp-btn {
            display: inline-block;
            padding: 10px 20px;
            margin-right: 10px;
            border-radius: 5px;
            font-size: 14px;
            color: white;
            border: none;
            cursor: pointer;
        }

        .contact-btn {
            background-color: #007bff;
        }

        .contact-btn:hover {
            background-color: #0056b3;
        }

        .whatsapp-button {
            display: inline-block;
            background-color: #25D366;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 14px;
            transition: background-color 0.3s;
    
        }

        .whatsapp-button:hover {
            background-color: #1DAF61;
            /* Darker green on hover */
        }

        /* Font Awesome icon style */
        .fab.fa-whatsapp {
            margin-right: 5px;
            /* Space between icon and text */
        }

        .back-button {
            position: fixed;
            top: 20px;
            left: 20px;
            background-color: lightblue;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .back-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <div class="search-container">
        <button class="back-button" onclick="goToDashboard()">Go back</button>
        <script>
            function goToDashboard() {
                window.location.href = "userdash.php"; // Replace with the correct path to the user dashboard
            }
        </script>
        <h1 style="color:white;">Search Taxi</h1>
        <form class="search-form" method="POST" action="taxi_service.php">
            <input type="text" id="source" name="source" value="<?php echo isset($source) ? htmlspecialchars($source) : ''; ?>" placeholder="Source:" required>
            <input type="text" id="destination" name="destination" value="<?php echo isset($destination) ? htmlspecialchars($destination) : ''; ?>" placeholder="Destination:" required>
            <select name="vehicle_type" required>
                <option value="" disabled selected>Select Vehicle Type</option>
                <option value="two_wheeler" <?php if (isset($vehicle_type) && $vehicle_type == 'two_wheeler') echo 'selected'; ?>>Two Wheeler</option>
                <option value="three_wheeler" <?php if (isset($vehicle_type) && $vehicle_type == 'three_wheeler') echo 'selected'; ?>>Three Wheeler</option>
                <option value="four_wheeler" <?php if (isset($vehicle_type) && $vehicle_type == 'four_wheeler') echo 'selected'; ?>>Four Wheeler</option>
            </select>
            <button type="submit" name="search_taxi" class="search-btn">Search</button>
        </form>
    </div>

    <div class="container">
        <h1>Taxi Drivers</h1>

        <div class="driver-grid">
            <?php if (!empty($drivers)): ?>
                <?php foreach ($drivers as $driver): ?>
                    <div class="driver-card">
                        <h2><?php echo htmlspecialchars($driver['shop_name']); ?></h2>
                        <div class="driver-details">
                            <strong>Vehicle Name:</strong> <?php echo htmlspecialchars($driver['vehicle_name']); ?><br>
                            <strong>Email:</strong> <?php echo htmlspecialchars($driver['email']); ?><br>
                            <strong>Locality:</strong> <?php echo htmlspecialchars($driver['locality']); ?><br>
                            <strong>Contact:</strong> <?php echo htmlspecialchars($driver['mobile']); ?><br>
                            <strong>Availability:</strong> <?php echo htmlspecialchars($driver['availability']); ?>
                        </div>
                        <button type="button" class="contact-btn" onclick="window.location.href='tel:<?php echo htmlspecialchars($driver['mobile']); ?>'">Contact</button>
                        <?php if ($driver['mobile']): ?>
                            <a href="https://wa.me/<?= htmlspecialchars($driver['mobile']) ?>?text=`Hello, I would like a ride from ${source} to ${destination}. Can you confirm availability?`!" target="_blank" class="whatsapp-button">
                                <i class="fab fa-whatsapp"></i> Send Message on WhatsApp
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No drivers found for the selected criteria.</p>
            <?php endif; ?>

        </div>
    </div>
</body>

</html>