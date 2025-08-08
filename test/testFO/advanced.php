<?php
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $date = $_POST['date'] ?? '';
    $check = $_POST['check'] ?? '';
    $status = $_POST['status'] ?? '';
    $list = $_POST['list'] ?? '';
    $result = $_POST['result'] ?? '';

    try {
        $stmt = $conn->prepare("INSERT INTO maintenance (assetID, mainDATE, checklist, situation, repiarANDmaintenanceLIST, result) VALUES (:id, :date, :check, :status, :list, :result)");
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':check', $check);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':list', $list);
        $stmt->bindParam(':result', $result);
        $stmt->execute();

        echo json_encode(['status' => 'success', 'message' => 'New request submitted successfully.']);
    } catch(PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Insert failed: ' . $e->getMessage()]);
    }
}
?>
