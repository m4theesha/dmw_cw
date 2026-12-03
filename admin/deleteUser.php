<?php require_once __DIR__ . '/connect.php'; ?>

<?php
$id = $_POST['id'];

$sql = "DELETE FROM users WHERE id = '$id'";

if ($conn->query($sql)) {
    echo "Query executed successfully";
    header('Location: /');
} else {
    echo "Query failed: " . $conn->error;
}

$conn->close();
?>