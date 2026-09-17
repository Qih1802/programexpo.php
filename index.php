<?php
require_once "controller/AbsensiController.php";

$controller = new AbsensiController();

// contoh test
$data = $controller->dashboard();

print_r($data);

?>