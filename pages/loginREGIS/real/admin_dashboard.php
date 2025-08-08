<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
</head>
<body>
    <h1>ยินดีต้อนรับ Admin: <?= htmlspecialchars($_SESSION['user']) ?></h1>

    <ul>
        <li><a href="adduserFront.php">เพิ่มผู้ใช้</a></li>
        <li><a href="logout.php">ออกจากระบบ</a></li>
    </ul>

    <!-- เพิ่มในอนาคต: รายชื่อผู้ใช้ / ลบ / แก้ไข -->
</body>
</html>
