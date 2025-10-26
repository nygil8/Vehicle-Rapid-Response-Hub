<?php
$conn = new mysqli("localhost", "root", "", "vrrh");
if ($conn->connect_error) {
    die("Connection not established: " . $conn->connect_error);
}

$searchResults = null; // Initialize the search results
$errorMessage = '';

if (isset($_POST['search'])) {
   
    $service = htmlspecialchars(trim($_POST['service']));
 
echo $locality;
echo $service;
    // Check if all required fields are filled
    if (!empty($service)) {
      
        echo "<div class='criteria'>";
       
        echo "<p><strong>Selected Service:</strong> " . htmlspecialchars($service) . "</p>";
    

        // Prepare SQL statement
        $sql = "SELECT * FROM shopowners WHERE service_type = ? ORDER BY is_approved ASC";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            // Use LIKE with wildcards for service and vehicle type
            $service = "%$service%";

            $stmt->bind_param('s',$service);
            $stmt->execute();
            $searchResults = $stmt->get_result();
        } else {
            $errorMessage = 'Error preparing the SQL query.';
        }
    } else {
        $errorMessage = 'Please fill in all the required fields.';
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Search Results</title>
    <style>
        /* Global Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #121212;
            color: #eee;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: rgba(25, 25, 25, 0.95);
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
        }

        h1 {
            text-align: center;
            color: #ffcc80;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .box {
            background-color: rgba(0, 0, 0, 0.7);
            border-radius: 8px;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #444;
        }

        th {
            background-color: #1c1c1c;
            color: #ffcc80;
        }

        tr:nth-child(even) {
            background-color: rgba(255, 255, 255, 0.1);
        }

        tr:hover {
            background-color: rgba(255, 204, 128, 0.3);
        }

        button {
            padding: 8px 12px;
            background-color: #ffcc80;
            color: #1c1c1c;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #e6b877;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            th, td {
                font-size: 14px;
                padding: 10px;
            }
        }

        .criteria {
            margin-bottom: 20px;
            color: #ffcc80;
            font-size: 16px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Shop Search Results</h1>

        <div class="box">
            <?php if (!empty($errorMessage)): ?>
                <div class="error-message"><?php echo $errorMessage; ?></div>
            <?php endif; ?>

            <?php if (isset($searchResults) && $searchResults->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Shop Name</th>
                            <th>Locality</th>
                            <th>Service Type</th>
                            <th>Select</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $searchResults->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['shop_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['locality']); ?></td>
                                <td><?php echo htmlspecialchars($row['service_type']); ?></td>
                                <td>
                                    <a href="request.php?shop_id=<?php echo $row['shop_id']; ?>">
                                        <button type="button">Select this Shop</button>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No shops found matching your criteria.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>
