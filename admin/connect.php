<?php

$username = '';
$pass = '';
$host = '';
$port = ;
$database = '';

$conn = new mysqli($host, $username, $pass, $database, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>