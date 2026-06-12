<?php
require_once '../koneksi.php';
?>

<h2>Data Petani</h2>

<a href="tambah.php">Tambah Data</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
<th>No</th>
<th>Nama</th>
<th>Alamat</th>
<th>No HP</th>
<th>Aksi</th>
</tr>

<?php

$no = 1;

$data = mysqli_query($conn,"SELECT * FROM petani");

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++; ?></td>
<td><?= $d['nama_petani']; ?></td>
<td><?= $d['alamat']; ?></td>
<td><?= $d['no_hp']; ?></td>

<td>

<a href="edit.php?id=<?= $d['id_petani']; ?>">
Edit
</a>

|

<a href="hapus.php?id=<?= $d['id_petani']; ?>">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>