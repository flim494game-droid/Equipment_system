<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] == NULL){
    header("Location: ../../pages/loginREGIS/real/login_F.php");
    exit;
}
if ($_SESSION['role'] == 'user') {
    header("Location: ../../user/index_user.php");
    exit;
}
include("connectdatabase.php");

// ดึงปีงบประมาณแบบไม่ซ้ำ
$yearRes = $conn->query("SELECT DISTINCT year FROM asset_register WHERE is_active = 1 ORDER BY year DESC")->fetchAll(PDO::FETCH_COLUMN);
// ดึงประเภทครุภัณฑ์
$typeRes = $conn->query("SELECT DISTINCT assetTYPE FROM asset_register ORDER BY assetTYPE")->fetchAll(PDO::FETCH_COLUMN);
// ดึงแผนก/username
$userRes = $conn->query("SELECT DISTINCT username FROM usersanddepartment WHERE is_active = 1 ORDER BY username")->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | DataTables</title>

  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;700&display=swap" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="../../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">

  <style>
    /* ✅ ใช้ Sarabun กับทุกองค์ประกอบ (ทั่วไป) */
    * {
      font-family: 'Sarabun', sans-serif !important;
    }

    body, html,
    h1, h2, h3, h4, h5, h6,
    p, span, a, li, ul, ol, div, section, article, aside, header, footer,
    label, input, select, textarea, button,
    table, th, td, thead, tbody, tfoot,
    .nav, .nav-link, .navbar, .main-sidebar, .content-wrapper,
    .dropdown-menu, .dropdown-item, .breadcrumb,
    .card, .card-title, .card-body, .card-header,
    .modal, .modal-title, .modal-body, .modal-footer,
    .btn, .form-control, .form-group, .alert, .badge,
    .pagination, .page-link, .toast, .tooltip,
    .dataTables_wrapper, .dataTable,
    .select2-container, .select2-selection, .select2-results {
      font-family: 'Sarabun', sans-serif !important;
    }

    /* ❗️ยกเว้นไม่ใช้ Sarabun กับพวกไอคอน */
    .fa, .fas, .far, .fal, .fad, .fab,
    .nav-icon, .icon, [class*="fa-"], i,
    .material-icons, [class*="ion-"] {
      font-family: 'Font Awesome 5 Free' !important;
      font-weight: 900 !important;
    }

    :root {
      --dark-moss-green: #606c38ff;
      --dark-moss-green2: #4d572dff;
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
      --grey: #363636ff;
    }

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

    /* Footer */
    .main-footer {
      background-color: var(--grey);
      color: var(--cornsilk);      font-weight: 500;
    }
  </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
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
    <a href="../../index.php" class="brand-link">
      <img src="../../dist/img/NMH.png" alt="NMH Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">ระบบครุภัณฑ์</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="../../dist/img/usericon.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Admin</a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
             with font-awesome or any other icon font library -->
           <li class="nav-item">
            <a href="../../index.php" class="nav-link">
            <i class="fas fa-home nav-icon"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>

          <li class="nav-header">Tables</li>

             <li class="nav-item">
                <a href="../../pages/tables/data_F.php" class="nav-link ">
                  <i class="fas fa-laptop nav-icon"></i>
                  <p>ตารางทะเบียนครุภัณฑ์</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../../pages/tables/maintenance_F.php" class="nav-link">
                    <i class="fas fa-tools nav-icon"></i>
                  <p>ตรวจสอบและซ่อมบำรุง</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../../pages/tables/status_F.php" class="nav-link">
                  <i class="fas fa-circle nav-icon"></i>
                  <p>สถานะการใช้งาน</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../../pages/tables/request_F.php" class="nav-link ">
                  <i class="fas fa-clipboard-list nav-icon"></i>
                  <p>คำร้องขอ</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../../pages/tables/employee_F.php" class="nav-link ">
                  <i class="far fa-solid fa-users nav-icon"></i>
                  <p>พนักงาน</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../../pages/tables/user_F.php" class="nav-link">
                  <i class="far fa-solid fa-user nav-icon"></i>
                  <p>ผู้ใช้งาน</p>
                </a>
              </li>

          <li class="nav-header">รายงาน</li>

              <li class="nav-item">
                <a href="../../report/table/assetPrice_F.php" class="nav-link ">
                  <i class="fas fa-dollar-sign nav-icon"></i>
                  <p>ราคารวมครุภัณฑ์</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../../report/table/REasset_F.php" class="nav-link active">
                  <i class="fas fa-file-alt nav-icon"></i>
                  <p>รายงานครุภัณฑ์</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../../report/table/REstatus_F.php" class="nav-link">
                  <i class="fas fa-info-circle nav-icon"></i>
                  <p>สถานะการใช้งาน</p>
                </a>
              </li>
              

          <li class="nav-header">การบันทึก</li>
          <li class="nav-item">
            <a href="../../pages/tables/loginlogout_log_F.php" class="nav-link">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p>
                บันทึกการเข้า-ออกระบบ
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../../pages/tables/activityLOG_F.php" class="nav-link">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p>
                บันทึกกิจกรรม
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../../pages/tables/Transfer_History_F.php" class="nav-link">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p>
                ประวัติการโอนย้าย
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../../pages/tables/export_LOG_F.php" class="nav-link">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p>
                กิจกรรมบันทึกไฟล์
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
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>รายงานครุภัณฑ์</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">รายงานครุภัณฑ์</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">

        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
              <div class="d-flex align-items-center justify-content-between w-100 flex-wrap">
                <div class="d-flex align-items-center">
                  <h3 class="card-title mb-0 mr-2">รายงานครุภัณฑ์</h3>
                </div>
                
                <div class="mt-2 mt-md-0 ml-auto">
                  <button onclick="exportExcel()" class="btn btn-success btn-sm">
                    <i class="fas fa-file-excel"></i> ส่งออก Excel
                  </button>
                  <button onclick="exportPDF()" class="btn btn-danger btn-sm ml-2">
                    <i class="fas fa-file-pdf"></i> ส่งออก PDF
                  </button>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-striped table-bordered">
                  <!-- header table -->
                  <thead>
                    <tr>
                      <th>หมายเลขเลขครุภัณฑ์</th>
                      <th>ชื่อครุภัณฑ์</th>
                      <th>ประเภทครุภัณฑ์</th>
                      <th>แผนก</th>
                      <th>ปีงบประมาณ</th>
                    </tr>
                  </thead>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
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
<script src="../../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="../../plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../../plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="../../plugins/jszip/jszip.min.js"></script>
<script src="../../plugins/pdfmake/pdfmake.min.js"></script>
<script src="../../plugins/pdfmake/vfs_fonts.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- AdminLTE App -->
<script src="../../dist/js/adminlte.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Page specific script -->
<script>
  $(function () {
    var table = $("#example1").DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: "REasset.php",
        type: "GET",
        data: function (d) {
          d.year = $('#filterYear').val();
          d.assetTYPE = $('#filterType').val();
          d.username = $('#filterUser').val();
        }
      },
      columns: [
        { data: "assetNUM" },
        { data: "assetNAME" },
        { data: "assetTYPE" },
        { data: "username" },
        { data: "year" }
      ],
      responsive: true,
      autoWidth: false
    });

    // ✅ นำ filter ที่ซ่อนไว้มาวางหลัง "Show entries"
    $('#example1_length').append($('#filters').html());

    // ✅ เมื่อ filter เปลี่ยน ให้ reload ตาราง
    $('#filterYear, #filterType, #filterUser').on('change', function () {
      table.draw();
    });

    table.buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });

  window.exportExcel = function () {
    const params = new URLSearchParams({
      yearFilter: $('#filterYear').val(),
      typeFilter: $('#filterType').val(),
      userFilter: $('#filterUser').val(),
    });
    window.location.href = "../export/export_excel_asset.php?" + params.toString();
  };

  window.exportPDF = function () {
    const params = new URLSearchParams({
      yearFilter: $('#filterYear').val(),
      typeFilter: $('#filterType').val(),
      userFilter: $('#filterUser').val(),
    });
    window.location.href = "../export/export_pdf_asset.php?" + params.toString();
  };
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
        window.location.href = "../../pages/loginREGIS/real/logout.php";
      }
    });
  });
</script>


  <!-- ✅ ตำแหน่งนี้แนะนำใส่ไว้ก่อนปิด </body> -->
  <div id="filters" style="display:none;">
    <label style="margin-left:8px;">
      ปี:
      <select id="filterYear" class="form-control form-control-sm">
        <option value="">-- ปีงบประมาณ --</option>
        <?php foreach($yearRes as $yr): ?>
          <option value="<?= htmlspecialchars($yr) ?>"><?= htmlspecialchars($yr) ?></option>
        <?php endforeach; ?>
      </select>
    </label>

    <label style="margin-left:8px;">
      ประเภท:
      <select id="filterType" class="form-control form-control-sm">
        <option value="">-- ประเภทครุภัณฑ์ --</option>
        <?php foreach($typeRes as $ty): ?>
          <option value="<?= htmlspecialchars($ty) ?>"><?= htmlspecialchars($ty) ?></option>
        <?php endforeach; ?>
      </select>
    </label>

    <label style="margin-left:8px;">
      แผนก:
      <select id="filterUser" class="form-control form-control-sm">
        <option value="">-- แผนก --</option>
        <?php foreach($userRes as $us): ?>
          <option value="<?= htmlspecialchars($us) ?>"><?= htmlspecialchars($us) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </div>

</body>
</html>
