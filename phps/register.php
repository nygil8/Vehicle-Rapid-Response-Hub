<?php
session_start();


$conn = new mysqli("localhost","root" ," ","vrrh" );

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'];
    $user_id = $_POST['user_id'];
    $password = $_POST['password'];

    }
    
    $sql = "SELECT user_id, password, role FROM $role WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $users);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $user_id, $hashed_password, $role);
    $stmt->fetch();

    if ($stmt->num_rows == 1 && password_verify($password, $hashed_password)) {
        $_SESSION['users_id'] = $users_id;
        $_SESSION['role'] = $role;
        $_SESSION['id'] = $id;
        
        switch ($role) {
            case 'admin':
                header("Location: admin.php");
                break;
            case 'user':
                header("Location: user.php");
                break;
            case 'shopowner':
                header("Location: shopowner.php");
                break;
            default:
                echo "Invalid role!";
                break;
        }
        exit();
    } else {
        echo "Invalid username or password.";
    }
    $stmt->close();

$conn->close();
?>