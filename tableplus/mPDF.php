<?php
require 'D:\xammp\htdocs\FR\AdminLTE-3.2.0\plugins2\vendor\autoload.php';
require 'db.php';

use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;

$defaultConfig = (new ConfigVariables())->getDefaults();
$fontDirs = $defaultConfig['fontDir'];

$defaultFontConfig = (new FontVariables())->getDefaults();
$fontData = $defaultFontConfig['fontdata'];

$mpdf = new Mpdf([
    'fontDir' => array_merge($fontDirs, [
        __DIR__ . 'D:/xammp/htdocs/FR/AdminLTE-3.2.0/font', // ที่เก็บฟอนต์ Sarabun
    ]),
    'fontdata' => $fontData + [
        'sarabun' => [
            'R' => 'Sarabun-Regular.ttf',
            'B' => 'Sarabun-Bold.ttf',
            'I' => 'Sarabun-Italic.ttf',
            'BI' => 'Sarabun-BoldItalic.ttf',
        ]
    ],
    'default_font' => 'sarabun',
]);

$stmt = $pdo->query("SELECT * FROM department ORDER BY departmentID ASC");
$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

$html = '
<style>
    body {
        font-family: "sarabun", sans-serif;
        font-size: 14pt;
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        border: 1px solid #333;
        padding: 8px;
        text-align: center;
    }

    th {
        background-color: #f2f2f2;
    }
</style>

<h2>รายงานรายชื่อพนักงาน</h2>
<h2>Test ภาษาไทย + English</h2>
<table>
    <thead>
        <tr>
            <th>รหัสแผนก</th>
            <th>ชื่อแผนก</th>
        </tr>
    </thead>
    <tbody>';

$i = 1;
foreach ($employees as $emp) {
    $html .= '<tr>
        <td>' . $i++ . '</td>
        <td>' . htmlspecialchars($emp['departmentID']) . '</td>
        <td>' . htmlspecialchars($emp['departmentNAME']) . '</td>
    </tr>';
}

$html .= '</tbody></table>';

$mpdf->WriteHTML($html);
$mpdf->Output('employees_report.pdf', \Mpdf\Output\Destination::INLINE); // หรือ DOWNLOAD ถ้าต้องการแนบให้โหลด
exit;
