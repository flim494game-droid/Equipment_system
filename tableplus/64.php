<?php
$fontData = file_get_contents('D:/xammp/htdocs/FR/AdminLTE-3.2.0/font/Sarabun-Regular.ttf');
echo base64_encode($fontData);
