<?php

require_once '../koneksi.php';

if(isset($_POST['simpan'])){

mysqli_query($conn,

"INSERT INTO petani
VALUES(
'',
'$_POST[nama]',
'$_POST[alamat]',
'$_POST[hp]'
)"

);

header("Location: data.php");

}
?>

<h2>Tambah Petani</h2>

<form method="POST">

Nama :
<br>
<input type="text" name="nama">

<br><br>

Alamat :
<br>
<input type="text" name="alamat">

<br><br>

No HP :
<br>
<input type="text" name="hp">

<br><br>

<button name="simpan">
Simpan
</button>

</form>