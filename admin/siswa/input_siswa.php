<?php
include "../../includes/koneksi.php";

$nis                =$_POST['nis'];
$nama               =$_POST['nama'];
$email              =$_POST['email'];
$password           =$_POST['password'];
$jenis_kelamin      =$_POST['jenis_kelamin'];
$id_kelas           =$_POST['id_kelas'];
$role               ="user";

$hash =md5($password);


$sql    ="INSERT INTO tb_user (nis, nama, email, password, jenis_kelamin, id_kelas, role) 
        VALUES ('$nis','$nama','$email','$hash','$jenis_kelamin','$id_kelas','user')";
$sql_eksekusi   = mysqli_query($koneksi, $sql);
if ($sql_eksekusi) {
    header("location:index.php");
} else {
    echo"gagal tambah siswa";
    echo mysqli_error($koneksi);
}
?>