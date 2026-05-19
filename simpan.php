<?php

include 'koneksi.php';

$judul = $_POST['judul_video'];
$niche = $_POST['niche'];
$target = $_POST['target_audience'];
$gaya = $_POST['gaya_bahasa'];


// TEMPLATE GENERATOR

$hook = "Pernah gak sih kamu mengalami masalah tentang $judul ?";

$isi = "Halo teman-teman, di video kali ini kita akan membahas tentang $judul. 
Video ini cocok untuk $target yang ingin memahami dunia $niche dengan lebih mudah.";

$closing = "Terima kasih sudah menonton video ini, jangan lupa like dan subscribe untuk konten menarik lainnya.";


// SIMPAN DATABASE

$query = mysqli_query($conn, "INSERT INTO tb_script_video
(
judul_video,
niche,
target_audience,
gaya_bahasa,
hook,
isi_script,
closing_script
)

VALUES
(
'$judul',
'$niche',
'$target',
'$gaya',
'$hook',
'$isi',
'$closing'
)

");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Script</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container hasil">

    <h1>✅ Script Berhasil Dibuat</h1>

    <div class="card" id="fullScript">

        <h2>HOOK</h2>
        <p><?php echo $hook; ?></p>

        <h2>ISI SCRIPT</h2>
        <p><?php echo $isi; ?></p>

        <h2>CLOSING</h2>
        <p><?php echo $closing; ?></p>

        <button onclick="copyScript()" id="copyBtn">
    📋 Copy Script
</button>

    </div>

    <a href="index.php">← Kembali</a>

</div>

<script src="js/script.js"></script>

</body>
</html>