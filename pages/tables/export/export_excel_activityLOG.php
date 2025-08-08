<?php
require '..\..\..\plugins2\vendor\autoload.php';
require '../connectdatabase.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;



$stmt = $conn->query("SELECT 
    al.created_at,
    ud.username,
    al.action,
    al.asset_id,
    al.message,
    al.log_level
    FROM activity_logs al 
    LEFT JOIN usersanddepartment ud ON al.user_id = ud.id
    LEFT JOIN asset_register ar ON al.asset_id = ar.assetID
    WHERE 1");

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->fromArray(['เวลา', 'ผู้ใช้งาน', 'การกระทำ', 'รหัสครุภัณฑ์', 'ข้อความ', 'ระดับ'], NULL, 'A1');

$row = 2;
while ($emp = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $sheet->setCellValue('A'.$row, $emp['created_at']);
    $sheet->setCellValue('B'.$row, $emp['username']);
    $sheet->setCellValue('C'.$row, $emp['action']);
    $sheet->setCellValue('D'.$row, $emp['asset_id']);
    $sheet->setCellValue('E'.$row, $emp['message']);
    $sheet->setCellValue('F'.$row, $emp['log_level']);
    $row++;
}

// ปรับขนาดคอลัมน์ให้อัตโนมัติ
foreach (range('A', 'F') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// ✅ บันทึก export log
try {
    $userId = $_SESSION['id'] ?? null; // ถ้ามี session user
    $fileName = 'บันทึกกิจกรรม_' . date('Ymd_His') . '.xlsx';
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;

    $logStmt = $conn->prepare("
        INSERT INTO export_log (user_id, file_name, export_type, description, ip_address, user_agent)
        VALUES (:user_id, :file_name, :export_type, :description, :ip, :user_agent)
    ");

    $logStmt->execute([
        ':user_id' => $userId,
        ':file_name' => $fileName,
        ':export_type' => 'excel',
        ':description' => 'Export บันทึกกิจกรรม (activity_logs)',
        ':ip' => $ip,
        ':user_agent' => $userAgent
    ]);
} catch (PDOException $e) {
    // Logging ล้มเหลวไม่ควรหยุดการดาวน์โหลด
}

// ✅ ส่งไฟล์ให้ผู้ใช้ดาวน์โหลด
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
header('Content-Disposition: attachment;filename="' . $fileName . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
