<?php

require_once "../../controller/AdminController.php";

$controller = new AdminController();

$users = $controller->dataUser();


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User</title>

    <link rel="stylesheet" href="../../index.css">
</head>

<body class="body-dashboard">

    <div class="navbar">

        <li class="li-navbar">
            <a href="dashboard.php" class="font-navbar">Dashboard</a>
        </li>

        <li class="li-navbar">
            <a href="#" class="font-navbar">Data User</a>
        </li>

        <li class="li-navbar">
            <a href="data_absensi.php" class="font-navbar">Data Absensi</a>
        </li>

        <li class="li-navbar">
            <a href="../auth/logout.php" class="font-navbar">Logout</a>
        </li>

    </div>

    <div class="content-dashboard">

        <h2>Data User</h2>

        <table class="table-absen">

            <tr>

                <th>ID</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Email</th>
                <th>Prodi</th>
                <th>Kelas</th>
                <th>Role</th>
                <th>Aksi</th>

            </tr>

            <?php while ($row = mysqli_fetch_assoc($users)) { ?>

                <tr>

                    <td><?= $row['id_user']; ?></td>

                    <td><?= $row['nama']; ?></td>

                    <td><?= $row['nim']; ?></td>

                    <td><?= $row['email']; ?></td>

                    <td><?= $row['prodi']; ?></td>

                    <td><?= $row['kelas']; ?></td>

                    <td><?= $row['role']; ?></td>

                    <td>

                        <a href="edit_user.php?id=<?= $row['id_user']; ?>">
                            Edit
                        </a>

                        |

                        <a href="hapus_user.php?id=<?= $row['id_user']; ?>"
                            onclick="return confirm('Yakin ingin menghapus user ini?')">
                            Hapus
                        </a>

                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>

</body>

</html>