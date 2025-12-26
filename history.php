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
                        <a href="history.php"><img style="height: 50px; " width="250" src="newlogo.png" alt="Logo" ></a>

                        </div>
                        <div class="toggler">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Menu</li>

                        <li class="sidebar-item">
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

                        <li class="sidebar-item active">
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
                            <h3>History</h3>
                            <p class="text-subtitle text-muted">For user to check they list</p>
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">History</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <section class="section">
                    <div class="card">
                        
                       
                        <div class="card-body">
                        <?php
				if (isset($_SESSION['user']['level'])) {
					?>
				<a href="pembayaran.php" class="btn btn-primary">+ Tambah data</a>
				<a href="laporan_laundry.php" target="_blank" class="btn btn-success">Generate Laporan</a>
				<?php
			}
			?>

<br><br>
                            <table class="table table-striped" id="table1">
                                <thead style="background-color: #435ebe; color:white;">
                                <tr>
                        <th>No</th>
                        <th>Petugas</th>
                        <th>Id Pel.</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal Bayar</th>
                        <th>Barang Cucian</th>
                        <th>Jumlah / Berat</th>
                        <th>Diskon</th>
                        <th>Total Bayar</th>
                    <?php
                if (isset($_SESSION['user']['level'])) {
                    $where ="";
                    ?>
                    <th>Aksi</th>
                    <?php
                }else{
                    $where = " WHERE pembayaran.id_pelanggan=" . $_SESSION['user']['id_pelanggan'];
                }
                ?>
                    </tr>
                    </thead>

                    <tbody>
                    <?php
                        $i =1;
                        $query = mysqli_query($koneksi, "SELECT*FROM pembayaran left join petugas on petugas.id_petugas = pembayaran.id_petugas left join pelanggan on pelanggan.id_pelanggan = pembayaran.id_pelanggan $where");
                        while ($data = mysqli_fetch_array($query)) {
                            ?>
                            <tr>
                                
                                <td><?php echo $i;?></td>
                                <td><?php echo $data['nama_petugas'];?></td>
                                <td><?php echo $data['id_pelanggan'];?></td>
                                <td><?php echo $data['nama_pelanggan'];?></td>
                                <td><?php echo $data['tgl_bayar'];?></td>
                                <td><?php echo $data['jenis_barang'];?></td>
                                <td><?php echo $data['total_berat'];?></td>
                                <td>Rp. <?php echo number_format($data['diskon']);?></td>
                                <td>Rp. <?php echo number_format($data['jumlah_bayar']);?></td>

                    <?php
                if (isset($_SESSION['user']['level'])) {
                    ?>
                                <td>
                                <a href="pembayaran_struk.php?id=<?php echo $data['id_pembayaran'];?>" target="_blank" class="btn btn-info">Cetak</a>
                                <a href="pembayaran_hapus.php?id=<?php echo $data['id_pembayaran'];?>" class="btn btn-danger">Hapus</a>
                                </td>
                                <?php
                            }
                            ?>
                            </tr>
                            <?php
                            $i++;
                        }
                        ?>
                                </tbody>
                            </table>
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
    <?php
        $del = isset($_GET['del']) ? $_GET['del'] : '';
        if($del == 'success'){
            ?>
        <script type="text/javascript">
        Swal.fire({
            title: 'Sukses!',
            text: 'Hapus data berhasil.',
            icon: 'success',
            confirmButtonText: '<a href="history.php" style="color:white; !important;">Oke</a>'
        });
    </script>
            <?php
        }else if($del == 'error'){
            ?>
        <script type="text/javascript">
            Swal.fire({
                title: 'Error!',
                text: 'Hapus Data data gagal.',
                icon: 'error',
                confirmButtonText: 'Oke'
            });
        </script>
            <?php
        }
    ?>
    <script src="assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <script src="assets/vendors/simple-datatables/simple-datatables.js"></script>

    <script src="assets/vendors/apexcharts/apexcharts.js"></script>
    <script src="assets/js/pages/dashboard.js"></script>

    <script src="assets/js/main.js"></script>
</body>

</html>