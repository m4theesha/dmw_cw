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
if (isset($_POST['delete'])) {
    $patient_id = $_POST['patient_id']; // Get Patient ID from form

    // Delete query
    $sql = "DELETE FROM report WHERE patient_id='$patient_id'";
    if ($conn->query($sql) === TRUE) {
        if ($conn->affected_rows > 0) {
            echo " Record deleted successfully!";
        } else {
            echo " No record found with this Patient ID.";
        }
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Please submit the form first.";
}

$conn->close();
?>
