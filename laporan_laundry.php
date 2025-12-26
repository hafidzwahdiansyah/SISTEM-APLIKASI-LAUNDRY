<?php
session_start();
	include "koneksi.php";
	if (isset($_SESSION['user']['level'])) {
	$where ="";
	}else{
	$where = " WHERE pembayaran.id_pelanggan=" . $_SESSION['user']['id_pelanggan'];
	}
	?>

<table border="1" width="100%" cellpadding="5" cellspacing="0">
	<tr>
		<th colspan="9">
			<h2 style="margin: 0; background: #36b9cc; color: white;">Laporan Pembayaran Laundry</h2>
		</th>
	</tr>
	<tr>
		<th>No</th>
		<th>Petugas</th>
		<th>Id Pelanggan</th>
		<th>Nama Pelanggan</th>
		<th>Tanggal Bayar</th>
		<th>Jenis Barang Cucian</th>
		<th>Total Berat</th>
		<th>Diskon</th>
		<th>Jumlah Bayar</th>
	</tr>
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
				<td><?php echo number_format($data['diskon']);?></td>
				<td><?php echo number_format($data['jumlah_bayar']);?></td>
			
		</tr>
			<?php
			$i++;
		}
			?>

	<script type="text/javascript">
		window.print()
	</script>