<?php

require_once '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,

"DELETE FROM hasil_pertanian
WHERE id_hasil='$id'"

);

header("Location: data.php");

?>