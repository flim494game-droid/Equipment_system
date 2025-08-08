<?php
session_start(); // เรียกใช้ session
require_once '../../vendor/autoload.php';
include("connectdatabase.php");

use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;

// ดึง user_id จาก session
$userId = $_SESSION['id'] ?? null;

// กำหนดฟอนต์ที่รองรับภาษาไทย
$defaultConfig = (new ConfigVariables())->getDefaults();
$fontDirs = $defaultConfig['fontDir'];
$defaultFontConfig = (new FontVariables())->getDefaults();
$fontData = $defaultFontConfig['fontdata'];

$mpdf = new Mpdf([
    'fontDir' => array_merge($fontDirs, [__DIR__ . '/../../font']), // แก้ path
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

// filter
$conditions = ['s.is_active = 1'];
$params = [];

if (!empty($_GET['departmentFilter'])) {
    $conditions[] = 'ud.username = :departmentFilter';
    $params[':departmentFilter'] = $_GET['departmentFilter'];
}

$where = implode(' AND ', $conditions);

$sql = "
    SELECT ud.username, SUM(a.price) AS total_price 
    FROM status s
    JOIN asset_register a ON s.assetID = a.assetID
    JOIN usersanddepartment ud ON s.id = ud.id
    WHERE $where
    GROUP BY ud.username
";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
// filter



// สร้าง HTML สำหรับ PDF
$html = '
<h3 style="text-align: center;">รายงานราคารวมตามแผนก</h3>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>แผนก</th>
            <th>ราคารวม</th>
        </tr>
    </thead>
    <tbody>
';

foreach ($data as $row) {
    $html .= '<tr>';
    $html .= '<td>' . htmlspecialchars($row['username']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['total_price']) . '</td>';
    $html .= '</tr>';
}
$html .= '</tbody></table>';

// สร้างชื่อไฟล์ PDF
$fileName = 'ราคารวมตามแผนก_' . date('Ymd_His') . '.pdf';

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
        ':description' => 'Export รายงานราคารวมตามแผนก',
        ':ip_address'  => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        ':user_agent'  => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
    ]);
} catch (PDOException $e) {
    error_log("Export log error: " . $e->getMessage());
}

// ดาวน์โหลด PDF
$mpdf->Output($fileName, 'D');
exit;
