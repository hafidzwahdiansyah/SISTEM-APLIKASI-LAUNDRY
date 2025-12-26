<?php
include "koneksi.php";
$id = $_GET['id'];
$query =mysqli_query($koneksi, "DELETE FROM daftar_harga WHERE id_barang=$id");
if ($query) {
    header('location:kiloan.php?del=success');
	?>
	<?php
}else{
    header('location:kiloan.php?del=error');
}
?>