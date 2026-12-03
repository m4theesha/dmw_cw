<?php
// Connect to database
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

echo "";

// Get all details from reprts table
$result = $conn->query("SELECT * FROM report");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Doctors List</title>
    <style>
        body
        {
            text-align: center;
            background-image: url(ReportView.png);
            background-size: cover;
           
            
        }

        h2 
        {
            color: #333;
            text-align: center;
            padding: 30px 40px;
            
        }
        .rdetails {
            
            position: absolute;
            text-align: center;
            right: 0;
            height: fit-content;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 450px;
            margin-right: 500px;
            backdrop-filter: blur(20px);
            
        }
        .title
        {
            
            text-align: center;
            backdrop-filter: blur(20px);  
            
        }
        .btn 
        {
            display: inline-block;
            width: 20%;
            padding: 12px;
            background-color: #ff6600;
            color: white;
            font-size: 16px;
            text-align: center;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 500px;
            transition: all 0.3s ease;
            display: inline-block;
            
            
        }
    </style>
</head>
<body>
    
    <div class="title">
        <h2>Lab report Request View</h2>
        </div>
        <div class="rdetails">
        <?php 
        // Show data
        if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
        echo $row['patient_id'] . " - " . $row['test_type'] . " - " . $row['notes'] . "<br>";
        }
        } else {
        echo "No data found";
        }   
    
        ?>
    </div>
        <a href="AddLabReq.html" class="btn">Back</a>
</body>
</html>

<?php $conn->close(); ?>
