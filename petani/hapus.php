<?php

require_once '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,

"DELETE FROM petani
WHERE id_petani='$id'"

);

header("Location: data.php");

?>