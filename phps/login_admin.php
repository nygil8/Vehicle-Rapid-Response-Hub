<?php
session_start();

// Establish a database connection
$conn = new mysqli("localhost", "root", "", "vrrh");

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $role = $_POST['role'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare a statement to prevent SQL injection
    $sql = "SELECT * FROM admin WHERE Username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        // Direct plain text password comparison
        if ($password === $admin['Password']) {
            session_regenerate_id(true); // Prevent session fixation
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $admin['Username'];
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['role'] = $admin['role'];
            
            // Check if the role from the form matches the role from the database
            if ($admin['role'] === $role) {
                if ($role === 'admin') {
                    header("Location: admin_dash.php");
                    exit;
                } else {
                    // Invalid role
                    echo "<script>alert('Invalid Role'); window.location.href='login_form.php';</script>";
                    exit;
                }
            } else {
                // Role mismatch
                echo "<script>alert('Role mismatch. Please try again.'); window.location.href='login_form.php';</script>";
                exit;
            }
        } else {
            // Invalid password
            echo "<script>alert('Invalid Password'); window.location.href='login_form.php';</script>";
            exit;
        }
    } else {
        // Invalid username
        echo "<script>alert('Invalid Username'); window.location.href='admin_login_form.php';</script>";
        exit;
    }

    $stmt->close();
}

$conn->close();
?>
