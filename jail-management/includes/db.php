<?php
// includes/db.php
// This file connects the application to the MySQL database

$host = 'localhost';
$user = 'root'; // Default WAMP user
$pass = '';     // Default WAMP password (empty)
$dbname = 'jail_management';

// Create connection using mysqli procedural approach
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
