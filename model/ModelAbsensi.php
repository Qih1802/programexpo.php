<?php

require_once __DIR__ . "/../config/database.php";

class ModelAbsensi
{
    private $db;

    public function __construct()
    {
        global $db;
        $this->db = $db;
    }


    // Total berdasarkan status
    public function totalStatus($id_user, $status)
    {
        $query = mysqli_prepare(
            $this->db,
            "SELECT COUNT(*) AS total
             FROM data_absensi
             WHERE id_user = ? AND status = ?"
        );

        mysqli_stmt_bind_param($query, "is", $id_user, $status);

        mysqli_stmt_execute($query);

        $result = mysqli_stmt_get_result($query);

        return mysqli_fetch_assoc($result)['total'];
    }

    // Absensi hari ini
    public function absensiHariIni($id_user)
    {
        $today = date("Y-m-d");

        $query = mysqli_prepare(
            $this->db,
            "SELECT *
             FROM data_absensi
             WHERE id_user = ?
             AND tanggal = ?"
        );

        mysqli_stmt_bind_param($query, "is", $id_user, $today);

        mysqli_stmt_execute($query);

        return mysqli_stmt_get_result($query);
    }
    // =========================
    // DASHBOARD
    // =========================


    // =========================
    // ABSEN
    // =========================

    public function sudahAbsenHariIni($id_user)
    {
        $today = date("Y-m-d");

        $query = mysqli_prepare(
            $this->db,
            "SELECT * FROM data_absensi
         WHERE id_user = ?
         AND tanggal = ?"
        );

        mysqli_stmt_bind_param($query, "is", $id_user, $today);

        mysqli_stmt_execute($query);

        $result = mysqli_stmt_get_result($query);

        return mysqli_fetch_assoc($result);


    }

    public function absenMasuk($id_user, $status)
    {
        $today = date("Y-m-d");
        $jam = date("H:i:s");

        $query = mysqli_prepare(
            $this->db,
            "INSERT INTO data_absensi
        (id_user,tanggal,jam_masuk,status)
        VALUES(?,?,?,?)"
        );

        mysqli_stmt_bind_param(
            $query,
            "isss",
            $id_user,
            $today,
            $jam,
            $status
        );

        return mysqli_stmt_execute($query);

    }

    public function absenPulang($id_user)
    {
        $today = date("Y-m-d");
        $jam = date("H:i:s");

        $query = mysqli_prepare(
            $this->db,
            "UPDATE data_absensi
        SET jam_keluar = ?
        WHERE id_user = ?
        AND tanggal = ?"
        );

        mysqli_stmt_bind_param(
            $query,
            "sis",
            $jam,
            $id_user,
            $today
        );

        return mysqli_stmt_execute($query);
    }


    // =========================
    // REKAP
    // =========================

   public function getRiwayat($id_user)
{
    $query = mysqli_prepare(
        $this->db,
        "SELECT *
         FROM data_absensi
         WHERE id_user = ?
         ORDER BY tanggal DESC"
    );

    mysqli_stmt_bind_param($query, "i", $id_user);

    mysqli_stmt_execute($query);

    return mysqli_stmt_get_result($query);
}

    

    // =========================
    // ADMIN
    // =========================

    public function getSemuaAbsensi()
    {

    }

    public function editAbsensi()
    {

    }

    public function hapusAbsensi($id_absensi)
    {

    }

}