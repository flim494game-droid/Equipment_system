<?php

require_once '..\..\..\plugins2\vendor\autoload.php';
include("../connectdatabase.php");

use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;

// ดึง user_id จาก session
$userId = isset($_SESSION['id']) ? $_SESSION['id'] : null;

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

// ดึงข้อมูล
$sql = "
    SELECT 
        l.created_at,
        ud.username,
        l.action,
        l.ip_address,
        l.user_agent
    FROM loginlogout_log l
    JOIN usersanddepartment ud ON l.id = ud.id
";
$stmt = $conn->query($sql);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// สร้าง HTML
$html = '
<h3 style="text-align: center;">รายงานบันทึกการเข้า-ออกระบบ</h3>
<table border="1" cellpadding="5" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>เวลา</th>
            <th>ผู้ใช้</th>
            <th>การกระทำ</th>
            <th>IP</th>
            <th>อุปกรณ์</th>
        </tr>
    </thead>
    <tbody>
';

foreach ($data as $row) {
    $html .= '<tr>';
    $html .= '<td>' . htmlspecialchars($row['created_at']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['username']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['action']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['ip_address']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['user_agent']) . '</td>';
    $html .= '</tr>';
}
$html .= '</tbody></table>';

// สร้างไฟล์ PDF
$fileName = 'บันทึกการเข้า-ออกระบบ_' . date('Ymd_His') . '.pdf';
$mpdf->WriteHTML($html);

// ✅ บันทึก log การ export
try {
    $insertSql = "INSERT INTO export_log 
        (user_id, file_name, export_type, description, ip_address, user_agent) 
        VALUES 
        (:user_id, :file_name, :export_type, :description, :ip_address, :user_agent)";
        
    $stmtInsert = $conn->prepare($insertSql);
    $stmtInsert->execute([
        ':user_id'     => $userId,
        ':file_name'   => $fileName,
        ':export_type' => 'pdf',
        ':description' => 'Export รายงานบันทึกการเข้า-ออกระบบ',
        ':ip_address'  => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        ':user_agent'  => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
    ]);
} catch (PDOException $e) {
    error_log('Error inserting export log: ' . $e->getMessage());
}

// ให้ดาวน์โหลด PDF
$mpdf->Output($fileName, 'D');
exit;
?>
