<?php

require_once '../koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,

"SELECT * FROM hasil_pertanian
WHERE id_hasil='$id'"

);

$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

mysqli_query($conn,

"UPDATE hasil_pertanian SET

nama_komoditas='$_POST[nama]',
harga='$_POST[harga]',
jumlah='$_POST[jumlah]',
hasil='$_POST[hasil]',
id_petani='$_POST[petani]',
id_kategori='$_POST[kategori]'

WHERE id_hasil='$id'"

);

header("Location: data.php");

}
?>

<h2>Edit Hasil Pertanian</h2>

<form method="POST">

Nama Komoditas :
<br>

<input type="text"
name="nama"
value="<?= $d['nama_komoditas']; ?>">

<br><br>

Harga :
<br>

<input type="number"
name="harga"
value="<?= $d['harga']; ?>">

<br><br>

Jumlah :
<br>

<input type="number"
name="jumlah"
value="<?= $d['jumlah']; ?>">

<br><br>

Hasil :
<br>

<input type="text"
name="hasil"
value="<?= $d['hasil']; ?>">

<br><br>

Petani :
<br>

<select name="petani">

<?php

$p = mysqli_query($conn,
"SELECT * FROM petani");

while($pet=mysqli_fetch_array($p)){

?>

<option value="<?= $pet['id_petani']; ?>"

<?php
if($pet['id_petani']==$d['id_petani']){
echo "selected";
}
?>

>

<?= $pet['nama_petani']; ?>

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

while($kat=mysqli_fetch_array($k)){

?>

<option value="<?= $kat['id_kategori']; ?>"

<?php
if($kat['id_kategori']==$d['id_kategori']){
echo "selected";
}
?>

>

<?= $kat['nama_kategori']; ?>

</option>

<?php } ?>

</select>

<br><br>

<button name="update">
Update
</button>

</form>