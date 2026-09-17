<?php
session_start();
date_default_timezone_set('Asia/Jakarta');


require_once "../../controller/AbsensiController.php";
require_once "../../model/ModelAbsensi.php";


if (!isset($_SESSION['id_user'])) {
  header("Location: ../auth/login.php");
    exit();
}

$controller = new AbsensiController();
$model = new ModelAbsensi();

$id_user = $_SESSION['id_user'];
$nama = $_SESSION['nama'];
$nim = $_SESSION['nim'];
$data = $model->sudahAbsenHariIni($id_user);

if (isset($_POST['absen'])) {

    $controller->absenMasuk();

}

if (isset($_POST['keluar'])) {

    $controller->absenPulang();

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

<body class="body-absen">
    <div class="navbar" id="navbar">
        <li class="li-navbar">
            <a href="dashboard.php" class="font-navbar">Dashboard</a>

        </li>
        <li class="li-navbar">
            <a href="#" class="font-navbar">Absen</a>

        </li>
        <li class="li-navbar">
            <a href="absenrekap.php" class="font-navbar">Rekap Absen</a>

        </li>
        <li class="li-navbar">
            <a href="logout.php" class="font-navbar">Logout</a>
        </li>
    </div>

    <div class="content-absen">

        <form method="POST" class="form-absen">
            <select name="status">
                <option value="Hadir">Hadir</option>
                <option value="Izin">Izin</option>
                <option value="Sakit">Sakit</option>
                <option value="Alpha">Alpha</option>
            </select>
            <?php if (!$data) { ?>

                <button type="submit" name="absen">
                    Absen Masuk
                </button>

            <?php } elseif ($data['jam_keluar'] == NULL) { ?>

                <button type="submit" name="keluar">Absen Pulang</button>

            <?php } else { ?>

                <h2>Anda sudah menyelesaikan absensi hari ini.</h2>

            <?php } ?>
        </form>

    </div>

    <script src="../../index.js"></script>
</body>


</html>