<?php
$host     = 'localhost';
$port     = 3306;
$username = 'root';
$pass     = 'your_password';
$db       = 'defaultdb';

//  connection
$conn = new mysqli($host, $username, $pass, $db, $port);

//  Check  connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

//  appointment table
$sql = "SELECT * FROM appointments"; 
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>All Appointments</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f7f7f7;
        padding: 40px;
    }
    h2 {
        text-align: center;
        color: #333;
    }
    table {
        margin: 0 auto;
        border-collapse: collapse;
        width: 90%;
        background: #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    th, td {
        padding: 12px 16px;
        border-bottom: 1px solid #ddd;
        text-align: left;
    }
    th {
        background: #4CAF50;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    tr:hover {
        background: #f1f1f1;
    }
</style>
</head>
<body>

<h2>All Appointments</h2>

<?php if ($result && $result->num_rows > 0): ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Doctor Name</th>
            <th>Appointment Date</th>
            <th>Appointment Time</th>
            <th>Reason</th>
            <th>Status</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['ID']) ?></td>
                <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                <td><?= htmlspecialchars($row['appointment_date']) ?></td>
                <td><?= htmlspecialchars($row['appointment_time']) ?></td>
                <td><?= htmlspecialchars($row['reason']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php else: ?>
    <p style="text-align:center;">No appointments found.</p>
<?php endif; ?>

</body>
</html>

<?php
// ✅ Close the connection at the end
$conn->close();
?>
