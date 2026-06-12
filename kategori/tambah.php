<?php require_once '../koneksi.php'; ?>

<form method="POST">
<input type="text" name="nama"><br>
<button name="simpan">Simpan</button>
</form>

<?php
if(isset($_POST['simpan'])){
mysqli_query($conn,"INSERT INTO kategori (nama_kategori)
VALUES('$_POST[nama]')");
header("Location: data.php");
}
?>