<?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $user_id = $_POST['shopname'];
        $password = $_POST['password'];
        $email = $_POST['email'];
        $mobile = $_POST['mobile'];
        $address = $_POST['address'];
        $service = $_POST['service'];
        $mechanics = $_POST['mechanics'];
    }
    
    $conn = new mysqli("localhost", "root", "", "vrrh");
    if (!$conn) {
        die("Connection failed: ".$conn->connect_error);
    }
    
    $sql = "INSERT INTO mshops (shop_name, password, email, mobile,address,service,mechanics) VALUES (?, ?, ?, ?,?,?,?)";
    
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("sssssss", $user_id, $password, $email, $mobile,$address,$service,$mechanics);
        $stmt->execute();
        die("connection succesfull");
        $stmt->close();
    } else {
        die("Preparation failed: " . $conn->error);
    }
    
    $conn->close();
    ?>




