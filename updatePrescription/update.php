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
    $id = $_POST['id']??"";
    $patient_name = $_POST['patient_name']??"";
    $doctor_name = $_POST['doctor_name']??"";
    $medicine_name = $_POST['medicine_name']??"";
    $dosage = $_POST['dosage']??"";
    $duration = $_POST['duration']??"";

    //write sql query
    $sql = "UPDATE prescription SET ID='$id', Patient_Name='$patient_name', Doctor_Name='$doctor_name', Medicine_Name='$medicine_name', Dosage='$dosage', Duration='$duration'";

    if($conn -> query($sql) === TRUE) 
    if($conn->affected_rows > 0)
    {
        echo "Data Updated Successfuly!";
    }
    else
    {
        echo "ID doesn't exist in database!";
    }
    else
    {
        echo "error occuer";
    }

?>