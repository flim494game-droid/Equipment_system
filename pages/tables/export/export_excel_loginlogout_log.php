<?php
require '..\..\..\plugins2\vendor\autoload.php';
require '../connectdatabase.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;



// ดึงข้อมูลการเข้าออกระบบ
$stmt = $conn->query("SELECT 
    l.created_at,
    ud.username,
    l.action,
    l.ip_address,
    l.user_agent
    FROM loginlogout_log l
    JOIN usersanddepartment ud ON l.id = ud.id");

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->fromArray(['เวลา', 'ผู้ใช้', 'การกระทำ', 'IP', 'อุปกรณ์'], NULL, 'A1');

$row = 2;
while ($emp = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $sheet->setCellValue('A'.$row, $emp['created_at']);
    $sheet->setCellValue('B'.$row, $emp['username']);
    $sheet->setCellValue('C'.$row, $emp['action']);
    $sheet->setCellValue('D'.$row, $emp['ip_address']);
    $sheet->setCellValue('E'.$row, $emp['user_agent']);
    $row++;
}

// ปรับขนาดคอลัมน์ให้อัตโนมัติ
foreach (range('A', 'E') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// ✅ บันทึก export log
try {
    $userId = $_SESSION['id'] ?? null; // ถ้ามี session
    $fileName = 'บันทึกการเข้า-ออกระบบ_' . date('Ymd_His') . '.xlsx';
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
        ':description' => 'Export บันทึกการเข้า-ออกระบบ (loginlogout_log)',
        ':ip' => $ip,
        ':user_agent' => $userAgent
    ]);
} catch (PDOException $e) {
    // ถ้าบันทึก log ล้มเหลว ไม่ต้องหยุดการ export
}

// ✅ ส่งไฟล์ Excel ออกไป
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
header('Content-Disposition: attachment;filename="' . $fileName . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
