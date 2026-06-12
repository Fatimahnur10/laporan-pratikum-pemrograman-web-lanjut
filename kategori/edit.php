<?php

require_once '../koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,

"SELECT * FROM kategori
WHERE id_kategori='$id'"

);

$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

mysqli_query($conn,

"UPDATE kategori SET

nama_kategori='$_POST[nama]'

WHERE id_kategori='$id'"

);

header("Location: data.php");

}
?>

<h2>Edit Kategori</h2>

<form method="POST">

<input type="text"
name="nama"
value="<?= $d['nama_kategori']; ?>">

<br><br>

<button name="update">
Update
</button>

</form>