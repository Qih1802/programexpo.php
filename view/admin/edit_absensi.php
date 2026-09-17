<?php

require_once "../../controller/AdminController.php";

$controller = new AdminController();

$data = $controller->editAbsensi($_GET['id']);

if (isset($_POST['update'])) {
    $controller->updateAbsensi();
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Absensi</title>

</head>

<body>

    <h2>Edit Status</h2>

    <form method="POST">

        <input type="hidden" name="id_absensi" value="<?= $data['id_absensi']; ?>">

        <select name="status">

            <option value="Hadir">Hadir</option>

            <option value="Izin">Izin</option>

            <option value="Sakit">Sakit</option>

            <option value="Alpha">Alpha</option>

        </select>

        <br><br>

        <button type="submit" name="update">

            Update

        </button>

    </form>

</body>

</html>