<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['user'])) {
    ;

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
                        <a href="dafar.php"><img style="height: 50px; " width="250" src="newlogo.png" alt="Logo" ></a>

                        </div>
                        <div class="toggler">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Menu</li>

                        <li class="sidebar-item ">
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