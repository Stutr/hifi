<?php

$host = "localhost";
$user = "film";
$pass = "film";
$db = "sakila";


// Create connection
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


?>