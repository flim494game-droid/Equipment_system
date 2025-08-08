<?php
require_once '..\..\..\plugins2\vendor\autoload.php';
include("../connectdatabase.php");

use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;



// ดึง user id จาก session หรือกำหนดเองถ้ายังไม่มี
$userId = isset($_SESSION['id']) ? $_SESSION['id'] : null;

// กำหนดฟอนต์ที่รองรับภาษาไทย
$defaultConfig = (new ConfigVariables())->getDefaults();
$fontDirs = $defaultConfig['fontDir'];

$defaultFontConfig = (new FontVariables())->getDefaults();
$fontData = $defaultFontConfig['fontdata'];

// สร้าง mPDF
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

// filter
$conditions = ['a.is_active = 1'];
$params = [];

if (!empty($_GET['filterType'])) {
    $conditions[] = 'a.assetTYPE = :filterType';
    $params[':filterType'] = $_GET['filterType'];
}
if (!empty($_GET['filterBrand'])) {
    $conditions[] = 'a.brand = :filterBrand';
    $params[':filterBrand'] = $_GET['filterBrand'];
}
if (!empty($_GET['filterYear'])) {
    $conditions[] = 'a.year = :filterYear';
    $params[':filterYear'] = $_GET['filterYear'];
}

$where = implode(' AND ', $conditions);

$sql = "
    SELECT 
        a.assetID,
        a.assetNUM,
        a.assetTYPE,
        a.assetNAME,
        a.brand,
        a.model,
        a.Serial_No,
        a.date,
        a.`source`,
        a.price,
        a.`year`
    FROM 
        asset_register a
    WHERE $where
    ORDER BY a.date
";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
// filter

// สร้าง HTML สำหรับ PDF
$html = '
<h3 style="text-align: center;">รายงานทะเบียนครุภัณฑ์</h3>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>รหัสครุภัณฑ์</th>
            <th>หมายเลขครุภัณฑ์ตามแบบ พด.2</th>
            <th>ประเภทครุภัณฑ์</th>
            <th>ชื่อครุภัณฑ์</th>
            <th>ยี่ห้อ</th>
            <th>รุ่น</th>
            <th>Serial No.</th>
            <th>วันที่ได้รับ</th>
            <th>แหล่งที่มา</th>
            <th>ราคาจัดซื้อ</th>
            <th>ปีงบประมาณ</th>
        </tr>
    </thead>
    <tbody>
';

foreach ($data as $row) {
    $html .= '<tr>';
    $html .= '<td>' . htmlspecialchars($row['assetID']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['assetNUM']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['assetTYPE']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['assetNAME']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['brand']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['model']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['Serial_No']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['date']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['source']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['price']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['year']) . '</td>';
    $html .= '</tr>';
}

$html .= '</tbody></table>';

// สร้างชื่อไฟล์ PDF
$fileName = 'ทะเบียนครุภัณฑ์_' . date('Ymd_His') . '.pdf';

// สร้าง PDF
$mpdf->WriteHTML($html);

// บันทึก export_log ลงฐานข้อมูล
try {
    $insertSql = "INSERT INTO export_log 
        (user_id, file_name, export_type, description, ip_address, user_agent) 
        VALUES 
        (:user_id, :file_name, :export_type, :description, :ip_address, :user_agent)";
    $stmtInsert = $conn->prepare($insertSql);

    $description = 'Export ตารางครุภัณต์คอมพิวเตอร์'; // ถ้าไม่มีข้อความอะไรจะใส่เป็นว่าง (ไม่เป็น NULL)
    $export_type = 'pdf';
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

    $stmtInsert->execute([
        ':user_id' => $userId,
        ':file_name' => $fileName,
        ':export_type' => $export_type,
        ':description' => $description,
        ':ip_address' => $ipAddress,
        ':user_agent' => $userAgent
    ]);
} catch (PDOException $e) {
    error_log('Export log insert error: ' . $e->getMessage());
}

// แสดงไฟล์ PDF ใน browser และให้ดาวน์โหลดอัตโนมัติ
$mpdf->Output($fileName, dest: 'D'); // D = Download

exit;
?>
