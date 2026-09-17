<?php

require_once __DIR__ . "/../config/database.php";

class ModelAdmin
{
    private $db;

    public function __construct()
    {
        global $db;
        $this->db = $db;
    }

    // Total User
    public function totalUser()
    {
        $query = mysqli_query($this->db, "SELECT COUNT(*) AS total FROM user");
        return mysqli_fetch_assoc($query)['total'];
    }

    // Total Absensi
    public function totalAbsensi()
    {
        $query = mysqli_query($this->db, "SELECT COUNT(*) AS total FROM data_absensi");
        return mysqli_fetch_assoc($query)['total'];
    }

    // Total berdasarkan status
    public function totalStatus($status)
    {
        $query = mysqli_prepare(
            $this->db,
            "SELECT COUNT(*) AS total
             FROM data_absensi
             WHERE status=?"
        );

        mysqli_stmt_bind_param($query, "s", $status);

        mysqli_stmt_execute($query);

        $result = mysqli_stmt_get_result($query);

        return mysqli_fetch_assoc($result)['total'];
    }

    public function getSemuaUser()
    {
        $query = mysqli_query(
            $this->db,
            "SELECT * FROM user ORDER BY id_user ASC"
        );

        return $query;
    }


    public function getUserById($id_user)
    {
        $query = mysqli_prepare(
            $this->db,
            "SELECT * FROM user WHERE id_user=?"
        );

        mysqli_stmt_bind_param($query, "i", $id_user);

        mysqli_stmt_execute($query);

        return mysqli_fetch_assoc(
            mysqli_stmt_get_result($query)
        );
    }

    public function updateUser($id, $nama, $email, $prodi, $kelas, $role)
    {
        $query = mysqli_prepare(
            $this->db,
            "UPDATE user
        SET
        nama=?,
        email=?,
        prodi=?,
        kelas=?,
        role=?
        WHERE id_user=?"
        );

        mysqli_stmt_bind_param(
            $query,
            "sssssi",
            $nama,
            $email,
            $prodi,
            $kelas,
            $role,
            $id
        );

        return mysqli_stmt_execute($query);
    }

    public function hapusUser($id)
    {
        $query = mysqli_prepare(
            $this->db,
            "DELETE FROM user
        WHERE id_user=?"
        );

        mysqli_stmt_bind_param(
            $query,
            "i",
            $id
        );

        return mysqli_stmt_execute($query);
    }
    public function getSemuaAbsensi()
    {
        $query = mysqli_query(
            $this->db,
            "SELECT
            data_absensi.*,
            user.nama,
            user.nim
        FROM data_absensi
        JOIN user
        ON data_absensi.id_user = user.id_user
        ORDER BY tanggal DESC, jam_masuk DESC"
        );

        return $query;
    }
    public function getAbsensiById($id)
{
    $query = mysqli_prepare(
        $this->db,
        "SELECT * FROM data_absensi WHERE id_absensi=?"
    );

    mysqli_stmt_bind_param($query,"i",$id);

    mysqli_stmt_execute($query);

    return mysqli_fetch_assoc(
        mysqli_stmt_get_result($query)
    );
}

public function updateAbsensi($id,$status)
{
    $query=mysqli_prepare(
        $this->db,
        "UPDATE data_absensi
        SET status=?
        WHERE id_absensi=?"
    );

    mysqli_stmt_bind_param(
        $query,
        "si",
        $status,
        $id
    );

    return mysqli_stmt_execute($query);
}

public function hapusAbsensi($id)
{
    $query=mysqli_prepare(
        $this->db,
        "DELETE FROM data_absensi
        WHERE id_absensi=?"
    );

    mysqli_stmt_bind_param(
        $query,
        "i",
        $id
    );

    return mysqli_stmt_execute($query);
}
}