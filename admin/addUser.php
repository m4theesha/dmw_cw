<?php require_once __DIR__ . '/connect.php'; ?>

<?php
$name = $_POST['name'];
$email = $_POST['email'];
$pass = $_POST['pass'];
$role = $_POST['role'];
$currentDate = date('Y-m-d');

$sql = "INSERT INTO users(name, email, password, created_at, role) VALUES('$name', '$email', '$pass', '$currentDate', '$role')";

if ($conn->query($sql)) {
    echo "Query executed successfully";
    header('Location: /');
} else {
    echo "Query failed: " . $conn->error;
}

$conn->close();
?>