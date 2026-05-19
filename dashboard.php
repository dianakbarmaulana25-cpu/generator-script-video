<?php
include 'auth.php';
include 'koneksi.php';

$totalScript = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM tb_script_video")
);

$totalNiche = mysqli_num_rows(
    mysqli_query($conn, "SELECT DISTINCT niche FROM tb_script_video")
);

$totalAudience = mysqli_num_rows(
    mysqli_query($conn, "SELECT DISTINCT target_audience FROM tb_script_video")
);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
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
            Admin Dashboard
        </div>

        <h1>📊 Dashboard Generator</h1>

        <p>
            Monitoring sistem generator script video
        </p>

    </div>

    <div class="dashboard-grid">

        <div class="dashboard-card">

            <h2>
                <?php echo $totalScript; ?>
            </h2>

            <p>Total Script</p>

        </div>

        <div class="dashboard-card">

            <h2>
                <?php echo $totalNiche; ?>
            </h2>

            <p>Total Niche</p>

        </div>

        <div class="dashboard-card">

            <h2>
                <?php echo $totalAudience; ?>
            </h2>

            <p>Total Audience</p>

        </div>

    </div>

</div>

</body>
</html>