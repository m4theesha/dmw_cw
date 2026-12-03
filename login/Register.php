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



//get user input
$name =$_POST['name'];
$email= $_POST['email'];
$password= $_POST['pass'];
$currentDate = date('Y-m-d');



$sql = "INSERT INTO users (name, email, password, created_at, role) 
        VALUES ('$name', '$email', '$password', '$currentDate', 'patient')";


//check data inserted successfuly
if($name =="" || $email=="" || $password=="")
     {
    echo "All fields are required";
    }

    
else{
    $result = $conn->query($sql);
    if($result){
        ?> <script>window.location.href = '/patientDashboard'</script> <?php
    }else{
        echo "Failed";
    }
}
$conn->close();
 ?>
