<?php
$host = 'localhost';
$user = 'root';
$password = ''; // Add password if set
$dbname = 'custom_cms_db'; // ✅ New DB name

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
