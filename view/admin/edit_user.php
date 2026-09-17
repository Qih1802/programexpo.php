<?php

require_once "../../controller/AdminController.php";

$controller = new AdminController();

$id = $_GET['id'];

$user = $controller->editUser($id);

if (isset($_POST['update'])) {
    $controller->updateUser();
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit User</title>

    <link rel="stylesheet" href="../../index.css">

</head>

<body>

    <h2>Edit User</h2>

    <form method="POST">

        <input type="hidden" name="id_user" value="<?= $user['id_user']; ?>">

        <label>Nama</label><br>

        <input type="text" name="nama" value="<?= $user['nama']; ?>"><br><br>

        <label>Email</label><br>

        <input type="email" name="email" value="<?= $user['email']; ?>"><br><br>

        <label>Prodi</label><br>

        <input type="text" name="prodi" value="<?= $user['prodi']; ?>"><br><br>

        <label>Kelas</label><br>

        <input type="text" name="kelas" value="<?= $user['kelas']; ?>"><br><br>

        <label>Role</label><br>

        <select name="role">

            <option value="user" <?= $user['role'] == "user" ? "selected" : ""; ?>>
                User
            </option>

            <option value="admin" <?= $user['role'] == "admin" ? "selected" : ""; ?>>
                Admin
            </option>

        </select>

        <br><br>

        <button type="submit" name="update">

            Update

        </button>

    </form>

</body>

</html>