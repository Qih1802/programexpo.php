<?php

require_once __DIR__ . "/../config/database.php";

class ModelUser
{
    private $db;

    public function __construct()
    {
        global $db;
        $this->db = $db;
    }

    // LOGIN
    public function getUserByNim($nim)
    {
        $query = mysqli_prepare($this->db, "SELECT * FROM user WHERE nim = ?");

        mysqli_stmt_bind_param($query, "s", $nim);

        mysqli_stmt_execute($query);

        $result = mysqli_stmt_get_result($query);

        return mysqli_fetch_assoc($result);
    }

    // REGISTER
    public function register($nama, $nim, $email, $prodi, $kelas, $password)
    {
        $cek = mysqli_prepare(
            $this->db,
            "SELECT id_user FROM user WHERE nim=? OR email=?"
        );

        mysqli_stmt_bind_param($cek, "ss", $nim, $email);

        mysqli_stmt_execute($cek);

        $result = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($result) > 0) {
            return false;
        }

        $password = password_hash($password, PASSWORD_DEFAULT);

        $insert = mysqli_prepare(
            $this->db,
            "INSERT INTO user
        (nama,nim,email,prodi,kelas,password,role)
        VALUES
        (?,?,?,?,?,?,'user')"
        );

        mysqli_stmt_bind_param(
            $insert,
            "ssssss",
            $nama,
            $nim,
            $email,
            $prodi,
            $kelas,
            $password
        );

        return mysqli_stmt_execute($insert);
    }
}