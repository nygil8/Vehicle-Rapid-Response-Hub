<?php
session_start();
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
//     header("Location: ../VR HUB/index.php");
//     exit();
// }


$conn = new mysqli("localhost","root","","vrrh");
if($conn->connect_error){
    die("connection failed.$conn->connect_error()");
$shop_id = $_SESSION['shopname'];

$sql1 = "SELECT * FROM mshops WHERE shop_name=?";
$stmt = $conn->prepare($sql1);
$stmt1->bind_param("s",$shop_id);
$result = $stmt1->get_result();

if($result->num_rows>0){
    $user = $result->fetch_assoc();
}else{
    echo "user found";
    exit();
}
}else{
    echo "Statement preparation failed: " . $conn->error;
    exit();
}
 
if($_isset["REQUEST_METHOD"] == "POST"){
    $shop_id = $_SESSION['shopname'];
    $newValue = $_SESSION['update'];

    $sql = "UPDATE `mshops` 
            SET `available` = '$newValue' 
            WHERE `shop_name` = '$shop_id'"; 
            $stmt = $conn->prepare($sql);


$stmt->bind_param("s",$shopname);
$stmt->execute();
$stmt->store_result();

echo "updated successfully";
$stmt->close();
}

$conn->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>availability</title>
</head>
<body>
    <div>
        <h1>profile</h1>
        <table>
            <tr><th>shop_id</th><td><?php htmlspecialchars($shop_id['shop_name']) ?></td></tr>
            <tr><th>email</th><td><?php htmlspecialchars($shop_id['email']) ?></td></tr>
            <tr><th>password</th><td><?php htmlspecialchars($shop_id['password']) ?></td></tr>
            <tr><th>locality</th><td><?php htmlspecialchars($shop_id['locality']) ?></td></tr>
            <tr><th>service type</th><td><?php htmlspecialchars($shop_id['service_type']) ?></td></tr>
            <tr><th>mechanics</th><td><?php htmlspecialchars($shop_id['mechanics']) ?></td></tr>
            <tr><th>is authorized</th><td><?php htmlspecialchars($shop_id['is authorized']) ?></td></tr>
            <tr><th>registration date</th><td><?php htmlspecialchars($shop_id['registration date']) ?></td></tr>
            <tr><th>availability</th><td><?php htmlspecialchars($shop_id['availability']) ?></td></tr>
        </table>
    </div>
    <div>
        <h1><?php echo "$shop_id" ?></h1>
        <select name="update" id="update">
            <option value="available">available</option>
            <option value="not-available">not available</option>
            <option value="busy">busy</option>
        </select>
        <button name="update">update</button>
    </div>
</body>
</html>