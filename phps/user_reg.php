<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $country = $_POST['country'];

    // Hash the password before storing it in the database
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $conn = mysqli_connect("localhost", "root", "", "vrrh");
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
    $sql = "INSERT INTO Users (Username, Password, Email, mobile_no,country) VALUES (?, ?, ?, ?,?)";

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("sssss", $username, $hashed_password, $email, $mobile,$country);
        if ($stmt->execute()) {
            echo "Registration successful";
        } else {
            echo "Error executing statement: " . $stmt->error;
        }
        $stmt->close();
    } else {
        die("Statement preparation failed: " . $conn->error);
    }

    $conn->close();
}
?>
