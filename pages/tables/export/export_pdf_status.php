<?php

require_once '..\..\..\plugins2\vendor\autoload.php';
include("../connectdatabase.php");

// ดึง user id จาก session หรือกำหนดเองถ้ายังไม่มี
$userId = isset($_SESSION['id']) ? $_SESSION['id'] : null;

use Mpdf\Mpdf;
$mpdf = new Mpdf([
    'default_font' => 'sarabun',
    'fontdata' => [
        'sarabun' => [
            'R' => 'Sarabun-Regular.ttf',
            'B' => 'Sarabun-Bold.ttf',
            'I' => 'Sarabun-Italic.ttf',
            'BI' => 'Sarabun-BoldItalic.ttf',
        ]
    ],
    'fontDir' => [__DIR__ . '/../../../font'],
]);

// filter
$conditions = ['s.is_active = 1'];
$params = [];

if (!empty($_GET['filterDepartment'])) {
    $conditions[] = 'ud.username = :filterDepartment';
    $params[':filterDepartment'] = $_GET['filterDepartment'];
}
if (!empty($_GET['filterStatus'])) {
    $conditions[] = 's.status = :filterStatus';
    $params[':filterStatus'] = $_GET['filterStatus'];
}

$where = implode(' AND ', $conditions);

$sql = "
    SELECT 
        a.assetNUM,
        e.employeename,
        ud.username,
        s.status
    FROM status s
    JOIN asset_register a ON s.assetID = a.assetID
    JOIN usersanddepartment ud ON s.id = ud.id
    JOIN employee e ON s.employeeID = e.employeeID
    WHERE $where
    ORDER BY s.date DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// สร้าง HTML
$html = '
<h3 style="text-align: center;">รายงานสถานะครุครุภัณฑ์</h3>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>หมายเลขครุภัณฑ์</th>
            <th>ผู้รับผิดชอบ</th>
            <th>แผนกที่ตั้ง</th>
            <th>สถานะ</th>
        </tr>
    </thead>
    <tbody>
';

foreach ($data as $row) {
    $html .= '<tr>';
    $html .= '<td>' . htmlspecialchars($row['assetNUM']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['employeename']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['username']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['status']) . '</td>';
    $html .= '</tr>';
}
$html .= '</tbody></table>';

// ชื่อไฟล์
$fileName = 'สถานะการใช้งาน_' . date('Ymd_His') . '.pdf';

// เขียน PDF
$mpdf->WriteHTML($html);

// ✅ บันทึกลง export_log
try {
    $insertSql = "INSERT INTO export_log 
        (user_id, file_name, export_type, description, ip_address, user_agent) 
        VALUES 
        (:user_id, :file_name, :export_type, :description, :ip_address, :user_agent)";
    
    $stmtLog = $conn->prepare($insertSql);
    $stmtLog->execute([
        ':user_id'     => $userId,
        ':file_name'   => $fileName,
        ':export_type' => 'pdf',
        ':description' => 'Export รายงานสถานะครุภัณฑ์',
        ':ip_address'  => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        ':user_agent'  => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
    ]);
} catch (PDOException $e) {
    error_log("Export log error: " . $e->getMessage());
}

// ดาวน์โหลดไฟล์
$mpdf->Output($fileName, 'D');
exit;
?>
