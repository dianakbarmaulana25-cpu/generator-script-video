<?php

include 'auth.php';
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM tb_script_video
WHERE id='$id'");

header("Location: riwayat.php");

?>