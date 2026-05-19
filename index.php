<?php include 'auth.php'; ?>
<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generator Script Video</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">

    <div class="logo">
        ScriptGen
    </div>

    <div class="nav-links">
    <a href="dashboard.php">Dashboard</a>
    <a href="index.php">Generator</a>
    <a href="riwayat.php">Riwayat</a>
    <a href="logout.php">Logout</a>
</div>

</div>

<div class="container">

    <div class="title">

    <div class="badge">
        AI Video Script Generator
    </div>

    <h1>🎬 Generator Script Video</h1>

    <p>
        Buat script video otomatis dengan cepat dan profesional
    </p>

</div>

    <form action="simpan.php" method="POST">

        <label>Judul Video</label>
        <input type="text" name="judul_video" placeholder="Masukkan judul video..." required>

        <label>Niche</label>
        <input type="text" name="niche" placeholder="Contoh: Programming" required>

        <label>Target Audience</label>
        <input type="text" name="target_audience" placeholder="Contoh: Pemula" required>

        <label>Gaya Bahasa</label>

        <select name="gaya_bahasa">
            <option value="Santai">Santai</option>
            <option value="Formal">Formal</option>
            <option value="Motivasi">Motivasi</option>
        </select>

        <button type="submit">
            Generate Script
        </button>

    </form>

    <a href="riwayat.php" class="riwayat-btn">
        Lihat Riwayat Script
    </a>

</div>

</body>
</html>