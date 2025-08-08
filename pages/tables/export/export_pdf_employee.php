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
        e.employeeNUM,
        e.employeename,
        ud.username
    FROM employee e
    JOIN usersanddepartment ud ON e.departmentID = ud.id
    WHERE e.is_active = 1
";

$stmt = $conn->query($sql);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// เริ่มสร้าง HTML
$html = '
<h3 style="text-align: center;">รายชื่อพนังงาน</h3>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>รหัสพนังงาน</th>
            <th>ชื่อพนังงาน</th>
            <th>แผนก</th>
        </tr>
    </thead>
    <tbody>
';

foreach ($data as $row) {
    $html .= '<tr>';
    $html .= '<td>' . htmlspecialchars($row['employeename']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['employeename']) . '</td>';
    $html .= '<td>' . htmlspecialchars($row['username']) . '</td>';
    $html .= '</tr>';
}
$html .= '</tbody></table>';

// สร้างชื่อไฟล์ PDF
$fileName = 'รายชื่อพนังงาน' . date('Ymd_His') . '.pdf';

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
        ':description' => 'Export รายชื่อพนังงาน',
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
