<?php
session_start();
require 'koneksi.php';

if(!isset($_SESSION['id_admin'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard SiTani</title>

    <link rel="stylesheet" href="style.css">

</head>
<body>

<div class="dashboard">

<h1>🌾 SiTani</h1>
<h3>Sistem Informasi Hasil Pertanian</h3>

<hr>

<div class="menu">

<a href="petani/data.php"> Data Petani</a>

<a href="kategori/data.php"> Data Kategori</a>

<a href="hasil/data.php"> Data Hasil</a>

<a href="transaksi/data.php"> Transaksi</a>

<a href="logout.php"> Logout</a>

</div>

</div>

</body>
</html>