<?php
include "koneksi.php";
$id = $_GET['id'];
$query =mysqli_query($koneksi, "DELETE FROM pembayaran WHERE id_pembayaran=$id");
if ($query) {
    header('location:history.php?del=success');
	?>
	<?php
}else{
    header('location:history.php?del=error');
}
?>