<?php

require_once "../../controller/AdminController.php";

echo "File loaded <br>";

echo "<pre>";
print_r(get_declared_classes());
echo "</pre>";

die();

$controller = new AdminController();

$data = $controller->dashboard();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../../index.css">
</head>

<body class="body-dashboard">

<div class="navbar">

    <li class="li-navbar">
        <a href="#" class="font-navbar">Dashboard</a>
    </li>

    <li class="li-navbar">
        <a href="data_user.php" class="font-navbar">Data User</a>
    </li>

    <li class="li-navbar">
        <a href="data_absensi.php" class="font-navbar">Data Absensi</a>
    </li>

    <li class="li-navbar">
        <a href="../auth/logout.php" class="font-navbar">Logout</a>
    </li>

</div>

<div class="content-dashboard">

    <h1 class="judul-dashboard">
        Dashboard Admin
    </h1>

    <p>Selamat Datang,
        <b><?php echo $_SESSION['nama']; ?></b>
    </p>

</div>

<div class="card-absen">

    <div class="card">
        <h3>Total User</h3>
        <p><?php echo $data['total_user']; ?></p>
    </div>

    <div class="card">
        <h3>Total Absensi</h3>
        <p><?php echo $data['total_absensi']; ?></p>
    </div>

    <div class="card">
        <h3>Hadir</h3>
        <p><?php echo $data['hadir']; ?></p>
    </div>

    <div class="card">
        <h3>Izin</h3>
        <p><?php echo $data['izin']; ?></p>
    </div>

</div>

<div class="card-absen">

    <div class="card">
        <h3>Sakit</h3>
        <p><?php echo $data['sakit']; ?></p>
    </div>

    <div class="card">
        <h3>Alpha</h3>
        <p><?php echo $data['alpha']; ?></p>
    </div>

</div>

<script src="../../index.js"></script>

</body>
</html>