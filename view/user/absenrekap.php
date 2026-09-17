<?php

session_start();

require_once "../../controller/AbsensiController.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit();
}

$controller = new AbsensiController();

$data = $controller->rekap();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi</title>
    <link rel="stylesheet" href="../../index.css">
</head>

<body class="body-dashboard">

<div class="navbar">

    <li class="li-navbar">
        <a href="dashboard.php" class="font-navbar">Dashboard</a>
    </li>

    <li class="li-navbar">
        <a href="absen.php" class="font-navbar">Absen</a>
    </li>

    <li class="li-navbar">
        <a href="#" class="font-navbar">Rekap Absen</a>
    </li>

    <li class="li-navbar">
        <a href="logout.php" class="font-navbar">Logout</a>
    </li>

</div>

<div class="content-dashboard">

    <h1>Rekap Absensi</h1>

    <table class="table-absen">

        <tr>
            <th>Tanggal</th>
            <th>Jam Masuk</th>
            <th>Jam Keluar</th>
            <th>Status</th>
        
        </tr>

        <?php while($row = mysqli_fetch_assoc($data)){ ?>

        <tr>

            <td><?= $row['tanggal']; ?></td>

            <td><?= $row['jam_masuk']; ?></td>

            <td><?= $row['jam_keluar'] ?: '-'; ?></td>

            <td><?= $row['status']; ?></td>


        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>