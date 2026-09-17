<?php



require_once __DIR__ . "/../model/ModelAbsensi.php";

class AbsensiController
{
    private $model;

    public function __construct()
    {
        $this->model = new ModelAbsensi();
    }

    public function dashboard()
    {
        if (!isset($_SESSION['id_user'])) {
            header("Location: /programexpo.php/view/auth/login.php");
            exit;
        }

        $id_user = $_SESSION['id_user'];

        $data = [
            'total_hadir' => $this->model->totalStatus($id_user, 'Hadir'),
            'total_izin'  => $this->model->totalStatus($id_user, 'Izin'),
            'total_sakit' => $this->model->totalStatus($id_user, 'Sakit'),
            'total_alpha' => $this->model->totalStatus($id_user, 'Alpha'),
            'absensi_hari_ini' => $this->model->absensiHariIni($id_user)
        ];

        return $data;
    }
    public function absenMasuk()
{
    $id_user = $_SESSION['id_user'];

    $status = $_POST['status'];

    if (!$this->model->sudahAbsenHariIni($id_user)) {

        $this->model->absenMasuk($id_user, $status);

    }

    header("Location: /programexpo.php/view/user/dashboard.php");
    exit;
}

public function absenPulang()
{
    $id_user = $_SESSION['id_user'];

    $this->model->absenPulang($id_user);

    header("Location: /programexpo.php/view/user/dashboard.php");
    exit;
}

public function rekap()
{
    if (!isset($_SESSION['id_user'])) {

        header("Location: /programexpo.php/view/auth/login.php");
        exit;
    }

    return $this->model->getRiwayat($_SESSION['id_user']);
}
}