<?php
require_once '../koneksi.php';
?>

<h2>Data Kategori</h2>

<a href="tambah.php">Tambah Data</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
<th>No</th>
<th>Nama Kategori</th>
<th>Aksi</th>
</tr>

<?php

$no = 1;

$data = mysqli_query($conn,"SELECT * FROM kategori");

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['nama_kategori']; ?></td>

<td>

<a href="edit.php?id=<?= $d['id_kategori']; ?>">
Edit
</a>

|

<a href="hapus.php?id=<?= $d['id_kategori']; ?>">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>