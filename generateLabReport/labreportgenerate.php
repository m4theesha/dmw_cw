<?php
$username = 'root';
$pass = 'your_password';
$host = 'localhost';
$port = 3306;
$database = 'defaultdb';

// Connect with mysqli
$conn = new mysqli($host, $username, $pass, $database, $port);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$pname = $_POST['pname'];
$pid = $_POST['pid'];
$dob = $_POST['dob'];
$dname = $_POST['dname'];
$dept = $_POST['dept'];
$stype = $_POST['stype'];
$collected = $_POST['collected'];
$tname = $_POST['tname'];
$tresult = $_POST['tresult'];
$trange = $_POST['trange'];
$tnote = $_POST['tnote'];

$sql = "INSERT INTO lab_reports 
(patient_name, patient_id, dob, doctor_name, department, sample_type, collected_at, test_name, result_value, reference_range, notes) 
VALUES ('$pname', '$pid', '$dob', '$dname', '$dept', '$stype', '$collected', '$tname', '$tresult', '$trange', '$tnote')";

if ($conn->query($sql) === TRUE) {
    echo "Report saved successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>