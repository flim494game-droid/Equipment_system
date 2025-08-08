<?php
header('Content-Type: application/json; charset=utf-8');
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
?>