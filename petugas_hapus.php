						<?php
include "koneksi.php";

$id = $_GET['id'];

$query =mysqli_query($koneksi, "DELETE FROM petugas WHERE id_petugas=$id");
if ($query) {
    header('location:petugas.php?del=success');
	?>
	<?php
}else{
    header('location:petugas.php?del=error');
}
?>