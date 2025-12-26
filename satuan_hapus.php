<?php
include "koneksi.php";
$id = $_GET['id'];
$query =mysqli_query($koneksi, "DELETE FROM daftar_satuan WHERE id_barang=$id");
if ($query) {
    header('location:satuan.php?del=success');
	?>
	<?php
}else{
    header('location:satuan.php?del=error');
}
?>