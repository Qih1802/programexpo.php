<?php

session_start();

require_once __DIR__ . "/../model/ModelUser.php";

class AuthController
{
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            if ($_POST['password'] != $_POST['konfirmasi_password']) {
                echo "<script>alert('Konfirmasi Password Tidak Sama!');</script>";
                return;
            }

            $model = new ModelUser();

            $berhasil = $model->register(
                $_POST['nama'],
                $_POST['nim'],
                $_POST['email'],
                $_POST['prodi'],
                $_POST['kelas'],
                $_POST['password']
            );

            if ($berhasil) {

                echo "<script>
                        alert('Registrasi Berhasil');
                        window.location='login.php';
                      </script>";

            } else {

                echo "<script>
                        alert('NIM atau Email sudah digunakan');
                      </script>";

            }
        }
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $nim = $_POST['nim'];
            $password = $_POST['password'];

            $model = new ModelUser();

            $user = $model->getUserByNim($nim);


            if ($user && password_verify($password, $user['password'])) {

                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['nim'] = $user['nim'];
                $_SESSION['role'] = $user['role'];


                if ($user['role'] == 'admin') {

                    header("Location: /programexpo.php/view/admin/dashboard.php");

                } else {

                header("Location: /programexpo.php/view/user/dashboard.php");
                echo "<script>
                window.location.href='/programexpo.php/view/user/dashboard.php';
</script>";
                    exit;
        
                }

                exit;
            }

            echo "<script>alert('NIM atau Password Salah');</script>";
        }
    }
}