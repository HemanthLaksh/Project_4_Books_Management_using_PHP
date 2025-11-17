<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$servername = "127.0.0.1";
$port = 3309;
$username = "root";
$password = "";
$dbname = "books";

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    // fatal
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
