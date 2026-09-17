<?php

require_once "../../controller/AdminController.php";

$controller = new AdminController();

$data = $controller->dataAbsensi();

?>

<!DOCTYPE html>
<html>

<head>

    <title>Data Absensi</title>

    <link rel="stylesheet" href="../../index.css">

</head>

<body>

    <h2>Data Absensi</h2>

    <table border="1" cellpadding="8">

        <tr>

            <th>Nama</th>
            <th>NIM</th>
            <th>Tanggal</th>
            <th>Masuk</th>
            <th>Pulang</th>
            <th>Status</th>
            <th>Aksi</th>

        </tr>

        <?php while ($row = mysqli_fetch_assoc($data)) { ?>

            <tr>

                <td>
                    <?= $row['nama']; ?>
                </td>

                <td>
                    <?= $row['nim']; ?>
                </td>

                <td>
                    <?= $row['tanggal']; ?>
                </td>

                <td>
                    <?= $row['jam_masuk']; ?>
                </td>

                <td>
                    <?= $row['jam_keluar']; ?>
                </td>

                <td>
                    <?= $row['status']; ?>
                </td>

                <td>

                    <a href="edit_absensi.php?id=<?= $row['id_absensi']; ?>">

                        Edit

                    </a>

                    |

                    <a href="hapus_absensi.php?id=<?= $row['id_absensi']; ?>" onclick="return confirm('Hapus data?')">

                        Hapus

                    </a>

                </td>

            </tr>

        <?php } ?>

    </table>

</body>

</html>