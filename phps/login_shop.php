<?php
session_start();

// Connect to the database
$conn = new mysqli("localhost", "root", "", "vrrh");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare the SQL statement
    $sql = "SELECT * FROM shopowners WHERE shop_name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $shopowner = $result->fetch_assoc();

        // Verify the hashed password
        if (password_verify($password, $shopowner['Password'])) {

            // Ensure that the shop owner is approved
            if ($shopowner['registration_status'] == 'Approved') {
                
                // Set session variables
                $_SESSION['shop_logged_in'] = true;
                $_SESSION['shop_username'] = $shopowner['shop_name'];
                $_SESSION['shop_id'] = $shopowner['shop_id'];
                $_SESSION['role'] = 'shop'; 

                // Redirect to the shop dashboard
                header("Location: ../phps/shopdash.php");
                exit;
            } else {
                echo "<script>alert('Your account is not approved yet.')</script>";
                exit;
            }
        } else {
            echo "<script>alert('Invalid password.')</script>";
            exit;
        }
    } else {
        echo "<script>alert('Invalid username.')</script>";
        exit;
    }

    $stmt->close();
}

$conn->close();
?>
