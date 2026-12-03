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

$id = $_POST['id']??"";
//sql to delete a record
$sql = "DELETE FROM appointments where ID='$id'";

if($conn -> query($sql) === TRUE) 
    if($conn->affected_rows > 0)
    {
        echo "Data Deleted Successfuly!";
    }
    else
    {
        echo "ID doesn't exist in database!";
    }
else
{
    echo "error occuer";
}

?>