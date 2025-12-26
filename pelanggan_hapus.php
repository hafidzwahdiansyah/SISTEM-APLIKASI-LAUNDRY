<?php
include "koneksi.php";
$id = $_GET['id'];
$query =mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id_pelanggan=$id");
if ($query) {
    header('location:pelanggan.php?del=success');
	?>
	<?php
}else{
    header('location:pelanggan.php?del=error');
}
?>