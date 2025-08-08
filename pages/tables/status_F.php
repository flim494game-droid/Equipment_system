<?php
include("connectdatabase.php");
if (!isset($_SESSION['role']) || $_SESSION['role'] == NULL){
    header("Location: ../../pages/loginREGIS/real/login_F.php");
    exit;
}
if ($_SESSION['role'] == 'user') {
    header("Location: ../../user/index_user.php");
    exit;
}

// ดึงปีงบประมาณแบบไม่ซ้ำ
$usernameRes = $conn->query("SELECT DISTINCT username FROM usersanddepartment WHERE is_active = 1 ORDER BY username")->fetchAll(PDO::FETCH_COLUMN);
// ดึงแผนก/username
$statusRes = $conn->query("SELECT DISTINCT status FROM status ORDER BY statusID")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ระบบครุภัณฑ์คอมพิวเตอร์</title>
  <script src="../../plugins/jquery/jquery.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="../../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">
  <!-- เพิ่ม select2 -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.3.0/dist/select2-bootstrap4.min.css" rel="stylesheet" />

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
          /* แก้ Select2 ไม่ให้ใช้ฟอนต์ผิด หรือฟอนต์ fallback */
    .select2-container--bootstrap4 .select2-selection,
    .select2-container--bootstrap4 .select2-selection__rendered,
    .select2-container--bootstrap4 .select2-results__option {
      font-family: 'Sarabun', sans-serif !important;
      font-weight: 400 !important;  /* ปรับให้ไม่หนาเกินไป */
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
              <p>Dashboard</p>
            </a>
          </li>

          <li class="nav-header">Tables</li>
              <li class="nav-item">
                <a href="../tables/data_F.php" class="nav-link">
                  <i class="fas fa-laptop nav-icon"></i>
                  <p>ตารางทะเบียนครุภัณฑ์</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../tables/maintenance_F.php" class="nav-link">
                  <i class="fas fa-tools nav-icon"></i>
                  <p>ตรวจสอบและซ่อมบำรุง</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../tables/status_F.php" class="nav-link active">
                  <i class="fas fa-circle nav-icon"></i>
                  <p>สถานะการใช้งาน</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../tables/request_F.php" class="nav-link ">
                  <i class="fas fa-clipboard-list nav-icon"></i>
                  <p>คำร้องขอ</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../tables/employee_F.php" class="nav-link ">
                  <i class="far fa-solid fa-users nav-icon"></i>
                  <p>พนักงาน</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../tables/user_F.php" class="nav-link ">
                  <i class="far fa-solid fa-user nav-icon"></i>
                  <p>ผู้ใช้งาน</p>
                </a>
              </li>

          <li class="nav-header">รายงาน</li>

              <li class="nav-item">
                <a href="../../report/table/assetPrice_F.php" class="nav-link">
                  <i class="fas fa-dollar-sign nav-icon"></i>
                  <p>ราคารวมครุภัณฑ์</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../../report/table/REasset_F.php" class="nav-link">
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
            <a href="../tables/loginlogout_log_F.php" class="nav-link">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p>
                บันทึกการเข้า-ออกระบบ
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../tables/activityLOG_F.php" class="nav-link">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p>
                บันทึกกิจกรรม
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../tables/Transfer_History_F.php" class="nav-link">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p>
                ประวัติการโอนย้าย
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../tables/export_LOG_F.php" class="nav-link">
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

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>สถานะการใช้งาน</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">สถานะการใช้งาน</li>
            </ol>
          </div>
        </div>
      </div></section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <div class="d-flex align-items-center justify-content-between w-100 flex-wrap">
                <div class="d-flex align-items-center">
                  <h3 class="card-title mb-0 mr-2">ตารางทะเบียนครุภัณฑ์</h3>
                  <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addModal">
                    <i class="fas fa-plus"></i> เพิ่มข้อมูล
                  </button>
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
            </div>
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>หมายเลขครุภัณฑ์</th>
                      <th>ผู้รับผิดชอบ</th>
                      <th>แผนกที่ตั้ง</th>
                      <th>สถานะ</th>
                      <th>จัดการ</th>
                    </tr>
                  </thead>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- แก้ไข -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog">
      <div class="modal-dialog" role="document">
        <form id="editForm" class="modal-content">
          <div class="modal-header bg-primary">
            <h5 class="modal-title">แก้ไขข้อมูล</h5>
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="statusID" id="editStatusID">
            <div class="form-group">
              <label for="editAssetSelect">ครุภัณฑ์</label><br>
              <select name="assetID" id="editAssetSelect" class="form-control select2bs4" style="width: 100%;">
              </select>
            </div>
            <div class="form-group">
              <label for="editUserSelect">แผนกที่ตั้ง</label><br>
              <select name="id" id="editUserSelect" class="form-control select2bs4">
              </select>
            </div>
            <div class="form-group">
              <label for="editEmployeeSelect">ผู้รับผิดชอบ</label><br>
              <select name="employeeID" id="editEmployeeSelect" class="form-control select2bs4" style="width: 100%;">
              </select>
            </div>
            <div class="form-group">
              <label for="editStatusSelect">สถานะการใช้งาน</label><br>
              <select name="status" id="editStatusSelect" class="form-control select2bs4" style="width: 100%;">
                <option value="ใช้งาน">ใช้งาน</option>
                <option value="สำรอง">สำรอง</option>
                <option value="ชำรุด">ชำรุด</option>
                <option value="จำหน่าย">จำหน่าย</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">บันทึก</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">ยกเลิก</button>
          </div>
        </form>
      </div>
    </div>
    <!-- ลบ -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
      <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bg-danger">
          <div class="modal-header">
            <h4 class="modal-title">ยืนยันการลบ</h4>
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
          </div>
          <div class="modal-body">
            <p>คุณแน่ใจว่าต้องการลบครุภัณฑ์นี้หรือไม่?</p>
            <input type="hidden" id="deleteStatusID">
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-outline-light" data-dismiss="modal">ยกเลิก</button>
            <button type="button" class="btn btn-outline-light" id="confirmDeleteBtn">ลบ</button>
          </div>
        </div>
      </div>
    </div>
    <!-- เพิ่ม   -->
    <div class="modal fade" id="addModal" tabindex="-1">
      <div class="modal-dialog">
        <form id="addForm" class="modal-content">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title">เพิ่มข้อมูลสถานะการใช้งาน</h5>
            <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label for="assetSelect">ครุภัณฑ์</label><br>
              <select name="assetID" required id="assetSelect" class="form-control select2bs4" style="width: 100%;">
              </select>
            </div>
            <div class="form-group">
              <label for="departmentSelect">แผนกที่ตั้ง</label><br>
              <select name="id" required id="departmentSelect" class="form-control select2bs4" style="width: 100%;">
              </select>
            </div>
            <div class="form-group">
              <label for="employeeSelect">ผู้รับผิดชอบ</label><br>
              <select name="employeeID" required id="employeeSelect" class="form-control select2bs4" style="width: 100%;">
              </select>
            </div>
            <div class="form-group">
              <label for="addStatusSelect">สถานะการใช้งาน</label><br>
              <select name="status" required id="addStatusSelect" class="form-control select2bs4" style="width: 100%;">
                <option value="ใช้งาน">ใช้งาน</option>
                <option value="สำรอง">สำรอง</option>
                <option value="ชำรุด">ชำรุด</option>
                <option value="จำหน่าย">จำหน่าย</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">บันทึก</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">ยกเลิก</button>
          </div>
        </form>
      </div>
    </div>

  </div>
  <footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      ระบบครุภัณฑ์
    </div>
    โรงพยาบาลเทศบาลนครนครศรีธรรมราช
  </footer>
  <aside class="control-sidebar control-sidebar-dark">
  </aside>
</div>
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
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
<script src="../../dist/js/adminlte.min.js"></script>
<!-- เพิ่มwselect2  -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
  $(function () {
    const table = $("#example1").DataTable({
      processing: true,
      serverSide: true,
      responsive: true,
      autoWidth: false, 
      ajax: {
          url: "status.php",
          type: "GET",
          data: function (d) {
            d.username = $('#filterDepartment').val();
            d.status = $('#filterStatus').val();
          }
        },
      columns: [
        { data: "assetNUM" },
        { data: "employeename" },
        { data: "username" },
        { data: "status" },
        {
          data: "statusID",
          render: function (data) {
            return `
              <button class="btn btn-warning btn-sm edit-btn" data-id="${data}">แก้ไข</button>
              <button class="btn btn-danger btn-sm delete-btn" data-id="${data}">ลบ</button>
            `;
          },
          orderable: false,
          searchable: false
        }
      ]
    });

    // Initialize Select2 for add modal
    $('#assetSelect, #departmentSelect, #addStatusSelect, #employeeSelect').select2({
      theme: 'bootstrap4',
      dropdownParent: $('#addModal')
    });

    // Initialize Select2 for edit modal
    $('#editAssetSelect, #editUserSelect, #editStatusSelect, #editEmployeeSelect').select2({
      theme: 'bootstrap4',
      dropdownParent: $('#editModal')
    });

    // ฟังก์ชันโหลดพนักงานตามแผนกสำหรับ modal แก้ไข
    function loadEmployeesByDepartmentForEdit(departmentID, selectedEmployeeID) {
      $.getJSON('get/get_employee.php', { departmentID: departmentID }, function(response) {
        if (response.status === 'success') {
          let options = '<option value="">-- เลือกผู้รับผิดชอบ --</option>';
          $.each(response.data, function(i, emp) {
            options += `<option value="${emp.employeeID}">${emp.employeename || emp.fullname}</option>`;
          });
          $('#editEmployeeSelect').html(options);

          // ตั้งค่า selected employee ถ้ามี
          if (selectedEmployeeID) {
            $('#editEmployeeSelect').val(selectedEmployeeID).trigger('change');
          } else {
            $('#editEmployeeSelect').val('').trigger('change');
          }
        }
      });
    }

    // เมื่อเปลี่ยนแผนกใน modal แก้ไข ให้โหลดพนักงานตามแผนกนั้น
    $('#editUserSelect').on('change', function() {
      const departmentID = $(this).val();
      loadEmployeesByDepartmentForEdit(departmentID, null);
    });

    // เปิด modal แก้ไข กรอกข้อมูลให้ครบ (โหลด dropdown แผนก และพนักงานตามแผนก)
    $('#example1 tbody').on('click', '.edit-btn', function () {
      const row = table.row($(this).closest('tr')).data();

      $('#editStatusID').val(row.statusID);
      $('#editModal').modal('show');

      // ตั้งค่า dropdown ครุภัณฑ์
      $('#editAssetSelect').val(row.assetID).trigger('change');

      // โหลดแผนกใน dropdown แล้วตั้งค่าแผนก selected
      $.getJSON('get/get_department.php', function(response) {
        if (response.status === 'success') {
          let html = '<option value="">-- เลือกแผนก --</option>';
          $.each(response.data, function(i, dept) {
            html += `<option value="${dept.id}">${dept.username}</option>`;
          });
          $('#editUserSelect').html(html);

          // ตั้งค่าแผนก selected และ trigger change เพื่อโหลดพนักงานตามแผนกนั้น
          $('#editUserSelect').val(row.departmentID).trigger('change');

          // โหลดพนักงานตามแผนกพร้อมตั้งค่า selected
          loadEmployeesByDepartmentForEdit(row.departmentID, row.employeeID);
        }
      });

      // ตั้งค่าสถานะการใช้งาน
      $('#editStatusSelect').val(row.status).trigger('change');
    });

    // บันทึกการเพิ่ม
    $('#addForm').on('submit', function (e) {
      e.preventDefault();
      $.post('insert/insert_status.php', $(this).serialize(), function (response) {
        if (response.status === 'success') {
          $('#addModal').modal('hide');
          $('#addForm')[0].reset();
          table.ajax.reload(null, false);
          $('#assetSelect, #departmentSelect, #addStatusSelect, #employeeSelect').val('').trigger('change');
        } else {
          alert('เกิดข้อผิดพลาด: ' + response.message);
        }
      }, 'json');
    });

    // บันทึกการแก้ไข
    $('#editForm').on('submit', function (e) {
      e.preventDefault();
      $.post('update/update_status.php', $(this).serialize(), function (response) {
        if (response.status === 'success') {
          $('#editModal').modal('hide');
          table.ajax.reload(null, false);
        } else {
          alert('เกิดข้อผิดพลาด: ' + response.message);
        }
      }, 'json');
    });

    // Modal ลบ
    $('#example1 tbody').on('click', '.delete-btn', function () {
      const statusID = $(this).data('id');
      $('#deleteStatusID').val(statusID);
      $('#deleteModal').modal('show');
    });

    $('#confirmDeleteBtn').on('click', function () {
      const id = $('#deleteStatusID').val();
      $.post('delete/delete_status.php', { id }, function (response) {
        if (response.status === 'success') {
          $('#deleteModal').modal('hide');
          table.ajax.reload(null, false);
        } else {
          alert('เกิดข้อผิดพลาด: ' + response.message);
        }
      }, 'json');
    });

    // โหลด dropdown สำหรับ modal เพิ่ม (ครุภัณฑ์, แผนก, พนักงาน)
    $.getJSON('get/get_asset.php', function (response) {
      if (response.status === 'success') {
        let options = '<option value="">-- เลือกครุภัณฑ์ --</option>';
        $.each(response.data, function (i, item) {
          options += `<option value="${item.assetID}">${item.assetNAME}</option>`;
        });
        $('#assetSelect, #editAssetSelect').html(options);
      }
    });

    $.getJSON('get/get_department.php', function (response) {
      if (response.status === 'success') {
        let options = '<option value="">-- เลือกแผนก --</option>';
        $.each(response.data, function (i, dept) {
          options += `<option value="${dept.id}">${dept.username}</option>`;
        });
        $('#departmentSelect').html(options);
      }
    });

    // โหลดพนักงานทั้งหมดตอนโหลดหน้า (สำหรับ modal เพิ่ม)
    function loadEmployeesByDepartment(departmentID, selectID) {
      $.getJSON('get/get_employee.php', { departmentID: departmentID }, function (response) {
        if (response.status === 'success') {
          let options = '<option value="">-- เลือกผู้รับผิดชอบ --</option>';
          $.each(response.data, function (i, emp) {
            options += `<option value="${emp.employeeID}">${emp.employeename}</option>`;
          });
          $(`#${selectID}`).html(options).trigger('change');
        }
      });
    }
    loadEmployeesByDepartment('', 'employeeSelect');

    // เมื่อเปลี่ยนแผนกใน modal เพิ่ม
    $('#departmentSelect').on('change', function () {
      const departmentID = $(this).val();
      loadEmployeesByDepartment(departmentID, 'employeeSelect');
    });

    // ส่งออก Excel / PDF
    window.exportExcel = function () {
      const params = new URLSearchParams({
        filterDepartment: $('#filterDepartment').val(),
        filterStatus: $('#filterStatus').val()
      });
      window.location.href = "export/export_excel_status.php?" + params.toString();
    };

    window.exportPDF = function () {
      const params = new URLSearchParams({
        filterDepartment: $('#filterDepartment').val(),
        filterStatus: $('#filterStatus').val()
      });
      window.location.href = "export/export_pdf_status.php?" + params.toString();
    };

    $('#example1_length').append($('#filters').html());

    // เมื่อ filter เปลี่ยน ให้ reload ตาราง
    $('#filterDepartment, #filterStatus').on('change', function () {
      table.draw();
    });

    table.buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

    // Logout confirm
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

  });
</script>

<div id="filters" style="display:none;">

    <label style="margin-left:8px;">
      แผนกที่ตั้ง:
      <select id="filterDepartment" class="form-control form-control-sm">
        <option value="">-- แผนกที่ตั้ง --</option>
        <?php foreach($usernameRes as $us): ?>
          <option value="<?= htmlspecialchars($us) ?>"><?= htmlspecialchars($us) ?></option>
        <?php endforeach; ?>
      </select>
    </label>

    <label style="margin-left:8px;">
      สถานะการใช้งาน:
      <select id="filterStatus" class="form-control form-control-sm">
        <option value="">-- สถานะการใช้งาน --</option>
        <?php foreach($statusRes as $st): ?>
          <option value="<?= htmlspecialchars($st) ?>"><?= htmlspecialchars($st) ?></option>
        <?php endforeach; ?>
      </select>
    </label>

  </div>
</body>
</html>