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
    <script src="assets/vendors/sweetalert2/sweetalert2.all.min.js"></script>
</head>

<body>
    <div id="app">
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <div class="d-flex justify-content-between">
                        <div class="logo">
                        <a href="pelanggan_tambah.php"><img style="height: 50px; " width="250" src="newlogo.png" alt="Logo" ></a>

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

                        <li class="sidebar-item active ">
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
                <div class="page-title">
                    <div class="row">
                        <div class="col-12 col-md-6 order-md-1 order-last">
                            <h3>Tambah Data</h3>
                            <p class="text-subtitle text-muted">For user to check they list</p>
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Data Pelanggan</li>
                                    <li class="breadcrumb-item active" aria-current="page">Tambah Data Pelanggan</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <?php
if (isset($_POST['nama_pelanggan'])) {
	
	$id_pelanggan = $_POST['id_pelanggan'];
	$username= $_POST['username'];
	$nama_pelanggan = $_POST['nama_pelanggan'];
	$alamat = $_POST['alamat'];
	$no_telepon = $_POST['no_telepon'];
	$password = md5($_POST['password']);

    if($id_pelanggan == "" || $username == "" || $nama_pelanggan == "" || $alamat == "" || $no_telepon == "" || $password=""){

        ?>

    <script type="text/javascript">
        Swal.fire({
            title: 'Error!',
            text: 'Semua data harus di isi.',
            icon: 'error',
            confirmButtonText: 'Oke'
        });
    </script>
        <?php
	
    }else{
	$query = mysqli_query($koneksi, "INSERT INTO pelanggan(id_pelanggan,username,nama_pelanggan,alamat,no_telepon,password) VALUES('$id_pelanggan','$username','$nama_pelanggan','$alamat','$no_telepon','$password')");

	if ($query) {
        ?>
        <script type="text/javascript">
            Swal.fire({
                title: 'Sukses!',
                text: 'Tambah data berhasil.',
                icon: 'success',
                confirmButtonText: 'Oke'
            });
        </script>
            <?php
        }else{
            ?>
            <script type="text/javascript">
                Swal.fire({
                    title: 'Error!',
                    text: 'Tambah data gagal.',
                    icon: 'error',
                    confirmButtonText: 'Oke'
                });
            </script>
            <?php
        }
    }
    }
    
    ?>

<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<a href="pelanggan.php" class="btn btn-primary">Kembali</a>
				<hr>

				<form method="post">
					<table class="table">
						<tr>
							<td width="200">Id Pelanggan</td>
							<td width="1">:</td>
							<td><input class="form-control" type="number" name="id_pelanggan"></td>
						</tr>
						<tr>
							<td width="200">Username</td>
							<td width="1">:</td>
							<td><input class="form-control" type="text" name="username"></td>
						</tr>
						<tr>
							<td width="200">Nama Pelanggan</td>
							<td width="1">:</td>
							<td><input class="form-control" type="text" name="nama_pelanggan"></td>
						</tr>
						<tr>
							<td width="200">Alamat</td>
							<td width="1">:</td>
							<td><input class="form-control" type="text" name="alamat"></td>
						</tr>
						<tr>
							<td width="200">No Telepon</td>
							<td width="1">:</td>
							<td><input class="form-control" type="text" name="no_telepon"></td>
						</tr><tr>
							<td width="200">Password</td>
							<td width="1">:</td>
							<td><input class="form-control" type="password" name="password"></td>
						</tr>
						<tr>
							<td></td>
							<td></td>
							<td><button class="btn btn-success" type="submit">Simpan</button></td>
						</tr>
					</table>
					
				</form>
			</div>
		</div>	
	</div>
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
