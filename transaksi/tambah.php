<?php

require_once '../koneksi.php';

if(isset($_POST['simpan'])){

mysqli_query($conn,

"INSERT INTO transaksi_penjualan
VALUES(
'',
'$_POST[hasil]',
'$_POST[pembeli]',
'$_POST[jumlah]',
NOW()
)"

);

header("Location: data.php");

}
?>

<h2>Tambah Transaksi</h2>

<form method="POST">

Hasil Pertanian :
<br>

<select name="hasil">

<?php

$data = mysqli_query($conn,
"SELECT * FROM hasil_pertanian");

while($d=mysqli_fetch_array($data)){

?>

<option value="<?= $d['id_hasil']; ?>">

<?= $d['nama_komoditas']; ?>

</option>

<?php } ?>

</select>

<br><br>

Nama Pembeli :
<br>

<input type="text" name="pembeli">

<br><br>

Jumlah Beli :
<br>

<input type="number" name="jumlah">

<br><br>

<button name="simpan">
Simpan
</button>

</form>