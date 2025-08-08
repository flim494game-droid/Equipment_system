<?php
require_once '..\..\..\plugins2\vendor\autoload.php';
include("../connectdatabase.php");

use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;



// ฟอนต์ภาษาไทย
$defaultConfig = (new ConfigVariables())->getDefaults();
$fontDirs = $defaultConfig['fontDir'];

$defaultFontConfig = (new FontVariables())->getDefaults();
$fontData = $defaultFontConfig['fontdata'];

$mpdf = new Mpdf([
    'fontDir' => array_merge($fontDirs, [__DIR__ . '/../../../font']),
    'fontdata' => $fontData + [
        'sarabun' => [
            'R' => 'Sarabun-Regular.ttf',
            'B' => 'Sarabun-Bold.ttf',
            'I' => 'Sarabun-Italic.ttf',
            'BI' => 'Sarabun-BoldItalic.ttf',
        ]
    ],
    'default_font' => 'sarabun'
]);

// ดึงข้อมูล activity logs
$sql = "
    SELECT 
        r.change_time,
    a.assetID,
    r.old_employee_name,
    r.new_employee_name,
    r.old_position_name,
    r.new_position_name
    FROM  responsible_changes r
    JOIN asset_register a ON r.assetID = a.assetID
    WHERE 1
";
$stmt = $conn->query($sql);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// สร้าง HTML
$html = '
<h3 style="text-align: center;">รายงานบันทึกกิจกรรม</h3>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>เวลา</th>
            <th>รหัสครุภัณฑ์</th>
            <th>ผู้รับผิดชอบเก่า</th>
            <th>ผู้รับผิดชอบใหม่</th>
            <th>ตำแหน่งครุภัณฑ์เก่า</th>
            <th>ตำแหน่งครุภัณฑ์ใหม่</th>
        </tr>
    </thead>
    <tbody>
';

foreach ($data as $row) {
    $html .= '<tr>';
    $html .= '<td>' . htmlspecialchars($row['change_time']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['assetID']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['old_employee_name']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['new_employee_name']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['old_position_name']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['new_position_name']) . '</td>';
    $html .= '</tr>';
}
$html .= '</tbody></table>';

// ✅ บันทึก export_log
try {
    $fileName = 'ประวัติการโอนย้าย_' . date('Ymd_His') . '.pdf';
    $userId = $_SESSION['id'] ?? null;
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;

    $logStmt = $conn->prepare("
        INSERT INTO export_log (user_id, file_name, export_type, description, ip_address, user_agent)
        VALUES (:user_id, :file_name, :export_type, :description, :ip, :user_agent)
    ");
    $logStmt->execute([
        ':user_id' => $userId,
        ':file_name' => $fileName,
        ':export_type' => 'pdf',
        ':description' => 'Export ประวัติการโอนย้าย (activity logs)',
        ':ip' => $ip,
        ':user_agent' => $userAgent
    ]);
} catch (PDOException $e) {
    // ไม่ต้องหยุด script ถ้า log พัง
}

// ✅ สร้างและแสดง PDF
$mpdf->WriteHTML($html);
$mpdf->Output($fileName, 'D');

?>
