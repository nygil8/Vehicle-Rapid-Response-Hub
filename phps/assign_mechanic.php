<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'shop' || !isset($_SESSION['shop_id'])) {
    header("Location: ../index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "vrrh");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $request_id = $_POST['request_id'];
    $mechanic_id = $_POST['mechanic_id'];
    $response = $_POST['response'];

    
    $assign_sql = "UPDATE service_requests SET mechanic_id = ?, status = 'assigned', response_time = ? WHERE request_id = ?";
    $stmt = $conn->prepare($assign_sql);
    $stmt->bind_param("isi", $mechanic_id, $response, $request_id);
    $stmt->execute();

    // Update the mechanic's status to 'busy'
    $update_mechanic_sql = "UPDATE mechanics SET status = 'busy' WHERE mechanic_id = ?";
    $stmt = $conn->prepare($update_mechanic_sql);
    $stmt->bind_param("i", $mechanic_id);
    $stmt->execute();

    // Decrease available mechanics in the shopowner table
    $shop_id = $_SESSION['shop_id'];
    $update_shop_sql = "UPDATE shopowners SET mechanics = mechanics - 1 WHERE shop_id = ?";
    $stmt = $conn->prepare($update_shop_sql);
    $stmt->bind_param("i", $shop_id);
    $stmt->execute();

    echo "Mechanic successfully assigned!";
} else {
    echo "Invalid request!";
}

$conn->close();
?>
