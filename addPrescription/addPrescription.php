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

echo "Connected successfully!<br><br>";

//get the user input from the user form
    $patient_name = $_POST['patient_name']??"";
    $doctor_name = $_POST['doctor_name']??"";
    $medicine_name = $_POST['medicine_name']??"";
    $dosage = $_POST['dosage']??"";
    $duration = $_POST['duration']??"";

    //write sql query
    $sql = "INSERT INTO prescription(Patient_Name, Doctor_Name, Medicine_Name, Dosage, Duration) VALUES('$patient_name', '$doctor_name', '$medicine_name', '$dosage', '$duration')";

    //chech data inserted successfuly
    if($patient_name == "" || $doctor_name == "" || $medicine_name == "" || $dosage == "" || $duration == "")
    {
        echo "enter all the details";
    }
    elseif($conn -> query($sql) === TRUE) 
    {
        echo "data inserted successfully";
    }
    else
    {
        echo "ERROR :".$conn ->connect_errno;
    }


$conn->close();
?>