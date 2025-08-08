<?php
$servername = "localhost";
$username = "root";
$password = "123456";
$port = "3307";
$dbname = "computer_equipment";

try {
    $conn = new PDO("mysql:host=$servername;port=$port;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "
        SELECT 
            MONTH(`date`) AS month, 
            COUNT(*) AS count,
            SUM(CASE WHEN status = 'done' THEN 1 ELSE 0 END) AS done_count
        FROM request 
        GROUP BY MONTH(`date`) 
        ORDER BY MONTH(`date`)
    ";

    $stmt = $conn->query($sql);

    $data = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $data[] = [
            "month" => (int)$row["month"],
            "count" => (int)$row["count"],
            "done" => (int)$row["done_count"]
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($data);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "เกิดข้อผิดพลาด: " . $e->getMessage()]);
    exit;
}
?>
