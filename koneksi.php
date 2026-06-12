<?php

$hostname = "localhost";
$username = "tiuinmtr_sitani";
$password = "sitani12345#";
$nama_database = "tiuinmtr_sitani";

$conn = mysqli_connect($hostname, $username, $password, $nama_database);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>