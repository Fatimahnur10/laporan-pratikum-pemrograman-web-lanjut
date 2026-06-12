<?php
require_once '../koneksi.php';
?>

<h2>Data Transaksi</h2>

<a href="tambah.php">
Tambah Transaksi
</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
<th>No</th>
<th>Komoditas</th>
<th>Pembeli</th>
<th>Jumlah Beli</th>
<th>Tanggal</th>
</tr>

<?php

$no = 1;

$data = mysqli_query($conn,

"SELECT transaksi_penjualan.*,
hasil_pertanian.nama_komoditas

FROM transaksi_penjualan

JOIN hasil_pertanian
ON transaksi_penjualan.id_hasil = hasil_pertanian.id_hasil"

);

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['nama_komoditas']; ?></td>

<td><?= $d['pembeli']; ?></td>

<td><?= $d['jumlah_beli']; ?></td>

<td><?= $d['tanggal_beli']; ?></td>

</tr>

<?php } ?>

</table>