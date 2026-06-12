<?php
require_once '../koneksi.php';
?>

<h2>Data Hasil Pertanian</h2>

<a href="tambah.php">
Tambah Data
</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
<th>No</th>
<th>Komoditas</th>
<th>Harga</th>
<th>Jumlah</th>
<th>Petani</th>
<th>Kategori</th>
<th>Aksi</th>
</tr>

<?php

$no = 1;

$data = mysqli_query($conn,

"SELECT hasil_pertanian.*,
petani.nama_petani,
kategori.nama_kategori

FROM hasil_pertanian

JOIN petani
ON hasil_pertanian.id_petani = petani.id_petani

JOIN kategori
ON hasil_pertanian.id_kategori = kategori.id_kategori"

);

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['nama_komoditas']; ?></td>

<td><?= $d['harga']; ?></td>

<td><?= $d['jumlah']; ?></td>

<td><?= $d['nama_petani']; ?></td>

<td><?= $d['nama_kategori']; ?></td>

<td>

<a href="edit.php?id=<?= $d['id_hasil']; ?>">
Edit
</a>

|

<a href="hapus.php?id=<?= $d['id_hasil']; ?>">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>