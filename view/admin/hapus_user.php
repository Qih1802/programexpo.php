<?php

require_once "../../controller/AdminController.php";

$controller = new AdminController();

if(isset($_GET['id']))
{
    $controller->hapusUser($_GET['id']);
}