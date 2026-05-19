<?php include 'auth.php'; ?>
<?php
include 'koneksi.php';

$keyword = "";

if(isset($_GET['search'])){

    $keyword = $_GET['keyword'];

    $data = mysqli_query($conn,
    "SELECT * FROM tb_script_video
    WHERE judul_video LIKE '%$keyword%'
    ORDER BY id DESC");

}else{

    $data = mysqli_query($conn,
    "SELECT * FROM tb_script_video
    ORDER BY id DESC");

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Script</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>📜 Riwayat Script</h1>

    <form method="GET">

    <input
    type="text"
    name="keyword"
    placeholder="Cari judul video..."
    value="<?php echo $keyword; ?>">

    <button type="submit" name="search">
        🔎 Cari
    </button>

</form>

    <?php while($d = mysqli_fetch_array($data)) { ?>

        <div class="card">

            <h2><?php echo $d['judul_video']; ?></h2>

            <p><strong>Niche:</strong> <?php echo $d['niche']; ?></p>

            <p><strong>Audience:</strong> <?php echo $d['target_audience']; ?></p>

            <p><strong>Hook:</strong> <?php echo $d['hook']; ?></p>

            <br>

<a href="export.php?id=<?php echo $d['id']; ?>">
    📄 Export PDF
</a>

<br><br>

<a
href="hapus.php?id=<?php echo $d['id']; ?>"
onclick="return confirm('Yakin ingin menghapus script ini?')">

🗑 Hapus

</a>

        </div>

    <?php } ?>

    <a href="index.php">← Kembali</a>

</div>

</body>
</html>