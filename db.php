<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "barangay_db"; // name ng database mo sa phpMyAdmin

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

?>