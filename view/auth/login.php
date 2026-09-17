<?php
require_once "../../controller/AuthController.php";
$auth = new AuthController();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $auth->login();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../index.css">
</head>

<body class="home-body">

    <div class="content">
        <div class="font-home">
            <h1 class="judul-home">Sistem Absensi Digital</h1>
            <div class="p-home">
                <p>Silahkan Login Untuk Absen</p>
                <p>Apabila Belum Memiliki Akun, Silahkan Melakukan Registrasi</p>
                <p>Klik <a href="register.php"><b>Register</b></a> Untuk Membuat Akun Baru</p>
            </div>
        </div>
    </div>

    <div class="login">
        <div class="font-login">
            <h1 class="judul-login">Selamat Datang Kembali</h1>
            <p class="p-login"> Silahkan Masuk ke Akun Anda</p>

        </div>
        <form method="POST">

            <label for="nim"></label>
            <input type="text" id="nim" name="nim" placeholder="Masukkan NIM" required>

            <label for="password"></label>
            <input type="password" id="password" name="password" placeholder="Masukkan Password" required>

            <button type="submit">Login</button>

        </form>

    </div>

    <script src="../../index.js"></script>
</body>

</html>