<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM tb_admin
    WHERE username='$username'
    AND password='$password'");

    $cek = mysqli_num_rows($query);

    if($cek > 0){

        $_SESSION['login'] = true;

        header("Location: dashboard.php");
        exit;

    }else{

        $error = "Username atau password salah";

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="title">

        <div class="badge">
            Admin Access
        </div>

        <h1>🔐 Login Admin</h1>

        <p>
            Masuk untuk mengakses generator script
        </p>

    </div>

    <form method="POST">

        <label>Username</label>
        <input type="text"
        name="username"
        placeholder="Masukkan username..."
        required>

        <label>Password</label>
        <input type="password"
        name="password"
        placeholder="Masukkan password..."
        required>

        <button type="submit" name="login">
            Login
        </button>

        <?php if(isset($error)) { ?>

            <p style="margin-top:15px;color:red;">
                <?php echo $error; ?>
            </p>

        <?php } ?>

    </form>

</div>

</body>
</html>