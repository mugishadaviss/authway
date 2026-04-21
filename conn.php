<?php
session_start();

$conn = new mysqli("localhost", "root", "", "authway");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    useremail VARCHAR(255) NOT NULL UNIQUE,
    userpassword VARCHAR(255) NOT NULL
)";
$conn->query($sql);
?>
