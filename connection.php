<?php
$host = "localhost";   // server
$user = "root";        // username
$pass = "";            // password
$db   = "exercise";   // database name

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
else {
    echo"database connected successfull";
}
?>
