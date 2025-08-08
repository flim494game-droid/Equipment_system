  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="./index.php" class="brand-link">
      <img src="dist/img/NMH.png" alt="NHM Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">ระบบครุภัณฑ์</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="dist/img/usericon.jpg" class="img-circle elevation-2" alt="User Image">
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
            <a href="./index.php" class="nav-link active">
            <i class="fas fa-home nav-icon"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>
           <li class="nav-header">Tables</li>
              <li class="nav-item">
                <a href="pages/tables/data_F.php" class="nav-link">
                  <i class="fas fa-laptop nav-icon"></i>
                  <p>ตารางทะเบียนครุภัณฑ์</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/tables/maintenance_F.php" class="nav-link">
                  <i class="fas fa-tools nav-icon"></i>
                  <p>ตรวจสอบและซ่อมบำรุง</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/tables/status_F.php" class="nav-link">
                  <i class="fas fa-circle nav-icon"></i>
                  <p>สถานะการใช้งาน</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/tables/request_F.php" class="nav-link ">
                  <i class="fas fa-clipboard-list nav-icon"></i>
                  <p>คำร้องขอ</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/tables/employee_F.php" class="nav-link ">
                  <i class="far fa-solid fa-users nav-icon"></i>
                  <p>พนักงาน</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/tables/user_F.php" class="nav-link">
                  <i class="far fa-solid fa-user nav-icon"></i>
                  <p>ผู้ใช้งาน</p>
                </a>
              </li>

          <li class="nav-header">รายงาน</li>
              <li class="nav-item">
                <a href="report/table/assetPrice_F.php" class="nav-link">
                   <i class="fas fa-dollar-sign nav-icon"></i>
                  <p>ราคารวมครุภัณฑ์</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="report/table/REasset_F.php" class="nav-link">
                  <i class="fas fa-file-alt nav-icon"></i>
                  <p>รายงานครุภัณฑ์</p>
                </a>
              </li>
          <li class="nav-item">
            <a href="report/table/REstatus_F.php" class="nav-link">
              <i class="fas fa-info-circle nav-icon"></i>
                <p>สถานะการใช้งาน</p>
              </a>
            </li>
          <li class="nav-header">การบันทึก</li>  
          <li class="nav-item">
            <a href="pages/tables/loginlogout_log_F.php" class="nav-link">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p>
                บันทึกการเข้า-ออกระบบ
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="pages/tables/activityLOG_F.php" class="nav-link">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p>
                บันทึกกิจกรรม
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="pages/tables/Transfer_History_F.php" class="nav-link">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p>
                ประวัติการโอนย้าย
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="pages/tables/export_LOG_F.php" class="nav-link">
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