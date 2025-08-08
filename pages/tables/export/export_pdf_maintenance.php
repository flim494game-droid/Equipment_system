<?php

require_once '../../../plugins2/vendor/autoload.php';
include("../connectdatabase.php");
ini_set('pcre.backtrack_limit', '10000000');
ini_set('memory_limit', '1024M'); 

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


// ดึงข้อมูลจากฐานข้อมูล
$sql = "
    SELECT 
        m.maintenanceID,
        a.assetID,
        a.assetNAME,
        m.mainDATE,
        m.checklist,
        m.situation,
        m.maintenanceLIST,
        m.result
    FROM maintenance m
    JOIN asset_register a ON m.assetID = a.assetID
    WHERE m.is_active = 1
";

$stmt = $conn->query($sql);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// เริ่มสร้าง HTML
$html = '
<h3 style="text-align: center;">รายงานการตรวจสอบและซ่อมบำรุง</h3>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>รหัสการซ่อมบำรุง</th>
            <th>รหัสครุภัณฑ์</th>
            <th>ชื่อครุภัณฑ์</th>
            <th>วันที่ตรวจสอบ</th>
            <th>รายการตรวจสอบ</th>
            <th>สถานะการทำงาน</th>
            <th>รายการแจ้งซ่อม</th>
            <th>ผลการตรวจสอบ</th>
        </tr>
    </thead>
    <tbody>
';

foreach ($data as $row) {
    $html .= '<tr>';
    $html .= '<td>' . htmlspecialchars($row['maintenanceID']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['assetID']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['assetNAME']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['mainDATE']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['checklist']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['situation']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['maintenanceLIST']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['result']) . '</td>';
    $html .= '</tr>';
}
$html .= '</tbody></table>';

// สร้างชื่อไฟล์ PDF
$fileName = 'ตรวจสอบและซ่อมบำรุง_' . date('Ymd_His') . '.pdf';

// สร้าง PDF
$mpdf->WriteHTML($html);

// บันทึก log การ export
try {
    $logSql = "INSERT INTO export_log 
        (user_id, file_name, export_type, description, ip_address, user_agent) 
        VALUES 
        (:user_id, :file_name, :export_type, :description, :ip_address, :user_agent)";
    
    $stmtLog = $conn->prepare($logSql);
    $stmtLog->execute([
        ':user_id'     => $userId,
        ':file_name'   => $fileName,
        ':export_type' => 'pdf',
        ':description' => 'Export รายงานการตรวจสอบและซ่อมบำรุง',
        ':ip_address'  => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        ':user_agent'  => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
    ]);
} catch (PDOException $e) {
    error_log("Export log error: " . $e->getMessage());
}

// ดาวน์โหลด PDF
$mpdf->Output($fileName,dest:'D');
exit;
?>
