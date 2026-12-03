<?php
$host     = 'localhost';
$port     = 3306;
$username = 'root';
$pass     = 'your_password';
$db       = 'defaultdb';

// ✅ Create connection
$conn = new mysqli($host, $username, $pass, $db, $port);

// ✅ Check the connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
} else {
    echo "Successful Connection!<br><br>";
}

// ✅ Get user input
$dname  = $_POST['SelectDoctor'] ?? "";
$date   = $_POST['appointment_date'] ?? "";
$time   = $_POST['appointment_time'] ?? "";
$reason = $_POST['reason'] ?? "";
$currentdate = date('Y-m-d');

// ✅ Prepare your SQL
$sql = "INSERT INTO appointments (doctor_name, created_at, appointment_date, appointment_time, reason,status)
        VALUES ('$dname','$currentdate' ,'$date', '$time', '$reason','active')";

// ✅ Check if data inserted successfully
if ($conn->query($sql) === TRUE) {
    echo "Record Saved Successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
