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
        al.created_at,
        ud.username,
        al.action,
        al.asset_id,
        al.message,
        al.log_level
    FROM activity_logs al
    LEFT JOIN usersanddepartment ud ON al.user_id = ud.id
    LEFT JOIN asset_register ar ON al.asset_id = ar.assetID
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
            <th>ผู้ใช้ (ID)</th>
            <th>การกระทำ</th>
            <th>Asset ID</th>
            <th>ข้อความ</th>
            <th>ระดับ</th>
        </tr>
    </thead>
    <tbody>
';

foreach ($data as $row) {
    $html .= '<tr>';
    $html .= '<td>' . htmlspecialchars($row['created_at']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['username']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['action']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['asset_id']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['message']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['log_level']) . '</td>';
    $html .= '</tr>';
}
$html .= '</tbody></table>';

// ✅ บันทึก export_log
try {
    $fileName = 'บันทึกกิจกรรม_' . date('Ymd_His') . '.pdf';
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
        ':description' => 'Export รายงานบันทึกกิจกรรม (activity logs)',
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
