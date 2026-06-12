<?php

require_once '../koneksi.php';

if(isset($_POST['simpan'])){

mysqli_query($conn,

"INSERT INTO hasil_pertanian
VALUES(
'',
'$_POST[nama]',
'$_POST[harga]',
'$_POST[jumlah]',
NOW(),
'$_POST[petani]',
'$_POST[hasil]',
'$_POST[kategori]'
)"

);

header("Location: data.php");

}
?>

<h2>Tambah Hasil Pertanian</h2>

<form method="POST">

Nama Komoditas :
<br>
<input type="text" name="nama">

<br><br>

Harga :
<br>
<input type="number" name="harga">

<br><br>

Jumlah :
<br>
<input type="number" name="jumlah">

<br><br>

Hasil :
<br>
<input type="text" name="hasil">

<br><br>

Petani :
<br>

<select name="petani">

<?php

$p = mysqli_query($conn,
"SELECT * FROM petani");

while($d=mysqli_fetch_array($p)){

?>

<option value="<?= $d['id_petani']; ?>">

<?= $d['nama_petani']; ?>

</option>

<?php } ?>

</select>

<br><br>

Kategori :
<br>

<select name="kategori">

<?php

$k = mysqli_query($conn,
"SELECT * FROM kategori");

while($d=mysqli_fetch_array($k)){

?>

<option value="<?= $d['id_kategori']; ?>">

<?= $d['nama_kategori']; ?>

</option>

<?php } ?>

</select>

<br><br>

<button name="simpan">
Simpan
</button>

</form>