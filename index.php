<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['user'])) {
	header('location:login.php');

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Pembayaran Laundry</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/bootstrap.css">

    <link rel="stylesheet" href="assets/vendors/iconly/bold.css">
    <link rel="stylesheet" href="assets/vendors/sweetalert2/sweetalert2.min.css">
    <link rel="stylesheet" href="assets/vendors/simple-datatables/style.css">

    <link rel="stylesheet" href="assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" href="assets/vendors/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/app.css">
    <link rel="shortcut icon" href="assets/images/favicon.svg" type="image/x-icon">
</head>

<body>
    <div id="app">
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <div class="d-flex justify-content-between">
                        <div class="logo">
                            <a href="index.php"><img style="height: 50px; " width="250" src="newlogo.png" alt="Logo" ></a>
                        </div>
                        <div class="toggler">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Menu</li>

                        <li class="sidebar-item active">
                            <a href="index.php" class='sidebar-link'>
                                <i class="bi bi-grid-fill"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                       

                        <li class="sidebar-title">Pages</li>
                        <?php
				if (isset($_SESSION['user']['level'])) {
				if ($_SESSION['user']['level'] == 'manager'){
			?>

                        <li class="sidebar-item  ">
                            <a href="petugas.php" class='sidebar-link'>
                                <i class="bi bi-collection-fill"></i>
                                <span>Data Petugas</span>
                            </a>
                        </li>
                        <?php
				}
				?>	

                        <li class="sidebar-item  ">
                            <a href="pelanggan.php" class='sidebar-link'>
                                <i class="bi bi-collection-fill"></i>
                                <span>Data Pelanggan    </span>
                            </a>
                        </li>

                        <li class="sidebar-item  ">
                            <a href="pembayaran.php" class='sidebar-link'>
                                <i class="bi bi-pen-fill"></i>
                                <span>Transaksi Pembayaran</span>
                            </a>
                        </li>
                        <?php
				}
				?>	

                        <li class="sidebar-item has-sub ">
                            <a href="#" class='sidebar-link'>
                                <i class="bi bi-basket-fill"></i>
                                <span>Daftar Harga</span>
                            </a>
                            <ul class="submenu ">
                            <li class="submenu-item ">
                                    <a href="kiloan.php">Kiloan</a>
                                </li>
                                <li class="submenu-item ">
                                    <a href="satuan.php">Satuan</a>
                                </li>
                            </ul>
                        </li>

                        <li class="sidebar-item ">
                            <a href="history.php " class='sidebar-link'>
                                <i class="bi bi-person-badge-fill"></i>
                                <span>History Pembayaran</span>
                            </a>
                           
                        </li>

                        

                        <li class="sidebar-title"></li>

                        <li class="sidebar-item  ">
                            <a href="logout.php" class='sidebar-link'>
                            <i class="bi bi-door-open-fill"></i>

                                <span>Logout</span>
                            </a>
                        </li>

                     

                    </ul>
                </div>
                <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
            </div>
        </div>
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>

            <main class="content">
				<div class="container-fluid p-0">

				            <div class="page-heading">
                <h3>Dashboard</h3>
            </div>
            
            <div class="card-header">
                <h6 class="card-title mb-0">Selamat datang di Aplikasi Aldiha Laundry</h6>
            </div><br>
            
            <div class="page-content">
                <section class="row">

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                    <?php
              if (isset($_SESSION['user']['level'])){
				
              ?>                           
              <a href="profile.php" class="btn btn-info"> <i class="fa fa-user"></i>View Profile</a>

                <?php
                }else{
                ?>
                 <a href="profile_pelanggan.php" class="btn btn-info"> <i class="fa fa-user"></i>View Profile</a>


          <?php
                }
              ?>
                                    </div>
                                    <div class="card-body">
                                    <table class="table table-responsive">
                    <?php
                    if (isset($_SESSION['user']['level'])) {
                    ?>
                
                    <tr>
                        <td width="200">Nama User</td>
                        <td width="1">:</td>
                        <td><?php echo $_SESSION['user']['nama_petugas']; ?></td>
                    </tr>
                        <tr>
                        <td width="200">Level</td>
                        <td width="1">:</td>
                        <td><?php echo $_SESSION['user']['level']; ?></td>
                    </tr>
                    
                    <?php
                }else{
                    ?>
                    <tr>
                        <td width="200">Nama User</td>
                        <td width="1">:</td>
                        <td><?php echo $_SESSION['user']['nama_pelanggan']; ?></td>
                    </tr>
                        <tr>
                        <td width="200">Level</td>
                        <td width="1">:</td>
                        <td>Pelanggan</td>
                    </tr>
                    <?php
                }
                ?>
                    <tr>
                        <td width="200">Tanggal Login</td>
                        <td width="1">:</td>
                        <td><?php echo date('d-m-y H:i:s'); ?></td>
                    </tr>
                </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                       
                    
                   
                </section>
            </div>


				</div>
			</main>

            <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start">
                        <p>Copyright &copy; Aldiha Laundry. 2023</p>
                    </div>
                   
                </div>
            </footer>
        </div>
    </div>
    <script src="assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <script src="assets/vendors/sweetalert2/sweetalert2.all.min.js"></script>
    <script src="assets/vendors/simple-datatables/simple-datatables.js"></script>

    <script src="assets/vendors/apexcharts/apexcharts.js"></script>
    <script src="assets/js/pages/dashboard.js"></script>

    <script src="assets/js/main.js"></script>
</body>

</html>