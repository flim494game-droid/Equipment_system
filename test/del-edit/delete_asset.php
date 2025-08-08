<?php
$servername = "127.0.0.1";
$username = "root";
$password = "673190100";
$port = "3307";

try {
    $conn = new PDO("mysql:host=$servername:$port;dbname=computer_equipment;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(["message" => "เชื่อมต่อไม่สำเร็จ: " . $e->getMessage()]);
    exit;
}

if (!empty($_POST['id'])) {
    $stmt = $conn->prepare("DELETE FROM asset_register WHERE assetID = :id");
    $stmt->bindParam(':id', $_POST['id']);
    if ($stmt->execute()) {
        echo json_encode(["message" => "ลบข้อมูลสำเร็จ"]);
    } else {
        echo json_encode(["message" => "ไม่สามารถลบข้อมูลได้"]);
    }
} else {
    echo json_encode(["message" => "ไม่พบ ID"]);
}
