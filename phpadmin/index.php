<?php
session_start();

if (isset($_GET['menu'])) {

    $menu = $_GET['menu'];
} else {
    $menu = 'Dashboard';
}

if (empty($_SESSION)) {
    include_once './login.php';
    include_once './include/login.php';
} else {
include_once './include/conn.php';	
$rs = $conn->query( "SELECT * FROM tblusers ")  ;
 $users    = $rs->num_rows;
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
    <?php
        include_once 'include/head.php';
     ?>
        <link rel="shortcut icon" href="./dist/img/logob.png">
        <link rel="icon" href="./dist/img/logob.png" type="image/x-icon">
    </head>

 <body class="hold-transition sidebar-mini layout-fixed">
 <div class="wrapper">

  <?php 
        include_once 'include/navbar.php';
        include_once 'include/sidebar.php';
   ?>


            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
                <!-- Content Header (Page header) -->
            <div class="content-header">
            <div class="container-fluid">
               <div class="row mb-2">
               <div class="col-sm-6">
               <h1 class="m-0"><span style="color:#ff0000;text-align:center;">Console</span></h1>
                </div>
               <!-- /.col -->
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="#"><span style="color:#ff0000;text-align:center;">PANEL</span></a></li>
                                    <li class="breadcrumb-item active"><?= $menu ?></li>
                                </ol>
                            </div>
                            <!-- /.col -->
                        </div>
                        <!-- /.row -->
                    </div>
                    <!-- /.container-fluid -->
                </div>
                <!-- /.content-header -->

                <!-- Main content -->
                <section class="content">
                    <div class="card">
                        <div class="card-header">Admin Control Panel</div>

                        <div class="card-body">
                            <div class="container-fluid p-2">

                                <!-- Small boxes (Stat box) -->
                                <div class="row">
                                    <div class="col-lg-3 col-6">
                                        <!-- small box -->

                                        <!--card-->

<div class="small-box bg-info">
 <div class="inner">
   <h3><?php echo $users;?></h3>
    <p>Users</p>
 </div>
 <div class="icon">
 <i class="ion ion-bag"></i>
 </div>
  <a href="users.php" class="small-box-footer"> 
   <i class="fas fa-arrow-circle-right"></i>
  </a>
 </div>
 
 </div>
                                    <!-- ./col -->
                                    <div class="col-lg-3 col-6">
                                        <!-- small box -->
                                        <div class="small-box bg-success">
                                            <div class="inner">
                                                <h3>53<sup style="font-size: 20px">%</sup></h3>

                                                <p>Average Sale Rate</p>
                                            </div>
                                            <div class="icon">
                                                <i class="ion ion-stats-bars"></i>
                                            </div>
                                            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="col-lg-3 col-6">
                                        <!-- small box -->
                                        <div class="small-box bg-warning">
                                            <div class="inner">
                                                <h3>126</h3>

                                                <p>Employee Logins</p>
                                            </div>
                                            <div class="icon">
                                                <i class="ion ion-person-add"></i>
                                            </div>
                                            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                    <div class="col-lg-3 col-6">
                                        <!-- small box -->
                                        <div class="small-box bg-danger">
                                            <div class="inner">
                                                <h3>13</h3>

                                                <p>Overall Branches</p>
                                            </div>
                                            <div class="icon">
                                                <i class="ion ion-pie-graph"></i>
                                            </div>
                                            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                                        </div>
                                    </div>
                                    <!-- ./col -->
                                </div>
                                <!-- /.row -->
                            </div>
                            <!-- /.card -->
             
                <!-- right col -->
            </div>
            <!-- /.row (main row) -->
        </div>
        <!-- /.container-fluid -->
        </section>
        <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->
        
 <?php include_once './include/footer.php'; ?>
        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
        </div>
        <!-- ./wrapper -->

        <!-- jQuery -->
       <?php include_once './include/scripts.php'; ?>
    </body>

    </html>

<?php
}
?>