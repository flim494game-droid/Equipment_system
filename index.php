<?php
include("databaseconnect.php");
if ($_SESSION['role'] == NULL) {
    header("Location: ./pages/loginREGIS/real/login_F.php");
    exit;
}
elseif ($_SESSION['role'] == 'user') {
    header("Location: ./user/index_user.php");
    exit;
}

include("header.php");
include("navbar.php");
include("sidebar_menu.php");
include("maincontent.php");
include("footer.php");
?>
