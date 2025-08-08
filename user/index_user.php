<?php
include("databaseconnect.php");
if (!isset($_SESSION['role']) || $_SESSION['role'] == NULL){
    header("Location: ../pages/loginREGIS/real/login_F.php");
    exit;
}
if ($_SESSION['role'] == 'admin') {
    header("Location: ../index.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ระบบครุภัณฑ์คอมพิวเตอร์</title>

  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;700&display=swap" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="../plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="../plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="../plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="../plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="../plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="../plugins/summernote/summernote-bs4.min.css">
  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <!-- Font Awesome CDN -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    :root {
      --dark-moss-green: #606c38ff;
      --dark-moss-green2: #4d572dff;
      --dark-moss-green3: #181b0fff;
      --pakistan-green: #283618ff;
      --cornsilk: #fefae0ff;
      --earth-yellow: #dda15eff;
      --tigers-eye: #bc6c25ff;
      --tea-green: #ccd5aeff;
      --beige: #e9edc9ff;
      --papaya-whip: #faedcdff;
      --buff: #d4a373ff;
      --timberwolf: #dad7cdff;
      --sage: #a3b18aff;
      --fern-green: #588157ff;
      --hunter-green: #3a5a40ff;
      --brunswick-green: #344e41ff;
      --BGray: #6c757d;
      --grey: #363636ff;
    }

    /* ใช้ Sarabun กับทุกองค์ประกอบ */
    * {
      font-family: 'Sarabun', sans-serif !important;
    }

    /* ยกเว้นไอคอน */
    .fa, .fas, .far, .fal, .fad, .fab,
    .nav-icon, .icon, [class*="fa-"], i,
    .material-icons, [class*="ion-"] {
      font-family: 'Font Awesome 5 Free' !important;
      font-weight: 900 !important;
    }

    /* Body and general background */
    /* body {
      background-color: var(--cornsilk) ;
      color: var(--pakistan-green);
    } */

    /* Navbar */
    .main-header.navbar {
      background-color: var(--grey);
      color: var(--pakistan-green);
    }
    .main-header.navbar a.nav-link, 
    .main-header.navbar .navbar-nav .nav-link {
      color: var(--cornsilk);
    }
    .main-header.navbar a.nav-link:hover {
      color: var(--buff);
    }

    /* Sidebar */
    .main-sidebar {
      background-color: var(--dark-moss-green);
      color: var(--cornsilk);
    }
    .main-sidebar .brand-link {
      background-color: var(--dark-moss-green);
      color: var(--cornsilk);
    }
    .main-sidebar .brand-link:hover {
      background-color: var(--dark-moss-green2);
      color: var(--pakistan-green);
    }
    /* .main-sidebar .user-panel {
      border-bottom: 1px solid var(--earth-yellow);
    } */
    .main-sidebar .nav-sidebar > .nav-item > .nav-link {
      color: var(--cornsilk);
    }
    .main-sidebar .nav-sidebar > .nav-item > .nav-link.active {
      background-color: var(--earth-yellow);
      color: var(--cornsilk);
      font-weight: 600;
    }
    .main-sidebar .nav-sidebar > .nav-item > .nav-link:hover {
      background-color: var(--dark-moss-green2);
      color: var(--cornsilk);
    }
    /* .content-wrapper {
      background-color: var(--cornsilk);
    } */
    
    /* Small boxes */
    .small-box.bg-info {
      background-color: var(--dark-moss-green) !important;
      color: var(--cornsilk) !important;
    }
    .small-box.bg-success {
      background-color: var(--dark-moss-green) !important;
      color: var(--cornsilk) !important;
    }
    .small-box .icon {
      color: var(--earth-yellow);
    }
    .small-box-footer:hover {
      background: var(--earth-yellow);
      color: var(--pakistan-green) !important;
    }

    /* Cards */
    /* .card {
      border: 1px solid var(--dark-moss-green);
    }
    .card-header{
      background-color: var(--dark-moss-green);
      color: var(--cornsilk) !important;
    }
    .card-tools .btn-tool {
      color: var(--pakistan-green);

    }
    .card-tools{
      color: var(--pakistan-green) !important;
    }
    .card-footer {
      background-color:#fff;
      color: var(--cornsilk);
    }
    .card-footer .btn-secondary {
      background-color: var(--cornsilk);
      border-color: var(--earth-yellow);
      color: var(--pakistan-green);
    }
    .card-footer .btn-secondary:hover {
      background-color: var(--cornsilk);
      border-color: var(--tigers-eye);
      color: var(--cornsilk);
    } */

    /* Buttons */
    /* .btn-primary {
      background-color: var(--earth-yellow);
      border-color: var(--earth-yellow);
      color: var(--pakistan-green);
    }
    .btn-primary:hover {
      background-color: var(--tigers-eye);
      border-color: var(--tigers-eye);
      color: var(--cornsilk);
    } */

    /* Footer */
    .main-footer {
      background-color: var(--grey);
      color: var(--cornsilk);      font-weight: 500;
    }

    /* Table Headers */
    /* .table {
      color: var(--pakistan-green);
    } */

    /* table.dataTable thead th {
      background-color: var(--dark-moss-green);
      color: white;
    } */

    /* DataTable rows */
    /* table.dataTable {
      background-color: white !important;
    }

    table.dataTable tbody tr {
      background-color: white !important;
    }

    table.dataTable tbody tr:nth-child(even) {
      background-color: #f0f3dc;
    }
    /* ซ่อนข้อความ Showing ... */
    /* div.dataTables_info {
      display: none;
    } */

    /* ซ่อนปุ่ม Previous / Next */
    /* div.dataTables_paginate {
      display: none;
    } */ */

  </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed"> <!-- sidebar-collapse ทำให้ปิดอัตโนมัติ-->
<div class="wrapper">
    <!-- Navbar -->
<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button">
        <i class="fas fa-bars"></i>
      </a>
    </li>
  </ul>

  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">
    <li class="nav-item">
      <a href="#" id="logoutBtn" class="nav-link">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </li>
  </ul>
</nav>

  <!-- /.navbar -->
     <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="./index_user.php" class="brand-link">
      <img src="../dist/img/NMH.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">ระบบครุภัณฑ์</span>
    </a>


    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="../dist/img/usericon.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="./index_user.php" class="d-block">
            <?php echo htmlspecialchars($_SESSION['username']); ?>
          </a>
        </div>

      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="./index_user.php" class="nav-link active">
            <i class="fas fa-home nav-icon"></i>
              <p>
                หน้าหลัก
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./tables/asset_F.php" class="nav-link">
              <i class="fas fa-computer nav-icon"></i>
              <p>
                ครุภัณฑ์ในแผนก
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./tables/tracking_system_F.php" class="nav-link">
              <i class="nav-icon far fa-wrench"></i>
              <p>
                ระบบติดตามงานซ่อม
                <!-- <span class="badge badge-info right">2</span> -->
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="./tables/repair_F.php" class="nav-link">
              <i class="nav-icon far fa-bullhorn"></i>
              <p>
                ระบบแจ้งซ่อม
              </p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu --> 
    </div>
    <!-- /.sidebar -->
  </aside>
    <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">หน้าหลัก</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">หน้าหลัก</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row equal-height">
          <!-- จำนวนครุภัณฑ์ -->
          <div class="col-lg-6 col-6">
            <div class="small-box bg-info">
              <div class="inner">
                <h3>
                  <?php
                    try {
                      $stmt = $conn->prepare("
                        SELECT COUNT(*) AS total
                        FROM status s
                        LEFT JOIN usersanddepartment ud ON s.id = ud.id
                        WHERE ud.id = :id
                      ");
                      $stmt->bindValue(':id', $_SESSION['id'], PDO::PARAM_INT);
                      $stmt->execute();
                      $row = $stmt->fetch(PDO::FETCH_ASSOC);
                      echo number_format($row['total']);
                    } catch (PDOException $e) {
                      echo "ผิดพลาด: " . $e->getMessage();
                    }
                  ?>
                </h3>
                <p>จำนวนครุภัณฑ์คอมพิวเตอร์ในแผนก</p>
              </div>
              <div class="icon">
                <i class="fa-solid fa-computer"></i>
              </div>
              <a href="./tables/asset_F.php" class="small-box-footer">
                ดูเพิ่มเติม <i class="fas fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>

          <!-- จำนวนผู้ใช้งาน -->
          <div class="col-lg-6 col-6">
            <div class="small-box bg-success">
              <div class="inner">
                <h3>
                  <?php
                    try {
                      $stmt = $conn->prepare("
                        SELECT COUNT(*) AS total
                        FROM request r 
                        LEFT JOIN
                        usersanddepartment ud ON r.id = ud.id
                        WHERE ud.id = :id
                      ");
                      $stmt->bindValue(':id', $_SESSION['id'], PDO::PARAM_INT);
                      $stmt->execute();
                      $row = $stmt->fetch(PDO::FETCH_ASSOC);
                      echo number_format($row['total']);
                    } catch (PDOException $e) {
                      echo "ผิดพลาด: " . $e->getMessage();
                    }
                  ?>
                </h3>
                <p>จำนวนคำร้องแจ้งซ่อมในแผนก</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
              <a href="./tables/tracking_system_F.php" class="small-box-footer">
                ดูเพิ่มเติม <i class="fas fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>
        </div>

        <!-- /.row -->

        <!-- TABLE: LATEST ORDERS -->
            <div class="card">
              <div class="card-header border-transparent">
                <h3 class="card-title">ครุภัณฑ์ในแผนก</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                  <button type="button" class="btn btn-tool" data-card-widget="remove">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-striped table-bordered">
                    <thead>
                    <tr>
                      <th>หมายเลขเลขครุภัณฑ์</th>
                      <th>ผู้รับผิดชอบ</th>
                      <th>สถานะ</th>
                    </tr>
                    </thead>
                </table>
                <!-- /.table-responsive -->
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
                <a href="./tables/asset_F.php" class="btn btn-sm btn-secondary float-right">ดูทั้งหมด</a>
              </div>
              <!-- /.card-footer -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->

      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
   <footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      ระบบครุภัณฑ์
    </div>
    โรงพยาบาลเทศบาลนครนครศรีธรรมราช
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="../plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="../plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="../plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="../plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="../plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="../plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="../plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="../plugins/moment/moment.min.js"></script>
<script src="../plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="../plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="../plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="../plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="../dist/js/adminlte.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  $(function () {
  $("#example1").DataTable({
    processing: true,
    serverSide: true,
    ajax: "get_data.php", 
    pageLength: 10,           
    searching: false,
    info: false,
    lengthChange: false,     
    columns: [
      { data: "assetNUM" },
      { data: "employeename" }, 
      { data: "status" }
    ],
    responsive: true,
    autoWidth: false,
  });
});
  document.getElementById("logoutBtn").addEventListener("click", function (e) {
    e.preventDefault();
    Swal.fire({
      title: "คุณแน่ใจหรือไม่?",
      text: "คุณจะออกจากระบบ",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "ใช่, ออกจากระบบ",
      cancelButtonText: "ยกเลิก"
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = "../pages/loginREGIS/real/logout.php";
      }
    });
  });

</script>
</body>
</html>