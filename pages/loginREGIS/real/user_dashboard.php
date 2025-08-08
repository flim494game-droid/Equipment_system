<?php
session_start();
if ($_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

?>
<h1>ยินดีต้อนรับ User: <?= htmlspecialchars($_SESSION['username']) ?></h1>
<a href="logout.php">Logout</a>
<a href="http://localhost/FR/AdminLTE-3.2.0/pages/function/index.php">Logout</a>

