<?php
session_start();

// Authentication check
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'shop' || !isset($_SESSION['shop_id'])) {
  header("Location: ../index.php");
  exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "vrrh");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$shop_id = $_SESSION['shop_id'];


$sql_pending = "SELECT 
    sr.*, 
    u.Username, u.email, u.mobile_no, 
    s.service_type, s.vehicle_type, s.is_authorized, s.locality 
FROM 
    service_requests sr 
JOIN 
    users u ON sr.user_id = u.User_id 
JOIN 
    shopowners s ON sr.shop_id = s.shop_id 
WHERE 
    sr.shop_id = ? AND sr.status LIKE 'pending'
";
$stmt_pending = $conn->prepare($sql_pending);
$stmt_pending->bind_param("i", $shop_id);
$stmt_pending->execute();
$result_pending = $stmt_pending->get_result();

$pending_requests = [];
if ($result_pending->num_rows > 0) {
  while ($row = $result_pending->fetch_assoc()) {
    $pending_requests[] = $row;
  }
}
$stmt_pending->close();

// Fetch assigned requests securely using prepared statements
$sql_assigned = "SELECT 
    sr.*, 
    u.Username, u.email, u.mobile_no, 
    s.service_type, s.vehicle_type, s.is_authorized, s.locality, m.name
FROM 
    service_requests sr 
JOIN 
    users u ON sr.user_id = u.User_id 
JOIN 
    shopowners s ON sr.shop_id = s.shop_id 
 JOIN 
   mechanics m ON sr.mechanic_id = m.mechanic_id
WHERE 
    sr.shop_id = ? AND sr.status LIKE 'assigned'";

$stmt_assigned = $conn->prepare($sql_assigned);
$stmt_assigned->bind_param("i", $shop_id);
$stmt_assigned->execute();
$result_assigned = $stmt_assigned->get_result();

$assigned_requests = [];
if ($result_assigned->num_rows > 0) {
  while ($row = $result_assigned->fetch_assoc()) {
    $assigned_requests[] = $row;
  }
}
$stmt_assigned->close();

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Service Provider Dashboard</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      background-color: #121212;
      color: #ffffff;
      padding-bottom: 20px;
    }

    header {
      background-color: #1f1f1f;
      padding: 15px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    h1 {
      margin: 0;
      color: #e74c3c;
      font-size: 28px;
      font-weight: bold;
    }

    .nav-link {
      color: #fff !important;
      font-weight: 500;
    }

    .nav-link:hover {
      color: #e74c3c !important;
    }

    .btn-custom {
      background-color: #e74c3c;
      color: #fff;
      border-radius: 5px;
    }

    .btn-custom:hover {
      background-color: #ff6347;
      color: #fff;
    }

    .section-header {
      color: #ff6347;
    }

    .card {
      background-color: #1f1f1f;
      border: none;
      box-shadow: 0px 6px 10px rgba(0, 0, 0, 0.3);
      transition: transform 0.3s, box-shadow 0.3s;
      margin-bottom: 20px;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.5);
    }

    .form-control,
    .form-select {
      background-color: #333;
      color: #fff;
      border: 1px solid #444;
    }

    label {
      font-size: 16px;
      font-weight: 500;
      margin-bottom: 5px;
    }

    .request-title {
      font-size: 18px;
      color: #ff6347;
      margin-bottom: 10px;
    }

    #logout-btn {
      background-color: #e74c3c;
      /* Matches the theme color */
      color: white;
      border: none;
      border-radius: 5px;
      padding: 10px 20px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    #logout-btn:hover {
      background-color: #ff6347;
      /* A lighter shade on hover */
    }

    #logout-btn:focus {
      outline: none;
      box-shadow: 0 0 5px #ff6347;
      /* Adds a glowing focus effect */
    }
  </style>
</head>

<body>
  <!-- Header -->
  <header class="d-flex justify-content-between align-items-center">
    <h1>VRR HUB</h1>
    <nav class="navbar navbar-expand-lg navbar-dark">
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link" href="confirm.php">Confirm & Update</a></li>
          <li class="nav-item"><a class="nav-link" href="requestS.php">Request</a></li>
          <li class="nav-item"><a class="nav-link" href="profile_shop.php">Profile</a></li>
          <li class="nav-item"><a class="nav-link" href="feedback_view.php">Feedback</a></li>
          <li class="nav-item"><a class="nav-link" href="contact_shop.php">Contact</a></li>
          <li class="nav-item"><a class="nav-link" href="add_mechanic.php">add mechanic</a></li>
        </ul>
      </div>
      <form method="POST" action="logout.php">
        <button type="submit" name="logoutConfirmed" id="logout-btn" class="btn btn-custom">Logout</button>
      </form>

    </nav>
  </header>

  <!-- Main Content -->
  <main class="container mt-4">
    <div class="row">
      <div class="col-md-8">
      <section id="pending-requests" class="mb-4">
  <h2 class="section-header">Pending Requests</h2>
  <div class="row">
    <?php if (!empty($pending_requests)) : ?>
      <?php foreach ($pending_requests as $request) : ?>
        <div class="col-md-6">
          <div class="card p-3">
            <div class="card-body">
              <h5 class="request-title">Request ID: <?= htmlspecialchars($request['request_id']); ?></h5>
              <p class="card-text">Customer: <?= htmlspecialchars($request['Username']); ?></p>
              <p class="card-text">Service: <?= htmlspecialchars($request['service_type']); ?></p>
              <p class="card-text">Date/Time: <?= htmlspecialchars($request['created_at']); ?></p>
              <p class="card-text">Status: <?= htmlspecialchars($request['status']); ?></p>

              <!-- Conditional Display Based on Service Type -->
              <?php if ($request['service_type'] == 'tow trucking') : ?>
                <div class="post-accident-info">
                  <h6>Post Accident Information:</h6>
                  <p>Number Name: <?= htmlspecialchars($request['number_name']); ?></p>
                </div>
              <?php elseif ($request['service_type'] == 'fuel delivery') : ?>
                <div class="fuel-info">
                  <h6>Fuel Type:</h6>
                  <p><?= htmlspecialchars($request['fuel_type']); ?></p>
                </div>
              <?php elseif ($request['service_type'] == 'flat tyre') : ?>
                <div class="tyre-image">
                  <h6>Tyre Image:</h6>
                  <img src="<?= htmlspecialchars($request['tyre_image']); ?>" alt="Flat Tyre" class="img-fluid">
                </div>
              <?php else : ?>
                <p>No additional information available.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else : ?>
      <div class="col-md-12">
        <div class="alert alert-warning">No pending requests found.</div>
      </div>
    <?php endif; ?>
  </div>
</section>
</div>

<!-- Assigned Requests Section -->
<div class="col-md-4">
  <section id="assigned-requests">
    <h2 class="section-header">Assigned Requests</h2>
    <div class="row">
      <?php if (!empty($assigned_requests)) : ?>
        <?php foreach ($assigned_requests as $request) : ?>
          <div class="col-md-12">
            <div class="card p-3">
              <div class="card-body">
                <h5 class="request-title">Request ID: <?= htmlspecialchars($request['request_id']); ?></h5>
                <p class="card-text">Customer: <?= htmlspecialchars($request['Username']); ?></p>
                <p class="card-text">Service: <?= htmlspecialchars($request['service_type']); ?></p>
                <p class="card-text">Date/Time: <?= htmlspecialchars($request['created_at']); ?></p>
                <p class="card-text">Status: <?= htmlspecialchars($request['status']); ?></p>
                <p class="card-text">Mechanic: <?= htmlspecialchars($request['name']); ?></p>

                <!-- Similar conditional display for assigned requests can be added if needed -->
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else : ?>
        <div class="col-md-12">
          <div class="alert alert-warning">No assigned requests found.</div>
        </div>
      <?php endif; ?>
    </div>
  </section>
</div>

      </div>
    </div>
  </main>

  <!-- Bootstrap JS + Popper.js -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

  <script>
    document.getElementById('logout-btn').addEventListener('click', function() {
      window.location.href = 'logout.php';
    });
  </script>
</body>

</html>