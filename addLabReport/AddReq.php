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

    //Get the user inputs fom userform.html
    $patient_id = $_POST['patient_id'];
    $test_type = $_POST['test_type'];
    $notes = $_POST['notes'];
    

    //insert into the student table
    $sql = "INSERT INTO report (patient_id,test_type,notes) VALUES ('$patient_id','$test_type','$notes')";

    //check dat insterd successfully
    if($conn->query($sql)===TRUE)
    {
        ?> <script>window.location.href = '/doctorDashboard';</script> <?php
    }
    else
    {
        echo "Error: ".$conn->error;
    }

    $conn->close();

?>