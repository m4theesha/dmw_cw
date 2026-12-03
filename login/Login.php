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
$email = $_POST['email'];
$password = $_POST['pass'];


$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";

if ($email == "" || $password == "") {
    echo "All fields are required";
} else {
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        // Fetch as associative array
        $row = $result->fetch_assoc();
        if($row['role'] == 'admin') {
        ?>
        <script>window.location.href = 'https://admin.careplus.live?id=' + <?php echo $row['id'] ?></script>
        <?php
        } else if($row['role'] == 'patient') {
            ?>
            <script>window.location.href = '/patientDashboard'</script>
            <?php
        } else if($row['role'] == 'doctor') {
            ?>
            <script>window.location.href = '/doctorDashboard'</script>
            <?php
        }
    } else {
        echo "No results found";
    }

}

?>
