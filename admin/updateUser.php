<?php require_once __DIR__ . '/connect.php'; ?>

<?php
$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$pass = $_POST['pass'];
$role = $_POST['role'];
$currentDate = date('Y-m-d');

$sql = "UPDATE users SET name = '$name', email = '$email', password = '$pass', role = '$role' WHERE id = '$id'";

if ($conn->query($sql)) {
    echo "Query executed successfully";
    header('Location: /');
} else {
    echo "Query failed: " . $conn->error;
}

$conn->close();

header('Location: /');
?>