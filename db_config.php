<?php
// db_config.php
// Database configuration file

$db_host = 'localhost';
$db_user = 'root';      // change as per your environment
$db_pass = '';          // change as per your environment
$db_name = 'lp_rider_system';

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");
?>