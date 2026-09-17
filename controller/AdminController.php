<?php


session_start();


require_once __DIR__ . "/../model/ModelAdmin.php";

class AdminController
{
    private $model;

    public function __construct()
    {
        if (!isset($_SESSION['id_user']) || $_SESSION['role'] != "admin") {
            header("Location: ../admin/data_user.php");
            exit;
        }

        $this->model = new ModelAdmin();
    }

    public function dashboard()
    {
        return [

            "total_user" => $this->model->totalUser(),

            "total_absensi" => $this->model->totalAbsensi(),

            "hadir" => $this->model->totalStatus("Hadir"),

            "izin" => $this->model->totalStatus("Izin"),

            "sakit" => $this->model->totalStatus("Sakit"),

            "alpha" => $this->model->totalStatus("Alpha")
        ];
    }

    public function dataUser()
    {
        return $this->model->getSemuaUser();
    }

    public function editUser($id)
    {
        return $this->model->getUserById($id);
    }

    public function updateUser()
    {
        $this->model->updateUser(

            $_POST['id_user'],
            $_POST['nama'],
            $_POST['email'],
            $_POST['prodi'],
            $_POST['kelas'],
            $_POST['role']

        );

        header("Location:data_user.php");
    }

    public function hapusUser($id)
    {
        $this->model->hapusUser($id);

        header("Location:data_user.php");
    }
    public function dataAbsensi()
    {
        return $this->model->getSemuaAbsensi();
    }
    public function editAbsensi($id)
    {
        return $this->model->getAbsensiById($id);
    }

    public function updateAbsensi()
    {
        $this->model->updateAbsensi(
            $_POST['id_absensi'],
            $_POST['status']
        );

        header("Location: data_absensi.php");
        exit;
    }

    public function hapusAbsensi($id)
    {
        $this->model->hapusAbsensi($id);

        header("Location: data_absensi.php");
        exit;
    }
}