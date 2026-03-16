<?php
// db.php
$host = "localhost";
$user = "root";           // ← change
$pass = "";               // ← change
$dbname = "billsystem";   // ← change to your database name

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Set charset	
$conn->set_charset("utf8mb4");