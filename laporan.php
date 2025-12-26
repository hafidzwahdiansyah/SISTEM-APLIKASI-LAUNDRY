<?php
session_start();
	include "koneksi.php";
	if (isset($_SESSION['user']['level'])) {
	$where ="";
	}else{
	$where = " WHERE pembayaran.id_pelanggan=" . $_SESSION['user']['id_pelanggan'];
	}
	?>

<?php
		
	$query = mysqli_query($koneksi, "SELECT*FROM pembayaran left join petugas on petugas.id_petugas = pembayaran.id_petugas left join pelanggan on pelanggan.id_pelanggan = pembayaran.id_pelanggan $where");
    $data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html>
<head>
	<title>Laporan - Pembayaran Laundry</title>
	<link rel="stylesheet" type="text/css" href="laporan.css">
	    <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

<div class="wrapper">
	<div class="invoice_wrapper">
		<div class="header">
			<div class="logo_invoice_wrap">
				<div class="logo_sec">
					<img style="width: 200px" src="logoaldiha_gradient.png" alt="code logo">
					<div class="title_wrap">
					
					</div>
				</div>
				<div class="invoice_sec">
					<p class="invoice bold">LAPORAN</p>
										<p class="date">
						<span class="bold">Tanggal Cetak</span>
						<span><?php echo date('d-m-y H:i:s'); ?></span>
					</p>
				</div>
			</div>
			<div class="bill_total_wrap">
				<div class="bill_sec">
					<p>Nama Petugas</p> 
	          		<p class="bold name"><?php echo $data['nama_petugas'];?></p>
			      
				</div>
				
			</div>
		</div>
		<div class="body">
			<div class="main_table">
				<div class="table_header" style="background-color: #435ebe; color:white;">
					<div class="row">
						<div class="col col_no">No.</div>
						<div class="col col_des">Nama Pelanggan</div>
						<div class="col col_price">Tanggal Bayar</div>
						<div class="col col_price">Barang Cucian</div>
						<div class="col col_qty">Diskon</div>
						<div class="col col_total">Total Bayar</div>
					</div>
				</div>
				<div class="table_body">
               <div class="row">
               <div class="col col_no">
							<p>01</p>
						</div>
						<div class="col col_des">
							<p><?php echo $data['nama_pelanggan'];?></p>
						</div>	
						<div class="col col_price">
							<p><?php echo $data['tgl_bayar'];?></p>
						</div>
						<div class="col col_price">
							<p><?php echo $data['jenis_barang'];?></p>
						</div>
						<div class="col col_qty">
							<p><?php echo $data['diskon'];?></p>
						</div>
						<div class="col col_total">
							<p>Rp. <?php echo number_format($data['jumlah_bayar']);?></p>
						</div>
               </div>
				</div>
               <div class="row">
               <div class="col col_no">
							<p>01</p>
						</div>
						<div class="col col_des">
							<p><?php echo $data['nama_pelanggan'];?></p>
						</div>	
						<div class="col col_price">
							<p><?php echo $data['tgl_bayar'];?></p>
						</div>
						<div class="col col_price">
							<p><?php echo $data['jenis_barang'];?></p>
						</div>
						<div class="col col_qty">
							<p><?php echo $data['diskon'];?></p>
						</div>
						<div class="col col_total">
							<p>Rp. <?php echo number_format($data['jumlah_bayar']);?></p>
						</div>
               </div>
				</div>
			</div>
			
		</div>
		<div class="footer">
			<p class="bold" style="text-decoration: none;">Note :</p>
			<p style="text-decoration: none; font-size:17px; color: black;">Laporan Ini Di cetak setiap Bulan</p>
			
		</div>
		<div class = "invoice-btns">
                            <button type = "button" class = "invoice-btn" onclick="printInvoice()">
                                <span>
                                    <i class="fa-solid fa-print"></i>
                                </span>
                                <span>Print</span>
                            </button>
                          
                        </div>
	</div>
</div>
 
<script src="laporan.js"></script>

</body>
</html>