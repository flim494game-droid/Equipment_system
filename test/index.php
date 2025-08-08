<?php
session_start();
header('Content-Type: application/json');

$servername = "127.0.0.1";
$username = "root";
$password = "673190100";
$port = "3307";

try {
    $conn = new PDO("mysql:host=$servername;port=$port;dbname=computer_equipment;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Connection failed: ' . $e->getMessage()]);
    exit;
}

$role = $_SESSION['role'];

if ($role === 'admin') {
    echo '<a href="admin.php">Go to Admin Page</a>';
} elseif ($role === 'officer') {
    echo '<a href="officer.php">Go to Officer Page</a>';
} elseif ($role === 'user') {
    echo '<a href="user.php">Go to User Page</a>';
} else {
    echo "Invalid role.";
}
?>
