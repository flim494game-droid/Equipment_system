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
        <div class="row">
          <div class="col-lg-6 col-6">
            <!-- small box -->
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?php
                  try {
                    $sql = "SELECT COUNT(assetID) AS total FROM asset_register;";
                    $result = $conn->query($sql);
                    $row = $result->fetch(PDO::FETCH_ASSOC);
                    echo $row['total'];
                  }catch(PDOException $e) {
                    echo "Select failed: " . $e->getMessage();
                  }
                ?></h3>

                <p>จำนวนครุภัณฑ์คอมพิวเตอร์</p>
              </div>
              <div class="icon">
                <i class="fa-solid fa-computer"></i>
              </div>
              <a href="pages/tables/data_F.php" class="small-box-footer">ดูเพิ่มเติม<i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-6 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
              <div class="inner">
                <h3><?php
                  try {
                    $sql = "SELECT COUNT(request_id) AS total FROM request WHERE status = 'notDone';";
                    $result = $conn->query($sql);
                    $row = $result->fetch(PDO::FETCH_ASSOC);
                    echo $row['total'];
                  }catch(PDOException $e) {
                    echo "Select failed: " . $e->getMessage();
                  }
                ?></h3>

                <p>คำร้องขอ</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
              <a href="pages/tables/request_F.php" class="small-box-footer">ดูเพิ่มเติม<i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!--./col  -->
        </div>
        <!-- /.row -->
      </div>
        <div class="col-md-12">
            <!-- LINE CHART -->
            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title">จำนวนคำร้องแต่ละเดือน</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="chart">
                  <canvas id="lineChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                </div>
              </div>
              <!-- /.card-body -->
            </div>
      
    </section>
  </div>