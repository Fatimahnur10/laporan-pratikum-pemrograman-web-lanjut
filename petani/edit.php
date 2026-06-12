<?php

require_once '../koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,

"SELECT * FROM petani
WHERE id_petani='$id'"

);

$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

mysqli_query($conn,

"UPDATE petani SET

nama_petani='$_POST[nama]',
alamat='$_POST[alamat]',
no_hp='$_POST[hp]'

WHERE id_petani='$id'"

);

header("Location: data.php");

}
?>

<h2>Edit Petani</h2>

<form method="POST">

Nama :
<br>

<input type="text"
name="nama"
value="<?= $d['nama_petani']; ?>">

<br><br>

Alamat :
<br>

<input type="text"
name="alamat"
value="<?= $d['alamat']; ?>">

<br><br>

No HP :
<br>

<input type="text"
name="hp"
value="<?= $d['no_hp']; ?>">

<br><br>

<button name="update">
Update
</button>

</form>