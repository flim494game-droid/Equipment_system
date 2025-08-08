<?php
require 'D:\xammp\htdocs\FR\AdminLTE-3.2.0\plugins2\vendor\autoload.php';
require 'db.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$stmt = $pdo->query("SELECT name, email, position, salary FROM employees");

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->fromArray(['ชื่อ', 'Email', 'ตำแหน่ง', 'เงินเดือน'], NULL, 'A1');

$row = 2;
while ($emp = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $sheet->setCellValue('A'.$row, $emp['name']);
    $sheet->setCellValue('B'.$row, $emp['email']);
    $sheet->setCellValue('C'.$row, $emp['position']);
    $sheet->setCellValue('D'.$row, $emp['salary']);
    $row++;
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="report.xlsx"');
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
