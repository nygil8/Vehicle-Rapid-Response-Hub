<?php

$host = 'localhost';
$dbname = 'vrrh'; 
$username = 'root';  
$password = ''; 


$conn = new mysqli("localhost", "root", "", "vrrh");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
