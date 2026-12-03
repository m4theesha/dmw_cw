<?php
// MySQL connection with mysqli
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

echo "Connected successfully!";

// Check if form is submitted
    $patient_id = $_POST['patient_id'];
    $test_type = $_POST['test_type'];
    $notes = $_POST['notes'];

    // Update query
    $sql = "UPDATE report SET test_type='$test_type', notes='$notes' WHERE patient_id='$patient_id'";

    if ($conn->query($sql) === TRUE) {
        if ($conn->affected_rows > 0) {
            ?> <script>window.location.href = '/addLabReport';</script> <?php
        } else {
            echo "No record found with this Patient ID.";
        }
    } else {
        echo " Error updating record: " . $conn->error;
    }

$conn->close();
