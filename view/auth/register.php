<?php
require_once "../../controller/AuthController.php";

$auth = new AuthController();



if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $auth->register();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link rel="stylesheet" href="../../index.css">
</head>

<body class="body-register">

    <div class="register-body">

        <div class="register-page">

            <h1 class="judul-register">
                Daftar Akun
            </h1>

            <p class="paragraf-register">
                Silakan isi data berikut
            </p>

            <form method="POST" class="form-register">

                <div class="input-register">

                    <div class="input-register">

                        <input type="text" name="nama" placeholder="Nama Lengkap" required>

                        <input type="text" name="nim" placeholder="NIM" required>

                        <input type="email" name="email" placeholder="Email" required>

                        <input type="text" name="prodi" placeholder="Program Studi" required>

                        <input type="text" name="kelas" placeholder="Kelas" required>

                        <input type="password" name="password" placeholder="Password" required>

                        <input type="password" name="konfirmasi_password" placeholder="Konfirmasi Password" required>

                    </div>

                </div>

                <button type="submit">
                    Daftar
                </button>

            </form>

            <p>
                Sudah punya akun?
                <a href="login.php">Login</a>
            </p>

        </div>

    </div>

    <script src="../../index.js"></script>

</body>

</html>